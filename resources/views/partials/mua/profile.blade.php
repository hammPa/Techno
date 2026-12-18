{{--
    partials/mua/profile.blade.php
    Variabel: $profile, $portfolios (dipakai partial portofolio).
--}}

<div class="space-y-6">

    <!-- Profil studio -->
    <section class="panel p-6 sm:p-7">
        <div class="mb-5">
            <h2 class="font-display text-2xl font-normal tracking-tight">Profil studio</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Informasi ini tampil di halaman Anda untuk calon klien.</p>
        </div>

        <form action="{{ route('mua.profile.update') }}" method="POST" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label for="pr-studio" class="field-label">Nama studio / brand</label>
                <input id="pr-studio" type="text" name="studio_name" value="{{ old('studio_name', $profile->studio_name) }}" required class="field">
            </div>
            <div>
                <label for="pr-city" class="field-label">Kota domisili</label>
                @php
                    $cityOptions = config('cities');
                    $selectedCity = old('city', $profile->city);
                    if ($selectedCity && ! array_key_exists($selectedCity, $cityOptions)) {
                        $cityOptions = [$selectedCity => $selectedCity] + $cityOptions;
                    }
                @endphp
                <select id="pr-city" name="city" required class="field">
                    <option value="" disabled {{ $selectedCity ? '' : 'selected' }}>Pilih kota</option>
                    @foreach($cityOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedCity === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pr-ig" class="field-label">Username Instagram</label>
                <input id="pr-ig" type="text" name="instagram_username" value="{{ old('instagram_username', $profile->instagram_username) }}" placeholder="Tanpa tanda @" class="field">
            </div>
            <div class="sm:col-span-3">
                <label for="pr-bio" class="field-label">Bio / keahlian</label>
                <input id="pr-bio" type="text" name="bio" value="{{ old('bio', $profile->bio) }}" placeholder="Spesialisasi riasan wisuda glowing, adat Minang, bridal modern, dll." class="field">
            </div>
            <div class="flex justify-end pt-2 sm:col-span-3">
                <button type="submit" class="btn-ink">
                    Simpan profil
                </button>
            </div>
        </form>
    </section>

    <!-- Portofolio -->
    @include('partials.mua.portfolios')

    <!-- Akun -->
    <section class="panel p-6 sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-display text-2xl font-normal tracking-tight">Akun</h2>
                <p class="mt-1 text-sm leading-relaxed text-ink/60">Keluar dari akun TemuMUA Anda. Anda bisa masuk kembali kapan saja.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" class="btn-outline">
                    Keluar dari akun
                </button>
            </form>
        </div>
    </section>
</div>
