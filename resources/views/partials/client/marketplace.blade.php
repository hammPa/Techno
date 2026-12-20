{{-- partials/client/marketplace.blade.php --}}
<div>
    <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-2xl font-normal leading-tight tracking-tight lg:text-[2rem]">Katalog pilihan makeup artist</h2>
            <p class="mt-1.5 text-sm leading-relaxed text-ink/70">Pilih MUA dan atur jadwal janji rias langsung.</p>
        </div>
        <span class="text-sm text-ink/65">
            {{ method_exists($muaList, 'total') ? $muaList->total() : $muaList->count() }} terverifikasi
        </span>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($muaList as $mua)
            @include('welcome.mua-card', ['mua' => $mua])
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-ink/20 bg-white px-6 py-16 text-center">
                <p class="text-sm font-medium">Belum ada MUA terverifikasi yang tersedia.</p>
                <p class="mt-1 text-xs text-ink/70">Silakan periksa kembali beberapa saat lagi.</p>
            </div>
        @endforelse
    </div>

    @if(method_exists($muaList, 'links'))
        <div class="mt-8">
            {{ $muaList->fragment('marketplace')->links() }}
        </div>
    @endif
</div>
