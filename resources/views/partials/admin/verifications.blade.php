@php
    $pendingMuas = $muaUsers->filter(fn($u) => optional($u->muaProfile)->verification_status === 'pending');
@endphp

<section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
    <div class="mb-6 flex items-baseline gap-3 border-b border-[#221a16]/15 pb-4">
        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Identitas mitra</span>
            <h2 class="mt-1.5 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Antrean verifikasi KTP MUA</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-[#221a16]/60">Tinjau foto identitas mitra MUA. Setelah disetujui, toko MUA otomatis tampil di katalog halaman utama.</p>
        </div>
    </div>

    @if($pendingMuas->isEmpty())
        <div class="border border-dashed border-[#221a16]/20 px-6 py-12 text-center">
            <p class="font-display text-xl tracking-[-0.02em]">Tidak ada pengajuan verifikasi KTP yang menunggu.</p>
            <p class="mt-2 text-sm text-[#221a16]/60">Semua dokumen MUA sudah diverifikasi, atau belum ada yang mengajukan.</p>
        </div>
    @else
        <div class="divide-y divide-[#221a16]/10 overflow-hidden border border-[#221a16]/15">
            @foreach($pendingMuas as $mua)
                @php
                    $prof        = $mua->muaProfile;
                    $displayName = $prof->studio_name ?? $mua->name;
                    $confirmMsg  = 'Setujui identitas ' . $displayName . '? Toko akan langsung aktif di halaman utama.';
                @endphp
                <div class="flex flex-col justify-between gap-4 p-4 sm:px-5 sm:py-5 md:flex-row md:items-center">
                    <div class="min-w-0 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-display text-xl font-normal tracking-[-0.02em]">{{ $displayName }}</h3>
                            <span class="bg-[#f1e3c0] px-2 py-0.5 text-xs font-medium text-[#73510f]">Menunggu verifikasi</span>
                        </div>
                        <dl class="flex flex-wrap gap-x-5 gap-y-1 text-sm text-[#221a16]/60">
                            <div class="flex gap-1"><dt>Pemilik:</dt><dd class="font-medium text-[#221a16]">{{ $mua->name }}</dd></div>
                            <div class="flex gap-1"><dt>Email:</dt><dd class="font-medium text-[#221a16]">{{ $mua->email }}</dd></div>
                            <div class="flex gap-1"><dt>Kota:</dt><dd class="font-medium text-[#221a16]">{{ $prof->city ?? '-' }}</dd></div>
                        </dl>

                        @if($prof->id_card_url)
                            <a href="{{ route('files.id-card', $prof) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-block text-sm text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                                Buka foto KTP (tab baru) →
                            </a>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-2 self-end md:self-auto">
                        <form action="{{ route('admin.mua.verify', $prof) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm(@js($confirmMsg))"
                                class="inline-flex items-center justify-center whitespace-nowrap bg-[#221a16] px-3.5 py-2 text-xs font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                Setujui
                            </button>
                        </form>

                        <button type="button" onclick="openRejectModal(@js($prof->id), @js($displayName))"
                            class="whitespace-nowrap border border-[#8c3d26]/25 px-3.5 py-2 text-xs font-medium text-[#8c3d26] transition-colors hover:bg-[#f2ddd1] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/40">
                            Tolak
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
