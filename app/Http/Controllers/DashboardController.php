<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\MuaProfile;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\MuaAvailability;
use App\Services\SensitiveFileStorage;
use App\Services\TransactionalNotifier;
use Carbon\Carbon;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function __construct(
        private SensitiveFileStorage $files,
        private TransactionalNotifier $notifier,
    ) {
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        // 1. JIKA YANG LOGIN ADMIN
        if ($user->role === 'admin') {
            $payments = Payment::with(['user', 'booking.mua', 'booking.service'])
                ->latest()
                ->get();

            // Ambil semua MUA beserta profil dan jumlah layanannya
            $muaUsers = User::where('role', 'mua')
                ->with(['muaProfile', 'services'])
                ->withCount('muaBookings')
                ->latest()
                ->get();

            // Ambil semua Klien beserta total pesanannya
            $clientUsers = User::where('role', 'client')
                ->withCount('clientBookings')
                ->latest()
                ->get();

            $payouts = \App\Models\Payout::with('user')
                ->latest()->get();

            // Monitoring booking (read-only) dengan filter & pagination.
            $bookingStatus = $request->query('bstatus');
            $bookingPayment = $request->query('bpayment');
            $bookingSearch = trim((string) $request->query('bq', ''));

            $bookings = Booking::query()
                ->with(['client', 'mua', 'service'])
                ->when($bookingStatus, fn ($q) => $q->where('status', $bookingStatus))
                ->when($bookingPayment, fn ($q) => $q->where('payment_status', $bookingPayment))
                ->when($bookingSearch !== '', function ($q) use ($bookingSearch) {
                    $q->where(function ($sub) use ($bookingSearch) {
                        $sub->where('id', $bookingSearch)
                            ->orWhereHas('client', fn ($u) => $u->where('name', 'like', "%{$bookingSearch}%")->orWhere('email', 'like', "%{$bookingSearch}%"))
                            ->orWhereHas('mua', fn ($u) => $u->where('name', 'like', "%{$bookingSearch}%"))
                            ->orWhereHas('service', fn ($sv) => $sv->where('title', 'like', "%{$bookingSearch}%"));
                    });
                })
                ->latest()
                ->paginate(15, ['*'], 'bookings')
                ->withQueryString();

            $bankAccounts = Setting::getJson('bank_accounts', config('settings.bank_accounts'));

            return view('dashboard.admin', compact(
                'user', 'payments', 'muaUsers', 'clientUsers', 'payouts',
                'bookings', 'bankAccounts', 'bookingStatus', 'bookingPayment', 'bookingSearch'
            ));
        }

        // 2. JIKA YANG LOGIN MUA
        if ($user->role === 'mua') {
            $profile = MuaProfile::firstOrCreate(
                ['user_id' => $user->id],
                ['studio_name' => $user->name . ' Artistry', 'city' => 'Padang']
            );
            $services = Service::where('user_id', $user->id)->latest()->get();
            $portfolios = Portfolio::where('user_id', $user->id)->latest()->get();
            
            // Ambil daftar booking masuk ke MUA
            $bookings = Booking::where('mua_id', $user->id)
                ->with(['client', 'service'])
                ->latest()
                ->get();

            $myPayouts = $user->payouts()->latest()->get();

            // Ambil jadwal kerja MUA yang tersimpan
            $schedules = $user->schedules()->get()->keyBy('day_of_week');

            // Pemetaan nama hari
            $days = [
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
                0 => 'Minggu',
            ];

            $reviews = $user->muaReviews()->with('client')->latest()->take(3)->get();
            $reviewsCount = $user->muaReviews()->count();

            return view('dashboard.mua', compact(
                'user', 'profile', 'services', 'portfolios', 'bookings',
                'myPayouts', 'schedules', 'days', 'reviews', 'reviewsCount'
            ));
        }

        // 3. JIKA YANG LOGIN KLIEN
        $muaList = User::where('role', 'mua')
            ->whereNotNull('email_verified_at')
            ->whereHas('muaProfile', function ($query) {
                $query->where('verification_status', 'verified');
            })
            ->with(['muaProfile', 'services', 'portfolios'])
            ->withCount('muaReviews')
            ->withAvg('muaReviews', 'rating')
            ->latest()
            ->get();

        // Ambil riwayat pesanan milik Klien
        $myBookings = Booking::where('client_id', $user->id)
            ->with(['mua.muaProfile', 'service'])
            ->latest()
            ->get();

        return view('dashboard.client', compact('user', 'muaList', 'myBookings'));
    }

    // Detail MUA yang diklik klien (Lihat portofolio, harga, chat WA)
    public function showMua(User $mua, MuaAvailability $availability)
    {
        $this->assertMuaVisible($mua);

        $mua->load(['muaProfile', 'services', 'portfolios', 'muaReviews.client', 'schedules']);

        $totalReviews = $mua->muaReviews->count();
        $averageRating = $totalReviews > 0 ? round($mua->muaReviews->avg('rating'), 1) : 0;

        // Siapkan array hari di controller
        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            0 => 'Minggu',
        ];

        // Ketersediaan awal untuk tanggal yang diminta (?date=YYYY-MM-DD)
        // atau input lama setelah validasi gagal.
        $selectedServiceInput = old('service_id', request('service_id'));
        $selectedService = $mua->services->firstWhere('id', (int) $selectedServiceInput)
            ?? $mua->services->first();
        $selectedServiceId = $selectedService?->id;

        $requestedDate = old('booking_date', request('date'));
        $selectedDate = '';

        if (is_string($requestedDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $requestedDate);

            if ($parsedDate && $parsedDate->format('Y-m-d') === $requestedDate
                && $requestedDate >= Carbon::today()->toDateString()) {
                $selectedDate = $requestedDate;
            }
        }

        $initialAvailability = null;
        if ($selectedDate !== '' && $selectedService) {
            $initialAvailability = $availability->forDate($mua, $selectedService, $selectedDate);
        }

        return view('dashboard.mua-detail', compact(
            'mua', 'totalReviews', 'averageRating', 'dayNames',
            'selectedServiceId', 'selectedDate', 'initialAvailability'
        ));
    }

    /**
     * Endpoint JSON ketersediaan slot MUA untuk tanggal & paket tertentu.
     * Dihitung langsung dari database (tanpa cron/queue).
     */
    public function availability(Request $request, User $mua, MuaAvailability $availability)
    {
        $this->assertMuaVisible($mua);

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')->where('user_id', $mua->id),
            ],
        ], [
            'date.after_or_equal' => 'Tanggal yang dipilih sudah lewat.',
            'date.date_format' => 'Format tanggal tidak valid.',
            'service_id.exists' => 'Paket layanan tidak ditemukan untuk MUA ini.',
        ]);

        $service = $mua->services()->whereKey($validated['service_id'])->firstOrFail();
        $date = Carbon::createFromFormat('Y-m-d', $validated['date'])->startOfDay();

        return response()->json($availability->forDate($mua, $service, $date));
    }

    /**
     * MUA yang belum terverifikasi tidak boleh tampil ke publik.
     * Pemilik akun dan admin masih boleh melihat untuk keperluan pratinjau.
     */
    private function assertMuaVisible(User $mua): void
    {
        if ($mua->role !== 'mua') {
            abort(404);
        }

        $isVerifiedMua = $mua->email_verified_at !== null
            && optional($mua->muaProfile)->verification_status === 'verified';

        if (! $isVerifiedMua) {
            $viewer = auth()->user();
            $canPreview = $viewer && ($viewer->id === $mua->id || $viewer->role === 'admin');

            if (! $canPreview) {
                abort(404);
            }
        }
    }

    // Action Simpan/Update Profil MUA
    public function updateProfile(Request $request)
    {
        $allowedCities = array_keys(config('cities'));
        $currentCity = optional(auth()->user()->muaProfile)->city;
        if ($currentCity && ! in_array($currentCity, $allowedCities, true)) {
            $allowedCities[] = $currentCity;
        }

        $validated = $request->validate([
            'studio_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', Rule::in($allowedCities)],
            'bio' => ['nullable', 'string'],
            'instagram_username' => ['nullable', 'string', 'max:100'],
        ], [
            'city.in' => 'Pilih kota dari daftar yang tersedia.',
        ]);

        MuaProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return back()->with('success', 'Profil studio berhasil diperbarui.');
    }

    // Action Tambah Portofolio Foto
    public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'], // Maks 3MB
        ]);

        // Simpan file ke folder storage/app/public/portfolios, karena ga ada arg public dia up ke default, karna skrg pakai supabase dia kesana
        $path = $request->file('image')->store('portfolios');

        auth()->user()->portfolios()->create([
            'title' => $validated['title'],
            'image_url' => $path, // Menyimpan relative path file di storage
        ]);

        return back()->with('success', 'Foto portofolio rias berhasil ditambahkan!');
    }

    // Action Hapus Portofolio
    public function destroyPortfolio(Portfolio $portfolio)
    {
        if ($portfolio->user_id !== auth()->id()) {
            abort(403);
        }
        
        // Hapus file fisik dari storage jika file ada
        if ($portfolio->image_url && Storage::exists($portfolio->image_url)) {
            Storage::delete($portfolio->image_url);
        }

        $portfolio->delete();
        return back()->with('success', 'Portofolio berhasil dihapus.');
    }


    // Menampilkan halaman form edit profil
    public function editProfile()
    {
        return view('dashboard.profile', [
            'user' => auth()->user()
        ]);
    }

    // Memproses update data profil & kredensial
    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'current_password.required_with' => 'Masukkan password saat ini untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $emailChanged = $validated['email'] !== $user->email;

        // Reset verifikasi email jika alamat email diganti
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        // Hash password jika kolom diisi
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email verifikasi ke alamat email baru.', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }

            return redirect()->route('verification.notice')
                ->with('message', 'Email berhasil diperbarui. Silakan verifikasi alamat email baru Anda.');
        }

        return redirect()->route('dashboard')->with('success', 'Profil dan kredensial akun berhasil diperbarui!');
    }



    /**
     * MUA mengunggah foto KTP / identitas
     */
    public function uploadIdCard(Request $request)
    {
        $request->validate([
            'id_card' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $profile = MuaProfile::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'studio_name' => auth()->user()->name.' Artistry',
                'city' => 'Padang',
            ]
        );

        // Simpan dulu berkas baru, baru hapus berkas lama agar data tidak hilang jika upload gagal.
        $path = $this->files->store($request->file('id_card'), 'id_cards');
        $oldPath = $profile->id_card_url;

        $profile->update([
            'id_card_url' => $path,
            'verification_status' => 'pending',
            'rejection_reason' => null,
        ]);

        if ($oldPath && $oldPath !== $path) {
            $this->files->delete($oldPath);
        }

        return back()->with('success', 'Foto identitas berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    /**
     * Admin menyetujui verifikasi MUA
     */
    public function verifyMua(MuaProfile $muaProfile)
    {
        $muaProfile->update([
            'verification_status' => 'verified',
            'rejection_reason' => null,
        ]);

        $this->notifier->muaVerificationResult($muaProfile, true);

        return back()->with('success', 'MUA berhasil diverifikasi!')
            ->with('ga_event', [
                'name' => 'mua_verified',
                'params' => ['mua_profile_id' => $muaProfile->id],
            ]);
    }

    /**
     * Admin menolak verifikasi MUA dengan alasan
     */
    public function rejectMua(Request $request, MuaProfile $muaProfile)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $muaProfile->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $this->notifier->muaVerificationResult($muaProfile, false);

        return back()->with('success', 'Verifikasi MUA ditolak.');
    }

    /**
     * Admin menyimpan pengaturan platform (rekening transfer).
     */
    public function updateSettings(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'bank_accounts' => ['required', 'array', 'min:1', 'max:10'],
            'bank_accounts.*.bank' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.account' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.holder' => ['nullable', 'string', 'max:100'],
        ]);

        $accounts = [];
        foreach ($validated['bank_accounts'] as $index => $row) {
            $bank = trim((string) ($row['bank'] ?? ''));
            $account = trim((string) ($row['account'] ?? ''));
            $holder = trim((string) ($row['holder'] ?? ''));

            if ($bank === '' && $account === '' && $holder === '') {
                continue;
            }

            if ($bank === '' || $account === '' || $holder === '') {
                return back()->withInput()->withErrors([
                    'bank_accounts' => 'Lengkapi nama bank, nomor rekening, dan nama pemilik pada baris ke-' . ((int) $index + 1) . '.',
                ]);
            }

            $accounts[] = [
                'bank' => $bank,
                'account' => $account,
                'holder' => $holder,
            ];
        }

        if (count($accounts) === 0) {
            return back()->withInput()->withErrors(['bank_accounts' => 'Minimal satu rekening platform harus diisi.']);
        }

        Setting::setJson('bank_accounts', $accounts);

        return redirect()->route('dashboard', ['tab' => 'settings'])
            ->with('success', 'Pengaturan rekening platform berhasil disimpan.');
    }
}
