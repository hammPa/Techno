{{-- partials/client/booking/completion-code.blade.php  |  butuh: $b --}}
<div class="flex flex-col justify-between gap-5 bg-ink p-5 text-paper sm:flex-row sm:items-center sm:p-6">
    <div>
        <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-paper/45">Kode penyelesaian</span>
        <h4 class="mt-1.5 font-display text-2xl font-normal tracking-[-0.02em]">Kode penyelesaian reservasi</h4>
        <p class="mt-2 max-w-md text-sm leading-6 text-paper/60">
            Tagihan telah lunas. Berikan kode 4 digit ini ke MUA <strong class="font-semibold text-paper">hanya setelah sesi makeup selesai</strong>.
        </p>
    </div>
    <div class="shrink-0 border border-paper/15 bg-paper px-6 py-3.5 text-center text-ink">
        <span class="block pl-[0.3em] font-mono text-3xl font-semibold tracking-[0.3em]">{{ $b->completion_code }}</span>
    </div>
</div>
