@php
    $verifStatus = $profile->verification_status ?? 'unverified';
@endphp

@if($verifStatus === 'verified')
    <div class="mb-6 flex items-start gap-3 border-l-2 border-leaf bg-sage px-4 py-3.5 text-leaf">
        <svg class="mt-0.5 size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <h4 class="text-sm font-medium">Akun terverifikasi</h4>
            <p class="mt-0.5 text-xs leading-relaxed text-leaf/80">Identitas KTP kamu telah disetujui. Layanan dan tokomu sekarang aktif dan tampil di halaman utama.</p>
        </div>
    </div>
@elseif($verifStatus === 'pending')
    <div class="mb-6 flex items-start gap-3 border-l-2 border-wheat-ink/50 bg-wheat px-4 py-3.5 text-wheat-ink">
        <svg class="mt-0.5 size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1">
            <h4 class="text-sm font-medium">KTP sedang diverifikasi admin</h4>
            <p class="mt-0.5 text-xs leading-relaxed text-wheat-ink/80">Dokumen identitasmu sedang dalam antrean pemeriksaan. Selama proses ini, profil tokomu belum muncul di landing page.</p>
        </div>
    </div>
@else
    <div class="mb-6 border bg-white p-5 sm:p-6 {{ $verifStatus === 'rejected' ? 'border-berry/30' : 'border-ink/15' }}">
        <div class="flex flex-col justify-between gap-3 border-b border-ink/10 pb-4 sm:flex-row sm:items-center">
            <div class="flex items-start gap-3">
                <span class="font-display text-sm {{ $verifStatus === 'rejected' ? 'text-berry' : 'text-berry' }}" aria-hidden="true">00</span>
                <div>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Verifikasi identitas</span>
                    <h4 class="mt-1 font-display text-xl font-normal tracking-[-0.02em]">
                        {{ $verifStatus === 'rejected' ? 'Verifikasi ditolak, silakan unggah ulang' : 'Wajib verifikasi KTP / identitas' }}
                    </h4>
                    <p class="mt-1 text-xs leading-relaxed text-ink/60">Klien hanya dapat melihat dan memesan MUA yang telah lolos verifikasi identitas resmi.</p>
                </div>
            </div>
            <span class="self-start px-2.5 py-1 text-xs font-medium sm:self-auto {{ $verifStatus === 'rejected' ? 'bg-blush text-berry' : 'bg-ink/[0.06] text-ink/60' }}">
                {{ $verifStatus }}
            </span>
        </div>

        @if($verifStatus === 'rejected' && $profile->rejection_reason)
            <div class="mt-4 flex items-start gap-2 border border-berry/20 bg-blush px-4 py-3 text-xs text-berry">
                <span class="shrink-0 font-medium">Alasan penolakan:</span>
                <span>{{ $profile->rejection_reason }}</span>
            </div>
        @endif

        <form action="{{ route('mua.identity.upload') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
            @csrf
            <div class="flex-1">
                <input type="file" name="id_card" accept="image/jpeg,image/png,image/webp" required
                    class="block w-full cursor-pointer border border-ink/15 bg-paper/60 px-3 py-2 text-xs text-ink/60 file:mr-3 file:rounded-none file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-paper hover:file:bg-berry">
                <span class="mt-1.5 block text-[11px] leading-relaxed text-ink/50">Format gambar: JPG, PNG, atau WEBP. Maks 3MB. Pastikan foto dan NIK terbaca jelas.</span>
            </div>
            <button type="submit" class="inline-flex shrink-0 items-center justify-center self-end whitespace-nowrap bg-ink px-4 py-2.5 text-xs font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper sm:self-auto">
                Kirim KTP
            </button>
        </form>
    </div>
@endif
