<section class="overflow-hidden border border-ink/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Mitra</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Mitra makeup artist</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink/60">Total mitra yang terdaftar dan membuka booking jasa.</p>
        </div>
        <span class="shrink-0 border border-ink/15 bg-paper px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-ink/60">{{ $muaUsers->count() }} mitra</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-[11px] uppercase tracking-[0.1em] text-ink/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Artisan / studio</th>
                    <th scope="col" class="px-4 py-3 font-medium">Kontak &amp; domisili</th>
                    <th scope="col" class="px-4 py-3 font-medium">Jumlah paket</th>
                    <th scope="col" class="px-4 py-3 font-medium">Total reservasi</th>
                    <th scope="col" class="px-4 py-3 font-medium">Instagram</th>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal gabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($muaUsers as $mua)
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $mua->muaProfile->studio_name ?? $mua->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $mua->email }}</span>
                            @if($mua->muaProfile && $mua->muaProfile->bio)
                                <span class="mt-0.5 line-clamp-1 block max-w-xs text-xs text-ink/50">{{ $mua->muaProfile->bio }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if($mua->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $mua->phone) }}" target="_blank" rel="noopener"
                                   class="underline decoration-ink/25 underline-offset-4 hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">{{ $mua->phone }}</a>
                            @else
                                <span class="text-ink/40">&ndash;</span>
                            @endif
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $mua->muaProfile->city ?? 'Belum atur kota' }}</span>
                        </td>
                        <td class="px-4 py-3.5">{{ $mua->services->count() }} paket</td>
                        <td class="px-4 py-3.5 font-medium">{{ $mua->mua_bookings_count }} order</td>
                        <td class="px-4 py-3.5">
                            @if($mua->muaProfile && $mua->muaProfile->instagram_username)
                                @php $ig = ltrim($mua->muaProfile->instagram_username, '@'); @endphp
                                <a href="https://instagram.com/{{ $ig }}" target="_blank" rel="noopener"
                                   class="underline decoration-ink/25 underline-offset-4 hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">&#64;{{ $ig }}</a>
                            @else
                                <span class="text-ink/40">&ndash;</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/60">{{ $mua->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center text-ink/50">Belum ada mitra MUA yang mendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
