<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6">
    <div class="js-auth-card w-full max-w-md rounded-2xl border border-ink/10 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>

        <div class="mt-8 mb-6">
            <h1 class="font-display text-3xl font-normal tracking-tight">Lupa password?</h1>
            <p class="mt-2.5 text-sm leading-relaxed text-ink/60">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="mb-4 rounded-lg border border-leaf/25 bg-sage p-3 text-sm text-leaf">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-berry/25 bg-berry/[0.06] p-3 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-ink/75">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                    class="w-full rounded-lg border border-ink/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink/40 focus:outline-none focus:ring-4 focus:ring-ink/[0.05]">
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-ink px-4 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                Kirim tautan reset password
            </button>
        </form>

        <p class="mt-6 border-t border-ink/10 pt-6 text-center text-sm text-ink/55">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="ml-1 font-medium text-ink underline decoration-ink/30 underline-offset-4 transition-colors hover:text-berry hover:decoration-berry">Kembali masuk</a>
        </p>
    </div>
</body>
</html>
