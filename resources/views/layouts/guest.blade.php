<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMASA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10"
      style="background-color:#2C4D83;
             background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.07) 1px, transparent 1px);
             background-size: 48px 48px;">

    <div class="w-full max-w-md">

        {{-- Brand --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="w-11 h-11 rounded-lg bg-white flex items-center justify-center text-blue-800 text-lg font-bold shrink-0">
                S
            </div>
            <div class="text-left">
                <p class="font-bold text-white leading-tight">SIMASA</p>
                <p class="text-xs text-blue-100/80 leading-tight">Sistem Pengajuan &amp; Monitoring Surat Keterangan Mahasiswa</p>
            </div>
        </div>

        {{-- Card --}}
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">

            {{-- Card header --}}
            <div class="border-b border-slate-100 bg-slate-50 px-6 py-4">
                @yield('header')
            </div>

            {{-- Card body --}}
            <div class="px-6 py-6">
                @if (session('success'))
                    <div class="mb-5 flex items-start gap-2 rounded-md bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                        <span class="mt-0.5">&#10003;</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <p class="text-center text-xs text-blue-100/60 mt-6">
            &copy; {{ date('Y') }} SIMASA &mdash; Seluruh hak cipta dilindungi.
        </p>
    </div>

</body>
</html>
