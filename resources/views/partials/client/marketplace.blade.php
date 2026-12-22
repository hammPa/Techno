{{-- partials/client/marketplace.blade.php --}}
<section>
    <div class="mb-8 flex flex-col justify-between gap-4 border-b border-[#221a16]/15 pb-6 sm:flex-row sm:items-end">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Direktori mitra</span>
            <h2 class="mt-2 font-display text-[2rem] font-normal leading-[1.04] tracking-[-0.025em] lg:text-[2.4rem]">Katalog pilihan makeup artist</h2>
            <p class="mt-2 max-w-lg text-sm leading-6 text-[#221a16]/60">Pilih MUA terverifikasi dan atur jadwal janji rias langsung dari halaman profilnya.</p>
        </div>
        <span class="shrink-0 self-start text-[11px] font-medium uppercase tracking-[0.16em] text-[#221a16]/50 sm:self-auto">
            {{ method_exists($muaList, 'total') ? $muaList->total() : $muaList->count() }} MUA terverifikasi
        </span>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($muaList as $mua)
            @include('welcome.mua-card', ['mua' => $mua])
        @empty
            <div class="col-span-full border border-dashed border-[#221a16]/20 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl tracking-[-0.02em]">Belum ada MUA terverifikasi yang tersedia.</p>
                <p class="mt-2 text-sm text-[#221a16]/60">Silakan periksa kembali beberapa saat lagi.</p>
            </div>
        @endforelse
    </div>

    @if(method_exists($muaList, 'links'))
        <div class="mt-10 border-t border-[#221a16]/15 pt-6">
            {{ $muaList->fragment('marketplace')->links() }}
        </div>
    @endif
</section>
