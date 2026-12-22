<section class="overflow-hidden border border-[#221a16]/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-[#221a16]/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Pengguna</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Akun klien</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-[#221a16]/60">Pengguna yang memesan layanan MUA.</p>
        </div>
        <span class="shrink-0 border border-[#221a16]/15 bg-[#f3ede2] px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/60">{{ $clientUsers->count() }} klien</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#221a16]/10 bg-[#f3ede2] text-[11px] uppercase tracking-[0.1em] text-[#221a16]/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Nama lengkap</th>
                    <th scope="col" class="px-4 py-3 font-medium">Kontak (WhatsApp)</th>
                    <th scope="col" class="px-4 py-3 font-medium">Verifikasi email</th>
                    <th scope="col" class="px-4 py-3 font-medium">Total reservasi</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bergabung sejak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#221a16]/10">
                @forelse($clientUsers as $cli)
                    <tr class="align-top transition-colors hover:bg-[#f3ede2]/50">
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $cli->name }}</span>
                            <span class="mt-0.5 block text-xs text-[#221a16]/50">{{ $cli->email }}</span>
                        </td>
                        <td class="px-4 py-3.5">{{ $cli->phone ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            @if($cli->email_verified_at)
                                <span class="inline-block bg-[#e3e9df] px-2 py-1 text-xs font-medium text-[#3f5f44]">Aktif</span>
                            @else
                                <span class="inline-block bg-[#f1e3c0] px-2 py-1 text-xs font-medium text-[#73510f]">Belum verifikasi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 font-medium">{{ $cli->client_bookings_count }} order</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#221a16]/60">{{ $cli->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-14 text-center text-[#221a16]/50">Belum ada akun klien yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
