<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - InyRegistro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables/dist/js/tabulator.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tabulator-tables/dist/css/tabulator_modern.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f1f5f9; }
        .glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        .tabulator { border-radius: 12px; overflow: hidden; border: none !important; }
        .tabulator-header { background-color: #1e293b !important; color: black !important; }
        .nav-link { transition: all 0.3s; }
        .nav-link.active { background-color: #4f46e5; color: white; }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 hidden md:flex flex-col">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-white tracking-widest">INYREGISTRO</h1>
            <p class="text-xs text-slate-500 uppercase font-bold mt-1">Producción Inyección</p>
        </div>
        
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <a href="{{ route('produccion.reporte') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('produccion.reporte') ? 'active' : '' }}">
                <span class="mr-3">📝</span> Formulario
            </a>
            <hr class="border-slate-800 mx-4 my-4">
            <p class="text-[10px] font-bold text-slate-500 uppercase px-4 mb-2">Visualización (Excel)</p>
            <a href="{{ route('dashboard.datos') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('dashboard.datos') ? 'active' : '' }}">
                <span class="mr-3">📊</span> Hoja DATOS
            </a>
            <a href="{{ route('dashboard.registros') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('dashboard.registros') ? 'active' : '' }}">
                <span class="mr-3">📑</span> Hoja REGISTROS
            </a>
            <a href="{{ route('dashboard.estatus_turno') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('dashboard.estatus_turno') ? 'active' : '' }}">
                <span class="mr-3">⚡</span> ESTATUS TURNO
            </a>
            <hr class="border-slate-800 mx-4 my-4">
            <a href="{{ route('base_iny.grid') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('base_iny.grid') ? 'active' : '' }}">
                <span class="mr-3">🔧</span> Base de Moldes
            </a>
            <a href="{{ route('listas.config') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition nav-link {{ request()->routeIs('listas.config') ? 'active' : '' }}">
                <span class="mr-3">⚙️</span> Config. Listas
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="/" class="text-sm text-slate-400 hover:text-white transition">← Volver al Inicio</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-10">
            <h2 class="text-xl font-bold text-slate-800">@yield('view_name')</h2>
            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-500">{{ date('d/m/Y') }}</span>
                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">A</div>
            </div>
        </header>

        <div class="p-4 md:p-8 overflow-auto">
            @yield('content')
        </div>
    </main>

    @yield('scripts')
</body>
</html>
