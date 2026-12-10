<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem — PT Pelita Abadi Trans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
<div class="max-w-md w-full bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
    <div class="text-center mb-6">
        <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">Sistem Informasi Logistik</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">PT Pelita Abadi Trans</h1>
        <p class="text-sm text-slate-500 mt-1">Masuk menggunakan akun Pemilik atau Staf Operasional</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">{{ session('success') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500"
                   placeholder="pemilik@pelitaabadi.co.id">
            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500"
                   placeholder="••••••••">
            @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
            Masuk ke Sistem
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200 text-xs text-slate-500 space-y-1">
        <div class="font-semibold text-slate-700">Akun Demo (Seeder):</div>
        <div>• Staf: <code>staf@pelitaabadi.co.id</code> / <code>password123</code></div>
        <div>• Pemilik: <code>pemilik@pelitaabadi.co.id</code> / <code>password123</code></div>
        <div class="pt-2">
            <a href="{{ route('tracking') }}" class="text-sky-600 hover:underline font-medium">← Ke Halaman Cek Resi Pelanggan</a>
        </div>
    </div>
</div>
</body>
</html>
