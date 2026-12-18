{{-- partials/client/booking/proof-upload.blade.php  |  butuh: $b, $uploadLabel, $submitLabel
     Bagian bawah form pembayaran: input bukti transfer + tombol kirim. Dipakai di dalam <form>. --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0 flex-1">
        <label for="proof-{{ $b->id }}" class="field-label">{{ $uploadLabel }}</label>
        <input id="proof-{{ $b->id }}" type="file" name="proof_image" accept="image/*" required
            class="block w-full cursor-pointer text-sm text-ink/60 file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-paper hover:file:bg-berry">
    </div>
    <button type="submit"
        class="btn-ink shrink-0 whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-50">
        {{ $submitLabel }}
    </button>
</div>
