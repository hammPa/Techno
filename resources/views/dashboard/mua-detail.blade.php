<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $mua->muaProfile->studio_name ?? $mua->name }} - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="min-h-screen bg-[#f3ede2] font-sans text-[#221a16] antialiased">

    {{-- Bilah atas editorial --}}
    <header class="sticky top-0 z-30 border-b border-[#221a16]/15 bg-[#f3ede2]/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">TemuMUA</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}"
                class="inline-flex items-center gap-2 text-[13px] font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                <span aria-hidden="true">←</span>
                {{ auth()->check() ? 'Kembali ke marketplace' : 'Kembali ke beranda' }}
            </a>
        </div>
    </header>

    <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8 lg:py-12">

        @if($errors->any())
            <div class="mb-6 border-l-2 border-[#8c3d26] bg-[#f2ddd1] px-4 py-3.5 text-sm text-[#8c3d26]">
                <span class="mb-1 block font-medium">Periksa data reservasi Anda:</span>
                <ul class="list-disc space-y-0.5 pl-5 text-[#221a16]/75">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profil header -->
        <header class="relative overflow-hidden border border-[#221a16]/15 bg-white">
            <div class="grid lg:grid-cols-[1fr_auto]">
                <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-start sm:p-9">
                    <div class="flex size-20 shrink-0 items-center justify-center bg-[#221a16] font-display text-2xl uppercase text-[#f3ede2] sm:size-24 sm:text-3xl">
                        {{ strtoupper(substr($mua->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Profil makeup artist</span>
                        <h1 class="mt-2 font-display text-[2.5rem] font-normal leading-[0.98] tracking-[-0.03em] sm:text-5xl">{{ $mua->muaProfile->studio_name ?? $mua->name }}</h1>
                        <p class="mt-3 text-sm text-[#221a16]/55">{{ $mua->muaProfile->city ?? 'Padang' }} &middot; Artisan: {{ $mua->name }}</p>

                        <!-- Rating ringkas -->
                        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-[#8c3d26]" aria-hidden="true">★</span>
                                <span class="font-medium">{{ $averageRating > 0 ? $averageRating : 'Baru' }}</span>
                                <span class="text-[#221a16]/50">({{ $totalReviews }} ulasan)</span>
                            </span>
                            @if(optional($mua->muaProfile)->verification_status === 'verified')
                                <span class="inline-flex items-center gap-1 bg-[#e3e9df] px-2.5 py-1 text-[11px] font-medium text-[#3f5f44]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Terverifikasi
                                </span>
                            @endif
                        </div>

                        @if($mua->muaProfile && $mua->muaProfile->instagram_username)
                            <a href="https://instagram.com/{{ ltrim($mua->muaProfile->instagram_username, '@') }}" target="_blank" rel="noopener"
                                class="mt-3 inline-block text-sm text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 transition-colors hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                                Instagram @<span>{{ ltrim($mua->muaProfile->instagram_username, '@') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', (string) $mua->phone);
                    if (str_starts_with($cleanPhone, '0')) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                    }
                    $waText = urlencode("Halo {$mua->name}, saya melihat profil studio Anda di TemuMUA dan ingin bertanya jadwal/booking rias.");
                    $categoryLabels = [
                        'graduation' => 'Wisuda',
                        'wedding'    => 'Wedding',
                        'engagement' => 'Lamaran',
                        'photoshoot' => 'Photoshoot',
                        'other'      => 'Lainnya',
                    ];
                @endphp
                <div class="flex items-end border-t border-[#221a16]/15 p-6 sm:p-9 lg:border-l lg:border-t-0">
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" rel="noopener"
                        class="inline-flex w-full shrink-0 items-center justify-center gap-2 bg-[#221a16] px-6 py-3.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40 sm:w-auto">
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </header>

        <div class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-[1fr_24rem]">

            <!-- Kolom utama -->
            <div class="min-w-0 space-y-8">

                <!-- Jam operasional -->
                <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
                    <div class="mb-6 flex items-baseline gap-3 border-b border-[#221a16]/15 pb-4">
                        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
                        <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Jam operasional studio</h2>
                    </div>
                    <div class="grid grid-cols-2 gap-px border border-[#221a16]/10 bg-[#221a16]/10 sm:grid-cols-4 xl:grid-cols-7">
                        @php
                            $daysList = [
                                1 => 'Senin',
                                2 => 'Selasa',
                                3 => 'Rabu',
                                4 => 'Kamis',
                                5 => 'Jumat',
                                6 => 'Sabtu',
                                0 => 'Minggu',
                            ];
                            $schedulesMap = $mua->schedules->keyBy('day_of_week');
                        @endphp
                        @foreach ($daysList as $dIdx => $dLabel)
                            @php
                                $sch = $schedulesMap->get($dIdx);
                                $isOpen = $sch ? $sch->is_active : ($dIdx !== 0);
                                $sTime = $sch ? \Carbon\Carbon::parse($sch->start_time)->format('H:i') : '08:00';
                                $eTime = $sch ? \Carbon\Carbon::parse($sch->end_time)->format('H:i') : '17:00';
                            @endphp
                            <div class="px-2 py-4 text-center {{ $isOpen ? 'bg-white' : 'bg-[#f3ede2] text-[#221a16]/45' }}">
                                <span class="block text-[11px] font-medium uppercase tracking-[0.1em]">{{ $dLabel }}</span>
                                @if($isOpen)
                                    <span class="mt-1.5 block whitespace-nowrap text-xs tabular-nums text-[#221a16]/60">{{ $sTime }}–{{ $eTime }}</span>
                                @else
                                    <span class="mt-1.5 block text-xs">Libur</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Galeri portofolio -->
                <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
                    <div class="mb-6 flex items-baseline justify-between gap-4 border-b border-[#221a16]/15 pb-4">
                        <div class="flex items-baseline gap-3">
                            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
                            <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Galeri portofolio hasil rias</h2>
                        </div>
                        <span class="hidden text-xs text-[#221a16]/45 sm:block">{{ $mua->portfolios->count() }} karya</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        @forelse ($mua->portfolios as $porto)
                            @php
                                $imgSrc = str_starts_with($porto->image_url, 'http') ? $porto->image_url : Storage::url($porto->image_url);
                            @endphp
                            <figure class="group">
                                <div class="aspect-[4/5] overflow-hidden bg-[#f2ddd1]">
                                    <img src="{{ $imgSrc }}" alt="{{ $porto->title }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden h-full w-full items-center justify-center bg-[#f2ddd1] font-display text-3xl text-[#8c3d26]/70" aria-hidden="true">
                                        {{ strtoupper(substr($porto->title, 0, 1)) }}
                                    </div>
                                </div>
                                <figcaption class="mt-2.5 truncate text-xs text-[#221a16]/60">{{ $porto->title }}</figcaption>
                            </figure>
                        @empty
                            <p class="col-span-full border border-dashed border-[#221a16]/20 py-12 text-center text-sm text-[#221a16]/50">
                                MUA ini belum mengunggah foto portofolio.
                            </p>
                        @endforelse
                    </div>
                </section>

                <!-- Paket & tarif -->
                <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
                    <div class="mb-2 flex items-baseline gap-3">
                        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">03</span>
                        <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Pilihan paket &amp; tarif</h2>
                    </div>
                    <div>
                        @forelse ($mua->services as $srv)
                            <article class="flex flex-col justify-between gap-4 border-b border-[#221a16]/15 py-6 last:border-b-0 last:pb-0 sm:flex-row sm:items-start">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <h3 class="text-base font-medium tracking-tight">{{ $srv->title }}</h3>
                                        <span class="bg-[#221a16]/[0.06] px-2 py-0.5 text-[11px] font-medium text-[#221a16]/60">{{ $categoryLabels[$srv->category] ?? $srv->category }}</span>
                                    </div>
                                    <p class="mt-2 text-sm leading-6 text-[#221a16]/60">{{ $srv->description ?? 'Sudah termasuk hairdo/hijab do dan bulu mata.' }}</p>
                                    <span class="mt-2 block text-xs text-[#221a16]/45">Durasi {{ $srv->duration_minutes }} menit</span>
                                </div>
                                <div class="shrink-0 sm:text-right">
                                    <span class="block font-display text-[1.7rem] leading-none tracking-[-0.02em]">Rp {{ number_format($srv->price, 0, ',', '.') }}</span>
                                    <a href="#reservasi" data-service-id="{{ $srv->id }}"
                                        class="js-pick-service mt-2 inline-block text-[13px] font-medium text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 transition-colors hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                                        Atur tanggal booking →
                                    </a>
                                </div>
                            </article>
                        @empty
                            <p class="py-10 text-center text-sm text-[#221a16]/50">Belum ada paket tarif yang terdaftar.</p>
                        @endforelse
                    </div>
                </section>

                <!-- Ulasan klien -->
                <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
                    <div class="mb-2 flex items-baseline justify-between gap-4 border-b border-[#221a16]/15 pb-4">
                        <div class="flex items-baseline gap-3">
                            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">04</span>
                            <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Ulasan dari klien</h2>
                        </div>
                        <span class="text-xs text-[#221a16]/45">{{ $totalReviews }} ulasan</span>
                    </div>

                    @forelse ($mua->muaReviews as $rev)
                        <article class="border-b border-[#221a16]/15 py-5 last:border-b-0 last:pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="truncate text-sm font-medium">{{ $rev->client->name }}</h3>
                                <div class="flex shrink-0 items-center gap-1 text-sm" aria-label="Rating {{ $rev->rating }} dari 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $rev->rating ? 'text-[#221a16]' : 'text-[#221a16]/15' }}">★</span>
                                    @endfor
                                    <span class="ml-1 text-xs tabular-nums text-[#221a16]/50">{{ $rev->rating }}.0</span>
                                </div>
                            </div>
                            @if($rev->comment)
                                <p class="mt-2.5 text-sm italic leading-6 text-[#221a16]/65">“{{ $rev->comment }}”</p>
                            @endif
                            <span class="mt-2 block text-xs text-[#221a16]/40">{{ $rev->created_at->diffForHumans() }}</span>
                        </article>
                    @empty
                        <p class="py-10 text-center text-sm text-[#221a16]/50">Belum ada ulasan untuk MUA ini.</p>
                    @endforelse
                </section>
            </div>

            <!-- Form reservasi (menempel di desktop) -->
            <aside id="reservasi" class="scroll-mt-24 border border-[#221a16]/15 bg-white lg:sticky lg:top-24">
                <div class="relative overflow-hidden bg-[#221a16] px-6 py-6 text-[#f3ede2] sm:px-7">
                    <span class="pointer-events-none absolute -right-10 -top-10 size-32 border border-[#f3ede2]/10" aria-hidden="true"></span>
                    <span class="relative block text-[10px] font-medium uppercase tracking-[0.22em] text-[#f3ede2]/45">Form reservasi</span>
                    <h2 class="relative mt-2 font-display text-[1.7rem] font-normal leading-[1.05] tracking-[-0.02em]">Reservasi jadwal rias</h2>
                    <p class="relative mt-2 text-sm leading-6 text-[#f3ede2]/55">Tentukan jadwal rias dan lokasi acara Anda.</p>
                </div>

                <div class="p-6 sm:p-7">
                @auth
                    @if(auth()->user()->role === 'client')
                        @if($mua->services->count() > 0)
                            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-5" id="form-booking">
                                @csrf
                                <input type="hidden" name="mua_id" value="{{ $mua->id }}">

                                <div>
                                    <label for="service_id" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Pilih paket rias</label>
                                    <select id="service_id" name="service_id" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                                        @foreach ($mua->services as $srv)
                                            <option value="{{ $srv->id }}" data-duration="{{ $srv->duration_minutes }}" @selected((string) old('service_id', $selectedServiceId) === (string) $srv->id)>
                                                {{ $srv->title }} - Rp {{ number_format($srv->price, 0, ',', '.') }} ({{ $srv->duration_minutes }} menit)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="booking_date" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Tanggal acara</label>
                                    <input type="date" name="booking_date" id="booking_date" min="{{ date('Y-m-d') }}" value="{{ $selectedDate }}" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                                    <span id="date-helper" class="mt-1.5 block text-xs {{ $initialAvailability && $initialAvailability['is_open'] ? 'font-medium text-[#3f5f44]' : 'text-[#221a16]/55' }}">
                                        @if($initialAvailability && $initialAvailability['is_open'])
                                            MUA buka pukul {{ $initialAvailability['open_time'] }}–{{ $initialAvailability['close_time'] }} WIB pada hari {{ $initialAvailability['day_label'] }}.
                                        @elseif($selectedDate !== '')
                                            Memuat ketersediaan jadwal...
                                        @else
                                            Pilih tanggal untuk melihat jam yang tersedia.
                                        @endif
                                    </span>
                                </div>

                                <div>
                                    <span class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Waktu / jam mulai rias</span>
                                    <input type="hidden" name="booking_time" id="booking_time" value="{{ old('booking_time') }}">

                                    <div id="availability-panel" class="border border-[#221a16]/15 bg-[#f3ede2] p-3.5" aria-live="polite">
                                        <p id="availability-status" class="text-xs leading-relaxed text-[#221a16]/55">
                                            @if($initialAvailability && $initialAvailability['message'])
                                                {{ $initialAvailability['message'] }}
                                            @elseif($initialAvailability && $initialAvailability['is_open'])
                                                Slot tersedia: {{ collect($initialAvailability['slots'])->where('available', true)->count() }} dari {{ count($initialAvailability['slots']) }} · Jam buka {{ $initialAvailability['open_time'] }}–{{ $initialAvailability['close_time'] }} WIB · Durasi {{ $initialAvailability['duration_minutes'] }} menit.
                                            @else
                                                Pilih tanggal untuk melihat slot jam yang tersedia.
                                            @endif
                                        </p>
                                        <div id="slot-grid" class="mt-3 grid grid-cols-3 gap-2" role="group" aria-label="Pilihan jam mulai"></div>
                                        <div id="slot-legend" class="mt-3 items-center gap-4 text-[11px] text-[#221a16]/50" style="display: none;">
                                            <span class="inline-flex items-center gap-1.5">
                                                <span class="size-2 bg-white ring-1 ring-[#221a16]/20" aria-hidden="true"></span>
                                                Tersedia
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <span class="size-2 bg-[#221a16]/15" aria-hidden="true"></span>
                                                Terisi / lewat
                                            </span>
                                        </div>
                                    </div>

                                    <span id="time-helper" class="mt-1.5 block text-xs text-[#221a16]/55">Pilih tanggal lalu pilih salah satu jam mulai yang tersedia.</span>
                                </div>

                                <div>
                                    <label for="notes" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Catatan tambahan (opsional)</label>
                                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Misal: request look soft korean / bawa lighting sendiri" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                                </div>

                                <div>
                                    <label for="location_address" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Alamat lengkap lokasi janji rias</label>
                                    <textarea id="location_address" name="location_address" rows="3" required placeholder="Tuliskan alamat lengkap lokasi janji temu (contoh: Jl. Hamka No. 12, Hotel Truntum Padang Lt. 3)" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">{{ old('location_address') }}</textarea>
                                </div>

                                <button type="submit" id="btn-submit-booking" disabled class="inline-flex w-full items-center justify-center gap-2 bg-[#221a16] px-5 py-3.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">
                                    Ajukan jadwal booking sekarang
                                </button>
                            </form>
                        @else
                            <p class="py-6 text-center text-sm text-[#221a16]/50">MUA ini belum membuka paket pemesanan.</p>
                        @endif
                    @else
                        <div class="border-l-2 border-[#73510f]/50 bg-[#f1e3c0]/60 px-4 py-3 text-sm text-[#73510f]">
                            Anda masuk dengan akun MUA. Masuklah dengan akun Klien jika ingin mengajukan reservasi.
                        </div>
                    @endif
                @else
                    <div class="space-y-4">
                        <p class="text-sm leading-6 text-[#221a16]/60">Masuk terlebih dahulu untuk melakukan reservasi jadwal riasan dengan MUA ini.</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">
                            Masuk sekarang
                        </a>
                    </div>
                @endauth
                </div>
            </aside>
        </div>
    </div>

    <!-- Script ketersediaan slot real-time (dihitung dari database, tanpa cron) -->
    <script>
        const availabilityUrl = @json(route('mua.availability', $mua));
        let initialAvailability = @json($initialAvailability);
        let preferredInitialTime = @json(old('booking_time'));

        const dateInput = document.getElementById('booking_date');
        const serviceSelect = document.getElementById('service_id');
        const timeInput = document.getElementById('booking_time');
        const dateHelper = document.getElementById('date-helper');
        const timeHelper = document.getElementById('time-helper');
        const availabilityStatus = document.getElementById('availability-status');
        const slotGrid = document.getElementById('slot-grid');
        const slotLegend = document.getElementById('slot-legend');
        const submitBtn = document.getElementById('btn-submit-booking');

        let currentAvailability = null;
        let selectedTime = null;
        let requestCounter = 0;

        function setSubmitState() {
            if (submitBtn) submitBtn.disabled = !selectedTime;
        }

        function setStatus(text) {
            if (availabilityStatus) availabilityStatus.textContent = text;
        }

        function slotButtonClass(available, selected) {
            if (selected) {
                return 'flex flex-col items-center justify-center border border-[#221a16] bg-[#221a16] px-2 py-2 text-xs text-[#f3ede2] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50';
            }

            if (available) {
                return 'flex flex-col items-center justify-center border border-[#221a16]/20 bg-white px-2 py-2 text-xs text-[#221a16] transition-colors hover:border-[#221a16] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50';
            }

            return 'flex flex-col items-center justify-center border border-transparent bg-[#221a16]/[0.05] px-2 py-2 text-xs text-[#221a16]/45 cursor-not-allowed';
        }

        function updateSlotSelection() {
            if (!slotGrid) return;

            slotGrid.querySelectorAll('button[data-time]').forEach(function (button) {
                const available = button.dataset.available === '1';
                const selected = available && button.dataset.time === selectedTime;
                button.className = slotButtonClass(available, selected);
                button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
        }

        function updateHelpers() {
            if (timeInput) timeInput.value = selectedTime || '';

            if (!timeHelper) return;

            timeHelper.className = 'mt-1.5 block text-xs text-[#221a16]/55';

            if (!currentAvailability) {
                timeHelper.textContent = 'Pilih tanggal terlebih dahulu.';
                return;
            }

            if (selectedTime && currentAvailability.slots) {
                const slot = currentAvailability.slots.find(function (item) {
                    return item.time === selectedTime;
                });

                if (slot) {
                    timeHelper.textContent = `Jam mulai dipilih: ${slot.time} WIB (perkiraan selesai ${slot.end_time} WIB).`;
                    timeHelper.className = 'mt-1.5 block text-xs font-medium text-[#3f5f44]';
                    return;
                }
            }

            if (currentAvailability.is_open) {
                timeHelper.textContent = 'Pilih salah satu jam mulai yang tersedia.';
            } else {
                timeHelper.textContent = 'Tidak ada jam yang bisa dipilih pada tanggal ini.';
            }
        }

        function renderAvailability(data) {
            currentAvailability = data;

            const slots = data.slots || [];
            const availableTimes = slots.filter(function (slot) {
                return slot.available;
            }).map(function (slot) {
                return slot.time;
            });

            if (preferredInitialTime) {
                if (availableTimes.includes(preferredInitialTime)) {
                    selectedTime = preferredInitialTime;
                }
                preferredInitialTime = null;
            }

            if (selectedTime && !availableTimes.includes(selectedTime)) {
                selectedTime = null;
            }

            if (dateHelper) {
                if (!data.is_open) {
                    dateHelper.textContent = `MUA libur pada hari ${data.day_label}. Silakan pilih tanggal lain.`;
                    dateHelper.className = 'mt-1.5 block text-xs text-[#221a16]/55';
                } else {
                    dateHelper.textContent = `MUA buka pukul ${data.open_time}–${data.close_time} WIB pada hari ${data.day_label}.`;
                    dateHelper.className = 'mt-1.5 block text-xs font-medium text-[#3f5f44]';
                }
            }

            if (data.message) {
                setStatus(data.message);
            } else {
                setStatus(`Slot tersedia: ${availableTimes.length} dari ${slots.length} · Jam buka ${data.open_time}–${data.close_time} WIB · Durasi ${data.duration_minutes} menit.`);
            }

            if (slotGrid) {
                slotGrid.innerHTML = '';

                if (data.is_open) {
                    slots.forEach(function (slot) {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.dataset.time = slot.time;
                        button.dataset.available = slot.available ? '1' : '0';
                        button.disabled = !slot.available;
                        const isPast = slot.reason === 'past';

                        button.title = slot.available
                            ? `Pilih jam mulai ${slot.time} WIB (perkiraan selesai ${slot.end_time} WIB)`
                            : (isPast
                                ? `Waktu sudah lewat (${slot.time} WIB)`
                                : `Sudah terisi (${slot.time}–${slot.end_time} WIB)`);

                        const timeLabel = document.createElement('span');
                        timeLabel.className = 'font-medium tabular-nums';
                        timeLabel.textContent = slot.time;

                        const metaLabel = document.createElement('span');
                        metaLabel.className = slot.available ? 'mt-0.5 text-[10px] opacity-60' : 'mt-0.5 text-[10px]';
                        metaLabel.textContent = slot.available ? `s/d ${slot.end_time}` : (isPast ? 'Lewat' : 'Terisi');

                        button.append(timeLabel, metaLabel);

                        if (slot.available) {
                            button.addEventListener('click', function () {
                                selectedTime = slot.time;
                                updateSlotSelection();
                                updateHelpers();
                                setSubmitState();
                            });
                        }

                        slotGrid.appendChild(button);
                    });
                }
            }

            if (slotLegend) {
                slotLegend.style.display = data.is_open && slots.length > 0 ? 'flex' : 'none';
            }

            updateSlotSelection();
            updateHelpers();
            setSubmitState();
        }

        function resetAvailability(message) {
            requestCounter++;
            currentAvailability = null;
            selectedTime = null;
            preferredInitialTime = null;

            if (slotGrid) slotGrid.innerHTML = '';
            if (slotLegend) slotLegend.style.display = 'none';
            if (timeInput) timeInput.value = '';
            if (dateHelper) {
                dateHelper.textContent = 'Pilih tanggal untuk melihat jam yang tersedia.';
                dateHelper.className = 'mt-1.5 block text-xs text-[#221a16]/55';
            }

            setStatus(message);
            updateHelpers();
            setSubmitState();
        }

        async function loadAvailability() {
            if (!dateInput || !serviceSelect || !dateInput.value || !serviceSelect.value) {
                resetAvailability('Pilih tanggal untuk melihat slot jam yang tersedia.');
                return;
            }

            const requestId = ++requestCounter;
            currentAvailability = null;
            selectedTime = null;
            preferredInitialTime = null;

            if (slotGrid) slotGrid.innerHTML = '';
            if (slotLegend) slotLegend.style.display = 'none';
            if (timeInput) timeInput.value = '';
            if (dateHelper) {
                dateHelper.textContent = 'Memeriksa ketersediaan jadwal...';
                dateHelper.className = 'mt-1.5 block text-xs text-[#221a16]/55';
            }
            if (timeHelper) {
                timeHelper.textContent = 'Memuat ketersediaan jam...';
                timeHelper.className = 'mt-1.5 block text-xs text-[#221a16]/55';
            }
            setStatus('Memeriksa ketersediaan jadwal...');
            setSubmitState();

            try {
                const url = new URL(availabilityUrl, window.location.origin);
                url.searchParams.set('date', dateInput.value);
                url.searchParams.set('service_id', serviceSelect.value);

                const response = await fetch(url.toString(), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    let message = 'Gagal memuat ketersediaan jadwal. Silakan coba lagi.';

                    if (response.status === 422) {
                        const body = await response.json().catch(function () { return null; });
                        message = body?.errors?.date?.[0] || body?.errors?.service_id?.[0] || body?.message || message;
                    }

                    throw new Error(message);
                }

                const data = await response.json();

                if (requestId !== requestCounter) return;

                renderAvailability(data);
            } catch (error) {
                if (requestId !== requestCounter) return;

                currentAvailability = null;
                selectedTime = null;
                setStatus(error.message || 'Gagal memuat ketersediaan jadwal. Silakan coba lagi.');
                if (dateHelper) {
                    dateHelper.textContent = 'Ketersediaan jadwal tidak dapat dimuat.';
                    dateHelper.className = 'mt-1.5 block text-xs text-[#8c3d26]';
                }
                updateHelpers();
                setSubmitState();
            }
        }

        if (dateInput && serviceSelect && slotGrid) {
            dateInput.addEventListener('change', function () {
                selectedTime = null;
                preferredInitialTime = null;
                loadAvailability();
            });

            serviceSelect.addEventListener('change', function () {
                selectedTime = null;
                preferredInitialTime = null;
                loadAvailability();
            });

            if (initialAvailability) {
                renderAvailability(initialAvailability);
            } else if (dateInput.value) {
                loadAvailability();
            } else {
                resetAvailability('Pilih tanggal untuk melihat slot jam yang tersedia.');
            }
        }

        // Tombol "Atur tanggal booking" pada tiap paket: pilih paketnya di form, lalu fokus ke tanggal
        document.querySelectorAll('.js-pick-service').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const select = document.getElementById('service_id');
                if (select && select.value !== link.dataset.serviceId) {
                    select.value = link.dataset.serviceId;
                    select.dispatchEvent(new Event('change'));
                }

                const target = document.getElementById('reservasi');
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                if (dateInput) setTimeout(function () { dateInput.focus({ preventScroll: true }); }, 400);
            });
        });
    </script>
    @include('partials.cookie-consent')
</body>
</html>
