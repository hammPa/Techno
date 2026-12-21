{{-- partials/client/booking/proof-upload.blade.php  |  butuh: $b, $uploadLabel, $submitLabel
     Bagian bawah form pembayaran: input bukti transfer + tombol kirim. Dipakai di dalam <form>. --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0 flex-1">
        <label for="proof-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">{{ $uploadLabel }}</label>
        <input id="proof-{{ $b->id }}" type="file" name="proof_image" accept="image/*" required
            class="block w-full cursor-pointer text-sm text-ink/60 file:mr-3 file:rounded-none file:border-0 file:bg-ink file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-paper hover:file:bg-berry">
    </div>
    <button type="submit"
        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">
        {{ $submitLabel }}
    </button>
</div>
