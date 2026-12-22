<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TemuMUA - Direktori &amp; Reservasi Makeup Artist</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="flex min-h-screen flex-col bg-[#f3ede2] font-sans text-[#221a16] antialiased">

    {{-- Header / Navbar --}}
    @include('welcome.navbar')

    {{-- Main Content --}}
    <main class="flex-1">
        @include('welcome.hero')
        @include('welcome.catalog')
        @include('welcome.how-it-works') {{-- cara kerja --}}
        @include('welcome.why')          {{-- alasan pakai app --}}
        @include('welcome.pricing')
        @include('welcome.cta-mua')      {{-- ajakan daftar sebagai MUA --}}
    </main>

    {{-- Footer --}}
    @include('welcome.footer')

    @include('partials.cookie-consent')
</body>
</html>
