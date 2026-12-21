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
    <div class="js-auth-card w-full max-w-md border border-ink/15 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="inline-block font-display text-2xl font-medium leading-none tracking-[-0.03em]">TemuMUA</a>

        <div class="mt-9 border-t-2 border-ink pt-5">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Pemulihan akun</span>
            <h1 class="mt-2.5 font-display text-[2.1rem] font-normal leading-[1.04] tracking-[-0.025em]">Lupa password?</h1>
            <p class="mt-3 text-sm leading-6 text-ink/60">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="mt-5 border-l-2 border-leaf bg-sage p-3.5 text-sm text-leaf">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mt-5 border-l-2 border-berry bg-blush p-3.5 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                    class="w-full border border-ink/20 bg-white px-3.5 py-3 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
            </div>

            <button type="submit"
                class="w-full bg-ink px-4 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                Kirim tautan reset password
            </button>
        </form>

        <p class="mt-7 border-t border-ink/15 pt-5 text-center text-sm text-ink/55">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="ml-1 font-medium text-ink underline decoration-berry/50 underline-offset-4 transition-colors hover:text-berry hover:decoration-berry">Kembali masuk</a>
        </p>
    </div>
</body>
</html>
