{{-- partials/client/booking/completion-code.blade.php  |  butuh: $b --}}
<div class="flex flex-col justify-between gap-5 rounded-xl bg-ink p-5 text-paper sm:flex-row sm:items-center sm:p-6">
    <div>
        <h4 class="font-display text-xl font-normal tracking-tight">Kode penyelesaian reservasi</h4>
        <p class="mt-1.5 max-w-md text-sm leading-relaxed text-paper/70">
            Tagihan telah lunas. Berikan kode 4 digit ini ke MUA <strong class="font-semibold text-paper">hanya setelah sesi makeup selesai</strong>.
        </p>
    </div>
    <div class="shrink-0 rounded-lg bg-paper px-6 py-3 text-center text-ink">
        <span class="block pl-[0.3em] font-mono text-3xl font-semibold tracking-[0.3em]">{{ $b->completion_code }}</span>
    </div>
</div>
