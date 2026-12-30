<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-dvh place-items-center bg-app p-4 text-ink antialiased sm:p-8">
    <main class="grid w-full max-w-5xl overflow-hidden rounded-xl border border-line bg-surface shadow-xl shadow-ink/5 md:grid-cols-2">
        <div class="hidden flex-col justify-between bg-blue-50 px-10 py-12 md:flex">
            <x-brand />
            <img src="{{ asset('administrasi.svg') }}" alt="" width="460" height="340" class="my-5 w-full">
            <div>
                <p class="text-2xl font-semibold tracking-tight">Sistem Administrasi Operasional</p>
                <p class="mt-2 max-w-sm text-sm leading-6 text-slate-600">Kelola pengajuan, anggaran, kontrak, dan pembayaran dalam satu ruang kerja.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="my-auto space-y-5 p-6 sm:p-10 lg:p-16">
            <div class="mb-8 md:hidden"><x-brand /></div>
            <div class="mb-8">
                <h1 class="text-3xl font-semibold tracking-tight">Masuk</h1>
                <p class="mt-2 text-sm text-muted">Gunakan akun Anda untuk melanjutkan.</p>
            </div>
            @csrf

            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium">Nama Pengguna</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username"
                       @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                       class="input">
                @error('username')
                    <p id="username-error" role="alert" class="mt-1.5 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">Kata Sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="input pr-28">
                    <button type="button" hidden data-password-toggle aria-controls="password"
                            class="absolute inset-y-0 right-0 px-3 text-sm font-medium text-primary hover:underline">Tampilkan</button>
                </div>
                @error('password')
                    <p id="password-error" role="alert" class="mt-1.5 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line text-primary focus:ring-primary/20">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary h-11 w-full">Masuk <span aria-hidden="true">→</span></button>
            <p class="text-center text-xs text-muted">Akses terbatas untuk pengguna terdaftar.</p>
        </form>
    </main>
</body>
</html>
