@php
    $categoryLabels = config('categories');
    $categories = ['' => 'Semua'] + collect($categoryLabels)
        ->except(['other'])
        ->all();
@endphp

<section class="mx-auto max-w-6xl px-4 pb-12 pt-12 sm:px-6 sm:pb-14 sm:pt-16">
    <h1 class="js-hero-item max-w-3xl font-display text-[2.5rem] font-normal leading-[1.08] tracking-[-0.01em] text-ink sm:text-5xl lg:text-[3.4rem]">
        Temukan sentuhan riasan sempurna untuk hari bahagiamu
    </h1>
    <p class="js-hero-item mt-4 max-w-xl text-[15px] leading-relaxed text-ink/65 sm:text-base">
        Jelajahi karya makeup artist yang identitasnya sudah terverifikasi, untuk wisuda, wedding, lamaran, hingga photoshoot.
    </p>

    <!-- Pencarian -->
    <form action="{{ route('home') }}#katalog" method="GET" role="search"
        class="js-hero-item mt-8 flex max-w-xl items-center gap-2 rounded-xl border border-ink/15 bg-white p-2 transition-colors focus-within:border-ink/40 focus-within:ring-4 focus-within:ring-ink/[0.05]">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <label for="q" class="sr-only">Cari MUA</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama MUA, studio, atau kota"
            class="min-w-0 flex-1 border-0 bg-transparent px-2.5 py-2 text-sm text-ink placeholder:text-ink/40 focus:outline-none focus:ring-0">
        @if(request('q'))
            <a href="{{ route('home', array_filter(['category' => request('category')])) }}#katalog" aria-label="Hapus kata kunci"
               class="shrink-0 rounded-md p-1.5 text-ink/40 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
        @endif
        <button type="submit"
            class="shrink-0 rounded-lg bg-ink px-5 py-2 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
            Cari
        </button>
    </form>

    <!-- Kategori cepat -->
    <div class="js-hero-item mt-4 flex flex-wrap items-center gap-2">
        @foreach($categories as $key => $label)
            @php $active = request('category', '') === $key; @endphp
            <a href="{{ route('home', array_filter(['category' => $key, 'q' => request('q')])) }}#katalog"
               @if($active) aria-current="true" @endif
               class="rounded-lg border px-3 py-1.5 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50
                      {{ $active ? 'border-ink bg-ink text-paper' : 'border-ink/15 bg-white/70 text-ink/65 hover:border-ink/35 hover:text-ink' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</section>
