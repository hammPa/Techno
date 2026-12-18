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
</head>
<body class="min-h-screen bg-paper px-4 py-6 font-sans text-ink antialiased sm:px-6 lg:px-10 lg:py-10">
    <div class="mx-auto max-w-6xl">

        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}"
            class="inline-flex items-center gap-2 rounded-sm text-sm text-ink/60 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
            <span aria-hidden="true">←</span>
            {{ auth()->check() ? 'Kembali ke marketplace' : 'Kembali ke beranda' }}
        </a>

        @if($errors->any())
            <div class="mt-5 rounded-r-lg border-l-2 border-berry bg-blush px-4 py-3 text-sm text-berry">
                <span class="mb-1 block font-medium">Periksa data reservasi Anda:</span>
                <ul class="list-disc space-y-0.5 pl-5 text-ink/80">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profil header -->
        <header class="panel mt-5 flex flex-col justify-between gap-6 p-6 sm:flex-row sm:items-center sm:p-8">
            <div class="flex min-w-0 items-center gap-5">
                <div class="flex size-16 shrink-0 items-center justify-center rounded-full bg-ink text-xl font-medium uppercase text-paper sm:size-20 sm:text-2xl">
                    {{ strtoupper(substr($mua->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <h1 class="font-display text-3xl font-normal leading-tight tracking-tight sm:text-4xl">{{ $mua->muaProfile->studio_name ?? $mua->name }}</h1>
                    <p class="mt-1 text-sm text-ink/60">{{ $mua->muaProfile->city ?? 'Padang' }} · Artisan: {{ $mua->name }}</p>

                    <!-- Rating ringkas -->
                    <div class="mt-2 flex items-center gap-1.5 text-sm">
                        <span aria-hidden="true">★</span>
                        <span class="font-medium">{{ $averageRating > 0 ? $averageRating : 'Baru' }}</span>
                        <span class="text-ink/50">({{ $totalReviews }} ulasan)</span>
                    </div>

                    @if($mua->muaProfile && $mua->muaProfile->instagram_username)
                        <a href="https://instagram.com/{{ ltrim($mua->muaProfile->instagram_username, '@') }}" target="_blank" rel="noopener"
                            class="mt-1.5 inline-block rounded-sm text-sm underline decoration-ink/30 underline-offset-4 hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                            Instagram @<span>{{ ltrim($mua->muaProfile->instagram_username, '@') }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Tombol WhatsApp langsung -->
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
            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" rel="noopener"
                class="btn-ink shrink-0 px-5 py-3">
                Hubungi via WhatsApp
            </a>
        </header>

        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-[1fr_24rem]">

            <!-- Kolom utama -->
            <div class="min-w-0 space-y-6">

                <!-- Jam operasional -->
                <section class="panel p-6 sm:p-7">
                    <h2 class="mb-5 font-display text-2xl font-normal tracking-tight">Jam operasional studio</h2>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 xl:grid-cols-7">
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
                            <div class="rounded-lg border px-2 py-3 text-center {{ $isOpen ? 'border-ink/10 bg-paper' : 'border-transparent bg-ink/[0.05] text-ink/45' }}">
                                <span class="block text-xs font-medium">{{ $dLabel }}</span>
                                @if($isOpen)
                                    <span class="mt-1 block whitespace-nowrap text-xs text-ink/60">{{ $sTime }}–{{ $eTime }}</span>
                                @else
                                    <span class="mt-1 block text-xs">Libur</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Galeri portofolio -->
                <section class="panel p-6 sm:p-7">
                    <h2 class="mb-5 font-display text-2xl font-normal tracking-tight">Galeri portofolio hasil rias</h2>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        @forelse ($mua->portfolios as $porto)
                            @php
                                $imgSrc = str_starts_with($porto->image_url, 'http') ? $porto->image_url : Storage::url($porto->image_url);
                            @endphp
                            <figure class="group">
                                <div class="aspect-[4/5] overflow-hidden rounded-lg bg-blush">
                                    <img src="{{ $imgSrc }}" alt="{{ $porto->title }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden h-full w-full items-center justify-center font-display text-3xl text-ink/35" aria-hidden="true">
                                        {{ strtoupper(substr($porto->title, 0, 1)) }}
                                    </div>
                                </div>
                                <figcaption class="mt-2 truncate text-xs text-ink/60">{{ $porto->title }}</figcaption>
                            </figure>
                        @empty
                            <p class="col-span-full rounded-lg border border-dashed border-ink/20 py-10 text-center text-sm text-ink/55">
                                MUA ini belum mengunggah foto portofolio.
                            </p>
                        @endforelse
                    </div>
                </section>

                <!-- Paket & tarif -->
                <section class="panel p-6 sm:p-7">
                    <h2 class="mb-2 font-display text-2xl font-normal tracking-tight">Pilihan paket &amp; tarif</h2>
                    <div>
                        @forelse ($mua->services as $srv)
                            <article class="flex flex-col justify-between gap-3 border-b border-ink/10 py-5 last:border-b-0 sm:flex-row sm:items-start">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-medium">{{ $srv->title }}</h3>
                                        <span class="rounded-md bg-ink/[0.06] px-2 py-0.5 text-xs font-medium text-ink/60">{{ $categoryLabels[$srv->category] ?? $srv->category }}</span>
                                    </div>
                                    <p class="mt-1.5 text-sm leading-relaxed text-ink/65">{{ $srv->description ?? 'Sudah termasuk hairdo/hijab do dan bulu mata.' }}</p>
                                    <span class="mt-1.5 block text-xs text-ink/50">Durasi: {{ $srv->duration_minutes }} menit</span>
                                </div>
                                <div class="shrink-0 sm:text-right">
                                    <span class="block font-display text-2xl leading-tight">Rp {{ number_format($srv->price, 0, ',', '.') }}</span>
                                    <a href="#reservasi" data-service-id="{{ $srv->id }}"
                                        class="js-pick-service mt-1.5 inline-block rounded-sm text-sm underline decoration-ink/30 underline-offset-4 hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                        Atur tanggal booking →
                                    </a>
                                </div>
                            </article>
                        @empty
                            <p class="py-10 text-center text-sm text-ink/60">Belum ada paket tarif yang terdaftar.</p>
                        @endforelse
                    </div>
                </section>

                <!-- Ulasan klien -->
                <section class="panel p-6 sm:p-7">
                    <div class="mb-2 flex items-baseline justify-between gap-4">
                        <h2 class="font-display text-2xl font-normal tracking-tight">Ulasan dari klien</h2>
                        <span class="text-sm text-ink/50">{{ $totalReviews }} ulasan</span>
                    </div>

                    @forelse ($mua->muaReviews as $rev)
                        <article class="border-b border-ink/10 py-5 last:border-b-0">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="truncate text-sm font-medium">{{ $rev->client->name }}</h3>
                                <div class="flex shrink-0 items-center gap-1 text-sm" aria-label="Rating {{ $rev->rating }} dari 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $rev->rating ? 'text-ink' : 'text-ink/20' }}">★</span>
                                    @endfor
                                    <span class="ml-1 text-xs text-ink/60">{{ $rev->rating }}.0</span>
                                </div>
                            </div>
                            @if($rev->comment)
                                <p class="mt-2 text-sm italic leading-relaxed text-ink/75">“{{ $rev->comment }}”</p>
                            @endif
                            <span class="mt-2 block text-xs text-ink/45">{{ $rev->created_at->diffForHumans() }}</span>
                        </article>
                    @empty
                        <p class="py-10 text-center text-sm text-ink/60">Belum ada ulasan untuk MUA ini.</p>
                    @endforelse
                </section>
            </div>

            <!-- Form reservasi (menempel di desktop) -->
            <aside id="reservasi" class="panel scroll-mt-6 p-6 sm:p-7 lg:sticky lg:top-6">
                <h2 class="font-display text-2xl font-normal tracking-tight">Reservasi jadwal rias</h2>
                <p class="mb-6 mt-1.5 text-sm leading-relaxed text-ink/60">Tentukan jadwal rias dan lokasi acara Anda.</p>

                @auth
                    @if(auth()->user()->role === 'client')
                        @if($mua->services->count() > 0)
                            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-5" id="form-booking">
                                @csrf
                                <input type="hidden" name="mua_id" value="{{ $mua->id }}">

                                <div>
                                    <label for="service_id" class="field-label">Pilih paket rias</label>
                                    <select id="service_id" name="service_id" required class="field">
                                        @foreach ($mua->services as $srv)
                                            <option value="{{ $srv->id }}" @selected(old('service_id') == $srv->id)>
                                                {{ $srv->title }} - Rp {{ number_format($srv->price, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="booking_date" class="field-label">Tanggal acara</label>
                                    <input type="date" name="booking_date" id="booking_date" min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}" required class="field">
                                    <span id="date-helper" class="mt-1.5 block text-xs"></span>
                                </div>

                                <div>
                                    <label for="booking_time" class="field-label">Waktu / jam mulai rias</label>
                                    <input type="time" name="booking_time" id="booking_time" value="{{ old('booking_time') }}" required
                                        class="field disabled:cursor-not-allowed disabled:bg-ink/[0.05] disabled:text-ink/40">
                                    <span id="time-helper" class="mt-1.5 block text-xs text-ink/55">Pilih tanggal terlebih dahulu</span>
                                </div>

                                <div>
                                    <label for="notes" class="field-label">Catatan tambahan (opsional)</label>
                                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Misal: request look soft korean / bawa lighting sendiri" class="field">
                                </div>

                                <div>
                                    <label for="location_address" class="field-label">Alamat lengkap lokasi janji rias</label>
                                    <textarea id="location_address" name="location_address" rows="3" required placeholder="Tuliskan alamat lengkap lokasi janji temu (contoh: Jl. Hamka No. 12, Hotel Truntum Padang Lt. 3)" class="field">{{ old('location_address') }}</textarea>
                                </div>

                                <button type="submit" id="btn-submit-booking" class="btn-ink w-full py-3 disabled:cursor-not-allowed disabled:opacity-40">
                                    Ajukan jadwal booking sekarang
                                </button>
                            </form>
                        @else
                            <p class="py-6 text-center text-sm text-ink/60">MUA ini belum membuka paket pemesanan.</p>
                        @endif
                    @else
                        <div class="rounded-r-lg border-l-2 border-wheat-ink/50 bg-wheat/60 px-4 py-3 text-sm text-wheat-ink">
                            Anda masuk dengan akun MUA. Masuklah dengan akun Klien jika ingin mengajukan reservasi.
                        </div>
                    @endif
                @else
                    <div class="panel-soft space-y-3 p-5">
                        <p class="text-sm leading-relaxed text-ink/70">Masuk terlebih dahulu untuk melakukan reservasi jadwal riasan dengan MUA ini.</p>
                        <a href="{{ route('login') }}" class="btn-ink px-5 py-2.5">
                            Masuk sekarang
                        </a>
                    </div>
                @endauth
            </aside>
        </div>
    </div>

    <!-- Script penguncian jam berdasarkan jadwal MUA -->
    <script>
        const muaSchedules = @json($mua->schedules->keyBy('day_of_week'));
        const dateInput = document.getElementById('booking_date');
        const timeInput = document.getElementById('booking_time');
        const dateHelper = document.getElementById('date-helper');
        const timeHelper = document.getElementById('time-helper');
        const submitBtn = document.getElementById('btn-submit-booking');

        function checkAvailability() {
            if (!dateInput || !dateInput.value) return;

            const selectedDate = new Date(dateInput.value + 'T00:00:00');
            const dayOfWeek = selectedDate.getDay(); // 0 = Minggu, 1 = Senin, dst.

            let schedule = muaSchedules[dayOfWeek];

            // Fallback default jika MUA belum atur jadwal
            let isActive = schedule ? schedule.is_active : (dayOfWeek !== 0);
            let startTime = schedule ? schedule.start_time.substring(0, 5) : '08:00';
            let endTime = schedule ? schedule.end_time.substring(0, 5) : '17:00';

            if (!isActive) {
                dateHelper.textContent = 'MUA libur pada hari ini. Silakan pilih tanggal lain.';
                dateHelper.className = 'mt-1.5 block text-xs font-semibold text-ink';
                timeInput.disabled = true;
                timeInput.value = '';
                timeHelper.textContent = 'Jam tidak tersedia karena MUA libur';
                timeHelper.className = 'mt-1.5 block text-xs text-ink/55';
                if (submitBtn) submitBtn.disabled = true;
            } else {
                dateHelper.textContent = 'MUA buka pada hari ini.';
                dateHelper.className = 'mt-1.5 block text-xs font-medium text-leaf';
                timeInput.disabled = false;
                timeInput.min = startTime;
                timeInput.max = endTime;
                timeHelper.textContent = `Pilih antara pukul ${startTime} s/d ${endTime} WIB`;
                timeHelper.className = 'mt-1.5 block text-xs text-ink/55';
                if (submitBtn) submitBtn.disabled = false;
            }
        }

        if (dateInput) {
            dateInput.addEventListener('change', checkAvailability);
            if (dateInput.value) checkAvailability();
        }

        // Tombol "Atur tanggal booking" pada tiap paket: pilih paketnya di form, lalu fokus ke tanggal
        document.querySelectorAll('.js-pick-service').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const select = document.getElementById('service_id');
                if (select) select.value = link.dataset.serviceId;

                const target = document.getElementById('reservasi');
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                if (dateInput) setTimeout(function () { dateInput.focus({ preventScroll: true }); }, 400);
            });
        });
    </script>
</body>
</html>
