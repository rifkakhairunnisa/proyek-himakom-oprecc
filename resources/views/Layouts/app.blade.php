<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HIMAKOM Oprec')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-slate-800 min-h-screen flex flex-col overflow-x-hidden">
    <header class="oprec-header w-full">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <a href="{{ url('/') }}" class="font-bold text-lg sm:text-xl text-white tracking-tight shrink-0">
                HIMAKOM Oprec
            </a>

            <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm font-medium">
                <a href="{{ url('/') }}" class="oprec-btn-soft px-3 py-1.5 rounded-lg whitespace-nowrap">
                    Daftar Divisi
                </a>
                <a href="{{ url('/pendaftaran') }}" class="oprec-btn-soft px-3 py-1.5 rounded-lg whitespace-nowrap">
                    Mahasiswa
                </a>
                <a href="{{ url('/panitia') }}" class="oprec-btn-soft px-3 py-1.5 rounded-lg whitespace-nowrap">
                    Panitia
                </a>
                <a href="{{ url('/admin') }}" class="oprec-btn-soft px-3 py-1.5 rounded-lg whitespace-nowrap">
                    Admin
                </a>

                @if (session('login_role'))
                    <form action="{{ url('/logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold whitespace-nowrap cursor-pointer">
                            Logout ({{ strtoupper(session('login_role')) }})
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="oprec-btn px-3.5 py-1.5 rounded-lg font-semibold whitespace-nowrap">
                        Login
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @yield('content')
    </main>

    <footer class="bg-white/90 border-t border-slate-200 py-4 px-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} HIMAKOM — Sistem Open Recruitment
    </footer>
</body>
</html>