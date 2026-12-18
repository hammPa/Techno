<section class="panel overflow-hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/10 p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl font-normal tracking-tight sm:text-2xl">Akun klien</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Pengguna yang memesan layanan MUA.</p>
        </div>
        <span class="shrink-0 rounded-full border border-ink/10 bg-paper px-3 py-1 text-xs font-medium text-ink/55">{{ $clientUsers->count() }} klien</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-xs text-ink/55">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Nama lengkap</th>
                    <th scope="col" class="px-4 py-3 font-medium">Kontak (WhatsApp)</th>
                    <th scope="col" class="px-4 py-3 font-medium">Verifikasi email</th>
                    <th scope="col" class="px-4 py-3 font-medium">Total reservasi</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bergabung sejak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($clientUsers as $cli)
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $cli->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ $cli->email }}</span>
                        </td>
                        <td class="px-4 py-3.5">{{ $cli->phone ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            @if($cli->email_verified_at)
                                <span class="inline-block rounded-md bg-sage px-2 py-1 text-xs font-medium text-leaf">Aktif</span>
                            @else
                                <span class="inline-block rounded-md bg-wheat px-2 py-1 text-xs font-medium text-wheat-ink">Belum verifikasi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 font-medium">{{ $cli->client_bookings_count }} order</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/55">{{ $cli->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-14 text-center text-ink/55">Belum ada akun klien yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
