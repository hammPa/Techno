<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $pendingVerificationsCount = $muaUsers->filter(fn($u) => optional($u->muaProfile)->verification_status === 'pending')->count();
    $pendingPaymentsCount      = $payments->where('status', 'pending')->count();
    $pendingPayoutsCount       = $payouts->where('status', 'pending')->count();

    // key => [label kartu, nilai kartu, label tab]
    $tabs = [
        'payments'      => ['Verifikasi masuk',    $pendingPaymentsCount . ' transfer',      'Verifikasi pembayaran (' . $pendingPaymentsCount . ')'],
        'verifications' => ['Verifikasi identitas', $pendingVerificationsCount . ' KTP masuk', 'Antrean KTP (' . $pendingVerificationsCount . ')'],
        'payouts'       => ['Pencairan mitra',     $pendingPayoutsCount . ' antrean',        'Pencairan dana MUA (' . $pendingPayoutsCount . ')'],
        'mua'           => ['Mitra MUA',           $muaUsers->count() . ' terdaftar',        'Daftar MUA (' . $muaUsers->count() . ')'],
        'clients'       => ['Akun klien',          $clientUsers->count() . ' pengguna',      'Daftar klien (' . $clientUsers->count() . ')'],
        'bookings'      => ['Booking',             $bookings->total() . ' reservasi',        'Booking (' . $bookings->total() . ')'],
        'settings'      => ['Pengaturan',          'Rekening platform',                      'Pengaturan'],
    ];
    $requestedTab = request('tab');
    $firstTab = is_string($requestedTab) && array_key_exists($requestedTab, $tabs) ? $requestedTab : 'payments';
