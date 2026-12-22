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
    @include('partials.analytics')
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
<body class="min-h-screen bg-[#f3ede2] font-sans text-[#221a16] antialiased">

    <header class="sticky top-0 z-30 border-b border-[#f3ede2]/10 bg-[#221a16] px-4 text-[#f3ede2] sm:px-6">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4">
            <div class="flex items-baseline gap-3">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">TemuMUA</a>
                <span class="border border-[#f3ede2]/25 px-2 py-0.5 text-[10px] font-medium uppercase tracking-[0.18em] text-[#f3ede2]/60">Admin</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('profile.edit') }}"
                    class="hidden text-[13px] text-[#f3ede2]/50 transition-colors hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 sm:inline">{{ $user->email }}</a>
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center justify-center gap-2 border border-[#f3ede2]/25 px-3 py-1.5 text-xs font-medium text-[#f3ede2]/85 transition-colors hover:border-[#f3ede2] hover:bg-[#f3ede2] hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                    Edit profil
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="text-[13px] font-medium text-[#f3ede2]/60 underline decoration-[#f3ede2]/25 underline-offset-4 transition-colors hover:text-[#f3ede2] hover:decoration-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="mb-10 flex flex-col justify-between gap-6 border-b border-[#221a16]/15 pb-8 lg:flex-row lg:items-end">
            <div>
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Panel administrator</span>
                <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em] lg:text-[3rem]">Dashboard administrator</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-[#221a16]/60">Kelola konfirmasi pembayaran, pantau mitra MUA, dan data pengguna terdaftar.</p>
            </div>
            <span class="hidden shrink-0 text-right text-[11px] uppercase tracking-[0.16em] text-[#221a16]/40 lg:block">TemuMUA &mdash; Operasional</span>
        </div>

        @if(session('success'))
            <div role="status" class="mb-6 border-l-2 border-[#3f5f44] bg-[#e3e9df] px-4 py-3 text-sm text-[#3f5f44]">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 border-l-2 border-[#8c3d26] bg-[#f2ddd1] px-4 py-3 text-sm text-[#8c3d26]">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Ringkasan angka -->
        <div class="mb-10 grid grid-cols-2 border-l border-t border-[#221a16]/15 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-7">
            @foreach($tabs as $key => [$cardLabel, $cardValue])
                <div class="border-b border-r border-[#221a16]/15 bg-white p-4 sm:p-5">
                    <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-[#221a16]/45">{{ $cardLabel }}</span>
                    <span class="mt-3 block font-display text-lg leading-tight tracking-[-0.02em] text-[#221a16] sm:text-xl">{{ $cardValue }}</span>
                </div>
            @endforeach
        </div>

        <!-- Tab navigasi -->
        <div class="mb-8 flex items-center gap-6 overflow-x-auto border-b border-[#221a16]/15" role="tablist">
            @foreach($tabs as $key => [, , $tabLabel])
                <button type="button" role="tab" onclick="switchTab('{{ $key }}')" id="btn-{{ $key }}" aria-selected="{{ $key === $firstTab ? 'true' : 'false' }}" aria-controls="content-{{ $key }}"
                    class="tab-btn -mb-px whitespace-nowrap border-b-2 px-0.5 pb-3 pt-1 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 {{ $key === $firstTab ? 'border-[#221a16] text-[#221a16]' : 'border-transparent text-[#221a16]/70 hover:text-[#221a16]' }}">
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
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#221a16]/60 p-4">
        <div class="w-full max-w-sm border border-[#221a16]/15 bg-white p-6 sm:p-7">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Verifikasi KTP</span>
            <h3 id="reject-title" class="mt-2 font-display text-2xl font-normal leading-tight tracking-[-0.02em]">Tolak verifikasi KTP</h3>
            <p id="reject-mua-name" class="mb-5 mt-1.5 text-sm text-[#221a16]/60"></p>

            <form id="form-reject-mua" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="rejection_reason" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                        placeholder="Contoh: Foto KTP buram, NIK tidak terbaca, atau nama tidak sesuai."
                        class="w-full resize-none border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-[#221a16]/15 pt-5">
                    <button type="button" onclick="closeRejectModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center justify-center bg-[#8c3d26] px-5 py-2.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                        Kirim penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const BTN_ON   = ['border-[#221a16]', 'text-[#221a16]'];
        const BTN_OFF  = ['border-transparent', 'text-[#221a16]/70', 'hover:text-[#221a16]'];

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

            if (typeof window.temuPageView === 'function') {
                const tabTitles = {
                    payments: 'Pembayaran',
                    bookings: 'Monitoring Booking',
                    verifications: 'Verifikasi MUA',
                    payouts: 'Pencairan Dana',
                    mua: 'Data MUA',
                    clients: 'Data Klien',
                    settings: 'Pengaturan'
                };
                window.temuPageView(`Dashboard Admin: ${tabTitles[target] || target}`, target);
            }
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
    @include('partials.cookie-consent')
</body>
</html>
