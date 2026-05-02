<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD | SMK Darut Taqwa - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20,400,0,0" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-[#1d63ed] rounded-xl mb-4 shadow-lg">
                <span class="material-symbols-outlined text-white !text-3xl">grid_view</span>
            </div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">My SMK DATA</h1>
            <p class="text-gray-400 text-xs mt-1">SMK Darut Taqwa Purwosari — Integrated Ecosystem</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-lg font-semibold text-slate-800 mb-1">Masuk ke Akun</h2>
            <p class="text-gray-400 text-xs mb-6">Gunakan email dan password yang terdaftar.</p>

            @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 !text-lg">mail</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed] transition-all"
                            placeholder="nama@smkdaruttaqwa.sch.id">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 !text-lg">lock</span>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed] transition-all"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-gray-300 text-[#1d63ed] focus:ring-[#1d63ed]">
                        <span class="text-xs text-gray-500">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 bg-[#1d63ed] text-white rounded-lg font-bold text-sm hover:bg-blue-700 transition-colors shadow-sm">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6">
            <div class="flex items-center justify-center gap-1.5 text-gray-400">
                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-[10px] font-medium uppercase tracking-wider">System Online</span>
            </div>
            <p class="text-[10px] text-gray-300 mt-2">© 2026 ICT Center SMK Darut Taqwa Purwosari</p>
        </div>
    </div>

</body>
</html>
