{{-- partials/client/booking/proof-upload.blade.php  |  butuh: $b, $uploadLabel, $submitLabel
     Bagian bawah form pembayaran: input bukti transfer + tombol kirim. Dipakai di dalam <form>. --}}
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0 flex-1">
        <label for="proof-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">{{ $uploadLabel }}</label>
        <input id="proof-{{ $b->id }}" type="file" name="proof_image" accept="image/*" required
            class="block w-full cursor-pointer text-sm text-[#221a16]/60 file:mr-3 file:rounded-none file:border-0 file:bg-[#221a16] file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-[#f3ede2] hover:file:bg-[#8c3d26]">
    </div>
    <button type="submit"
        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">
        {{ $submitLabel }}
    </button>
</div>
