{{--
    partials/mua/profile.blade.php
    Variabel: $profile, $portfolios (dipakai partial portofolio).
--}}

<div class="space-y-6">

    <!-- Profil studio -->
    <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
        <div class="mb-6 flex items-baseline gap-3 border-b border-[#221a16]/15 pb-4">
            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
            <div>
                <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Profil studio</h2>
                <p class="mt-1 text-sm leading-relaxed text-[#221a16]/60">Informasi ini tampil di halaman Anda untuk calon klien.</p>
            </div>
        </div>

        <form action="{{ route('mua.profile.update') }}" method="POST" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <label for="pr-studio" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama studio / brand</label>
                <input id="pr-studio" type="text" name="studio_name" value="{{ old('studio_name', $profile->studio_name) }}" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="pr-city" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Kota domisili</label>
                @php
                    $cityOptions = config('cities');
                    $selectedCity = old('city', $profile->city);
                    if ($selectedCity && ! array_key_exists($selectedCity, $cityOptions)) {
                        $cityOptions = [$selectedCity => $selectedCity] + $cityOptions;
                    }
                @endphp
                <select id="pr-city" name="city" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    <option value="" disabled {{ $selectedCity ? '' : 'selected' }}>Pilih kota</option>
                    @foreach($cityOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedCity === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pr-ig" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Username Instagram</label>
                <input id="pr-ig" type="text" name="instagram_username" value="{{ old('instagram_username', $profile->instagram_username) }}" placeholder="Tanpa tanda @" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div class="sm:col-span-3">
                <label for="pr-bio" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Bio / keahlian</label>
                <input id="pr-bio" type="text" name="bio" value="{{ old('bio', $profile->bio) }}" placeholder="Spesialisasi riasan wisuda glowing, adat Minang, bridal modern, dll." class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div class="flex justify-end border-t border-[#221a16]/10 pt-4 sm:col-span-3">
                <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                    Simpan profil
                </button>
            </div>
        </form>
    </section>

    <!-- Portofolio -->
    @include('partials.mua.portfolios')

    <!-- Akun -->
    <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-baseline gap-3">
                <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">03</span>
                <div>
                    <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Akun</h2>
                    <p class="mt-1 text-sm leading-relaxed text-[#221a16]/60">Keluar dari akun TemuMUA Anda. Anda bisa masuk kembali kapan saja.</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center border border-[#221a16]/25 bg-transparent px-4 py-2.5 text-sm font-medium text-[#221a16] transition-colors hover:border-[#221a16] hover:bg-[#221a16] hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                    Keluar dari akun
                </button>
            </form>
        </div>
    </section>
</div>