@endphp
<body class="min-h-screen bg-paper font-sans text-ink antialiased">

    <header class="sticky top-0 z-30 border-b border-paper/10 bg-ink px-4 text-paper sm:px-6">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded-sm font-display text-2xl font-medium tracking-tight text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">TemuMUA</a>
                <span class="rounded-md bg-paper/10 px-2 py-0.5 text-xs font-medium text-paper/65">Admin</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-paper/50 sm:inline">{{ $user->email }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-sm text-sm font-medium text-paper/65 underline decoration-paper/25 underline-offset-4 transition-colors hover:text-paper hover:decoration-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <div class="mb-8">
            <h1 class="font-display text-3xl font-normal leading-tight tracking-tight lg:text-[2.5rem]">Dashboard administrator</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/60">Kelola konfirmasi pembayaran, pantau mitra MUA, dan data pengguna terdaftar.</p>
        </div>

        @if(session('success'))
            <div role="status" class="mb-6 rounded-r-lg border-l-2 border-leaf bg-sage px-4 py-3 text-sm text-leaf">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 rounded-r-lg border-l-2 border-berry bg-blush px-4 py-3 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Kartu statistik (sekaligus pindah tab) -->
        <div class="mb-8 grid grid-cols-1 gap-px overflow-hidden rounded-2xl border border-ink/10 bg-ink/10 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
            @foreach($tabs as $key => [$cardLabel, $cardValue])
                <button type="button" onclick="switchTab('{{ $key }}')" id="card-{{ $key }}"
                    class="tab-card p-5 text-left transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-berry/50
                           {{ $key === $firstTab ? 'bg-ink text-paper' : 'bg-white text-ink hover:bg-paper' }}">
                    <span class="block text-xs opacity-60">{{ $cardLabel }}</span>
                    <span class="mt-1.5 block font-display text-2xl leading-none">{{ $cardValue }}</span>
                </button>
            @endforeach
        </div>

        <!-- Tab -->
        <div class="mb-6 flex items-center gap-6 overflow-x-auto border-b border-ink/10" role="tablist">
            @foreach($tabs as $key => [, , $tabLabel])
                <button type="button" role="tab" onclick="switchTab('{{ $key }}')" id="btn-{{ $key }}" aria-selected="{{ $key === $firstTab ? 'true' : 'false' }}"
                    class="tab-btn -mb-px whitespace-nowrap border-b-2 px-0.5 pb-3 pt-1 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40
                           {{ $key === $firstTab ? 'border-ink text-ink' : 'border-transparent text-ink/50 hover:text-ink' }}">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        <div id="content-payments" class="tab-content {{ $firstTab === 'payments' ? '' : 'hidden' }}">@include('partials.admin.payments')</div>
        <div id="content-bookings" class="tab-content {{ $firstTab === 'bookings' ? '' : 'hidden' }}">@include('partials.admin.bookings')</div>
        <div id="content-verifications" class="tab-content {{ $firstTab === 'verifications' ? '' : 'hidden' }}">@include('partials.admin.verifications')</div>
        <div id="content-payouts" class="tab-content {{ $firstTab === 'payouts' ? '' : 'hidden' }}">@include('partials.admin.payouts')</div>
        <div id="content-mua" class="tab-content {{ $firstTab === 'mua' ? '' : 'hidden' }}">@include('partials.admin.mua')</div>
        <div id="content-clients" class="tab-content {{ $firstTab === 'clients' ? '' : 'hidden' }}">@include('partials.admin.clients')</div>
        <div id="content-settings" class="tab-content {{ $firstTab === 'settings' ? '' : 'hidden' }}">@include('partials.admin.settings')</div>
    </main>

    <!-- Modal tolak verifikasi KTP -->
    <div id="modal-reject-mua" role="dialog" aria-modal="true" aria-labelledby="reject-title"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-ink/50 p-4">
        <div class="w-full max-w-sm rounded-2xl border border-ink/10 bg-white p-6">
            <h3 id="reject-title" class="font-display text-2xl font-normal tracking-tight">Tolak verifikasi KTP</h3>
            <p id="reject-mua-name" class="mb-5 mt-1 text-sm text-ink/60"></p>

            <form id="form-reject-mua" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="rejection_reason" class="field-label">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                        placeholder="Contoh: Foto KTP buram, NIK tidak terbaca, atau nama tidak sesuai."
                        class="field resize-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-ink/10 pt-5">
                    <button type="button" onclick="closeRejectModal()" class="btn-quiet">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-berry px-5 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                        Kirim penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const BTN_ON   = ['border-ink', 'text-ink'];
        const BTN_OFF  = ['border-transparent', 'text-ink/50', 'hover:text-ink'];
        const CARD_ON  = ['bg-ink', 'text-paper'];
        const CARD_OFF = ['bg-white', 'text-ink', 'hover:bg-paper'];

        function switchTab(target) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const activeContent = document.getElementById(`content-${target}`);
            if (activeContent) activeContent.classList.remove('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                const on = btn.id === `btn-${target}`;
                btn.classList.remove(...(on ? BTN_OFF : BTN_ON));
                btn.classList.add(...(on ? BTN_ON : BTN_OFF));
                btn.setAttribute('aria-selected', on ? 'true' : 'false');
            });

            document.querySelectorAll('.tab-card').forEach(card => {
                const on = card.id === `card-${target}`;
                card.classList.remove(...(on ? CARD_OFF : CARD_ON));
                card.classList.add(...(on ? CARD_ON : CARD_OFF));
            });
        }

        function openRejectModal(profileId, studioName) {
            const modal = document.getElementById('modal-reject-mua');
            document.getElementById('form-reject-mua').action = `/admin/mua/${profileId}/reject`;
            document.getElementById('reject-mua-name').innerText = `MUA: ${studioName}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('rejection_reason').focus();
        }

        function closeRejectModal() {
            const modal = document.getElementById('modal-reject-mua');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        window.addEventListener('click', e => {
            if (e.target === document.getElementById('modal-reject-mua')) closeRejectModal();
        });
        window.addEventListener('keydown', e => {
            const modal = document.getElementById('modal-reject-mua');
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeRejectModal();
        });
    </script>
</body>
</html>
