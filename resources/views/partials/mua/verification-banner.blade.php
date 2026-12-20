@php
    $verifStatus = $profile->verification_status ?? 'unverified';
@endphp

@if($verifStatus === 'verified')
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-leaf/15 bg-sage px-4 py-3.5 text-leaf">
        <svg class="mt-0.5 size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <h4 class="text-sm font-medium">Akun terverifikasi</h4>
            <p class="mt-0.5 text-xs leading-relaxed text-leaf/80">Identitas KTP kamu telah disetujui. Layanan dan tokomu sekarang aktif dan tampil di halaman utama.</p>
        </div>
    </div>
@elseif($verifStatus === 'pending')
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-wheat-ink/15 bg-wheat px-4 py-3.5 text-wheat-ink">
        <svg class="mt-0.5 size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1">
            <h4 class="text-sm font-medium">KTP sedang diverifikasi admin</h4>
            <p class="mt-0.5 text-xs leading-relaxed text-wheat-ink/80">Dokumen identitasmu sedang dalam antrean pemeriksaan. Selama proses ini, profil tokomu belum muncul di landing page.</p>
        </div>
    </div>
@else
    <div class="panel mb-6 {{ $verifStatus === 'rejected' ? 'border-berry/30' : '' }} p-5">
        <div class="flex flex-col justify-between gap-3 border-b border-ink/10 pb-4 sm:flex-row sm:items-center">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 size-5 shrink-0 {{ $verifStatus === 'rejected' ? 'text-berry' : 'text-ink/70' }}" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zM7.5 15.375a3.75 3.75 0 017.5 0" />
                </svg>
                <div>
                    <h4 class="text-sm font-medium">
                        {{ $verifStatus === 'rejected' ? 'Verifikasi ditolak, silakan unggah ulang' : 'Wajib verifikasi KTP / identitas' }}
                    </h4>
                    <p class="mt-0.5 text-xs leading-relaxed text-ink/70">Klien hanya dapat melihat dan memesan MUA yang telah lolos verifikasi identitas resmi.</p>
                </div>
            </div>
            <span class="self-start rounded-md px-2.5 py-1 text-xs font-medium sm:self-auto {{ $verifStatus === 'rejected' ? 'bg-blush text-berry' : 'bg-ink/[0.06] text-ink/70' }}">
                {{ $verifStatus }}
            </span>
        </div>

        @if($verifStatus === 'rejected' && $profile->rejection_reason)
            <div class="mt-4 flex items-start gap-2 rounded-xl border border-berry/20 bg-blush px-4 py-3 text-xs text-berry">
                <span class="shrink-0 font-medium">Alasan penolakan:</span>
                <span>{{ $profile->rejection_reason }}</span>
            </div>
        @endif

        <form action="{{ route('mua.identity.upload') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
            @csrf
            <div class="flex-1">
                <input type="file" name="id_card" accept="image/jpeg,image/png,image/webp" required
                    class="block w-full cursor-pointer rounded-lg border border-ink/15 bg-paper/60 px-3 py-2 text-xs text-ink/70 file:mr-3 file:rounded-md file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-paper hover:file:bg-berry">
                <span class="mt-1.5 block text-[11px] leading-relaxed text-ink/65">Format gambar: JPG, PNG, atau WEBP. Maks 3MB. Pastikan foto dan NIK terbaca jelas.</span>
            </div>
            <button type="submit" class="btn-ink shrink-0 self-end whitespace-nowrap px-4 py-2.5 text-xs sm:self-auto">
                Kirim KTP
            </button>
        </form>
    </div>
@endif
