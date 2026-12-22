<section class="overflow-hidden border border-[#221a16]/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-[#221a16]/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Mitra</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Mitra makeup artist</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-[#221a16]/60">Total mitra yang terdaftar dan membuka booking jasa.</p>
        </div>
        <span class="shrink-0 border border-[#221a16]/15 bg-[#f3ede2] px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/60">{{ $muaUsers->count() }} mitra</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#221a16]/10 bg-[#f3ede2] text-[11px] uppercase tracking-[0.1em] text-[#221a16]/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Artisan / studio</th>
                    <th scope="col" class="px-4 py-3 font-medium">Kontak &amp; domisili</th>
                    <th scope="col" class="px-4 py-3 font-medium">Jumlah paket</th>
                    <th scope="col" class="px-4 py-3 font-medium">Total reservasi</th>
                    <th scope="col" class="px-4 py-3 font-medium">Instagram</th>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal gabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#221a16]/10">
                @forelse($muaUsers as $mua)
                    <tr class="align-top transition-colors hover:bg-[#f3ede2]/50">
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $mua->muaProfile->studio_name ?? $mua->name }}</span>
                            <span class="mt-0.5 block text-xs text-[#221a16]/50">{{ $mua->email }}</span>
                            @if($mua->muaProfile && $mua->muaProfile->bio)
                                <span class="mt-0.5 line-clamp-1 block max-w-xs text-xs text-[#221a16]/50">{{ $mua->muaProfile->bio }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if($mua->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $mua->phone) }}" target="_blank" rel="noopener"
                                   class="underline decoration-[#221a16]/25 underline-offset-4 hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">{{ $mua->phone }}</a>
                            @else
                                <span class="text-[#221a16]/40">&ndash;</span>
                            @endif
                            <span class="mt-0.5 block text-xs text-[#221a16]/50">{{ $mua->muaProfile->city ?? 'Belum atur kota' }}</span>
                        </td>
                        <td class="px-4 py-3.5">{{ $mua->services->count() }} paket</td>
                        <td class="px-4 py-3.5 font-medium">{{ $mua->mua_bookings_count }} order</td>
                        <td class="px-4 py-3.5">
                            @if($mua->muaProfile && $mua->muaProfile->instagram_username)
                                @php $ig = ltrim($mua->muaProfile->instagram_username, '@'); @endphp
                                <a href="https://instagram.com/{{ $ig }}" target="_blank" rel="noopener"
                                   class="underline decoration-[#221a16]/25 underline-offset-4 hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">&#64;{{ $ig }}</a>
                            @else
                                <span class="text-[#221a16]/40">&ndash;</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#221a16]/60">{{ $mua->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center text-[#221a16]/50">Belum ada mitra MUA yang mendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
