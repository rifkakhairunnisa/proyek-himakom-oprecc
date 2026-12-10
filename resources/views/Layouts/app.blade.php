<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HIMAKOM Oprec')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="font-bold text-lg text-slate-900">
                HIMAKOM Oprec
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ url('/') }}" class="hover:text-blue-600">Daftar Divisi</a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} HIMAKOM — Sistem Open Recruitment
        </div>
    </footer>

</body>
</html>