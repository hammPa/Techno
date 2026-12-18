@php
    $pendingMuas = $muaUsers->filter(fn($u) => optional($u->muaProfile)->verification_status === 'pending');
@endphp

<section class="panel p-6 sm:p-7">
    <div class="mb-5">
        <h2 class="font-display text-2xl font-normal tracking-tight">Antrean verifikasi KTP MUA</h2>
        <p class="mt-1 text-sm leading-relaxed text-ink/60">Tinjau foto identitas mitra MUA. Setelah disetujui, toko MUA otomatis tampil di katalog halaman utama.</p>
    </div>

    @if($pendingMuas->isEmpty())
        <div class="rounded-xl border border-dashed border-ink/20 px-6 py-12 text-center">
            <p class="text-sm font-medium">Tidak ada pengajuan verifikasi KTP yang menunggu.</p>
            <p class="mt-1 text-sm text-ink/55">Semua dokumen MUA sudah diverifikasi, atau belum ada yang mengajukan.</p>
        </div>
    @else
        <div class="divide-y divide-ink/10 overflow-hidden rounded-xl border border-ink/10">
            @foreach($pendingMuas as $mua)
                @php
                    $prof        = $mua->muaProfile;
                    $displayName = $prof->studio_name ?? $mua->name;
                    $confirmMsg  = 'Setujui identitas ' . $displayName . '? Toko akan langsung aktif di halaman utama.';
                @endphp
                <div class="flex flex-col justify-between gap-4 p-4 sm:px-5 md:flex-row md:items-center">
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-medium">{{ $displayName }}</h3>
                            <span class="rounded-md bg-wheat px-2 py-0.5 text-xs font-medium text-wheat-ink">Menunggu verifikasi</span>
                        </div>
                        <dl class="flex flex-wrap gap-x-5 gap-y-1 text-sm text-ink/55">
                            <div class="flex gap-1"><dt>Pemilik:</dt><dd class="font-medium text-ink/75">{{ $mua->name }}</dd></div>
                            <div class="flex gap-1"><dt>Email:</dt><dd class="font-medium text-ink/75">{{ $mua->email }}</dd></div>
                            <div class="flex gap-1"><dt>Kota:</dt><dd class="font-medium text-ink/75">{{ $prof->city ?? '-' }}</dd></div>
                        </dl>

                        @if($prof->id_card_url)
                            <a href="{{ Storage::url($prof->id_card_url) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-block rounded-sm text-sm text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                Buka foto KTP (tab baru)
                            </a>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-2 self-end md:self-auto">
                        <form action="{{ route('admin.mua.verify', $prof) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm(@js($confirmMsg))"
                                class="btn-ink whitespace-nowrap px-3.5 py-2 text-xs">
                                Setujui
                            </button>
                        </form>

                        <button type="button" onclick="openRejectModal(@js($prof->id), @js($displayName))"
                            class="whitespace-nowrap rounded-lg border border-berry/25 px-3.5 py-2 text-xs font-medium text-berry transition-colors hover:bg-blush focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">
                            Tolak
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
