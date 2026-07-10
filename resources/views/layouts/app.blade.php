<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMASA')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(15,23,42,0.04), 0 12px 28px -10px rgba(15,23,42,0.14)',
                        soft: '0 1px 2px rgba(15,23,42,0.05), 0 4px 10px -4px rgba(15,23,42,0.08)',
                    },
                }
            }
        }
    </script>
    <style>
        html { font-feature-settings: "ss01" 1; }
        ::selection { background-color: #bfdbfe; color: #1e3a8a; }
    </style>
</head>
<body class="min-h-screen font-sans antialiased text-slate-800"
      style="background-color:#2C4D83;
             background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.07) 1px, transparent 1px);
             background-size: 48px 48px;
             background-attachment: fixed;">

    <nav class="bg-white/95 backdrop-blur-sm border-b border-slate-200/70 shadow-[0_1px_0_rgba(15,23,42,0.03)] sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-16">
            <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
               class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-lg bg-blue-700 text-white flex items-center justify-center shrink-0 shadow-soft group-hover:bg-blue-800 transition-colors">
                    <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/>
                        <path d="M15 3v5h5"/>
                        <path d="M9 13h6M9 16.5h6M9 9.5h2.5"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-extrabold text-[15px] tracking-tight text-slate-900">SIMASA</span>
                    <span class="hidden sm:block text-[11px] font-medium text-slate-400 tracking-wide -mt-0.5">Surat Mahasiswa</span>
                </span>
            </a>
            @auth
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden sm:flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-slate-800 text-white text-xs font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="text-sm leading-tight">
                        <span class="block font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ auth()->user()->role === 'admin' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ auth()->user()->role === 'admin' ? 'Admin' : 'Mahasiswa' }}
                        </span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-600 hover:text-white hover:bg-red-600 font-semibold px-3 py-1.5 rounded-lg border border-red-200 hover:border-red-600 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-card p-6 sm:p-8">
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-green-50 border border-green-200 border-l-4 border-l-green-500 text-green-800 px-4 py-3.5 text-sm font-medium">
                    <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5 shrink-0 mt-0.5 text-green-500" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 border-l-4 border-l-red-500 text-red-800 px-4 py-3.5 text-sm">
                    <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5 shrink-0 mt-0.5 text-red-500" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                    </svg>
                    <ul class="font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
