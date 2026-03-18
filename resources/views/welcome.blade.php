<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Instrument Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] min-h-screen flex items-center justify-center p-6">
        <div class="max-w-4xl w-full flex flex-col md:flex-row bg-white dark:bg-[#161615] shadow-2xl rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-800">
            <!-- Left Side: Navigation -->
            <div class="flex-1 p-8 lg:p-16">
                <div class="mb-8">
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-2">InyRegistro</h1>
                    <p class="text-slate-500 dark:text-slate-400">Control de Producción Inyección</p>
                </div>

                <div class="space-y-4">
                    <h2 class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-4">Módulos Disponibles</h2>
                    
                    <a href="{{ route('produccion.reporte') }}" class="group flex items-center p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800 transition hover:shadow-md">
                        <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg group-hover:scale-110 transition">📝</div>
                        <div>
                            <span class="block font-bold text-slate-800 dark:text-slate-100">Reporte de Producción</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Captura de datos operativos diarios</span>
                        </div>
                    </a>

                    <a href="{{ route('dashboard.estatus_turno') }}" class="group flex items-center p-4 bg-slate-50 dark:bg-slate-800/20 rounded-2xl border border-slate-100 dark:border-slate-800 transition hover:shadow-md">
                        <div class="w-12 h-12 bg-slate-800 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg group-hover:scale-110 transition">📊</div>
                        <div>
                            <span class="block font-bold text-slate-800 dark:text-slate-100">Dashboards Operativos</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Estatus Turno, Datos y Registros</span>
                        </div>
                    </a>

                    <a href="{{ route('base_iny.grid') }}" class="group flex items-center p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl border border-emerald-100 dark:border-emerald-800 transition hover:shadow-md">
                        <div class="w-12 h-12 bg-emerald-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg group-hover:scale-110 transition">🦴</div>
                        <div>
                            <span class="block font-bold text-slate-800 dark:text-slate-100">Base de Moldes</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Gestión técnica de moldes (SAP/Iny)</span>
                        </div>
                    </a>

                    <a href="{{ route('listas.config') }}" class="group flex items-center p-4 bg-amber-50 dark:bg-amber-900/20 rounded-2xl border border-amber-100 dark:border-amber-800 transition hover:shadow-md">
                        <div class="w-12 h-12 bg-amber-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg group-hover:scale-110 transition">⚙️</div>
                        <div>
                            <span class="block font-bold text-slate-800 dark:text-slate-100">Configuración</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Mantenimiento de listas y parámetros</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right Side: Graphic/Info -->
            <div class="hidden lg:flex w-1/3 bg-slate-900 p-12 flex-col justify-end text-white relative overflow-hidden">
                <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-indigo-600/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-64 h-64 bg-emerald-600/20 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    <div class="mb-4 inline-block px-3 py-1 bg-white/10 rounded-full text-[10px] font-black uppercase tracking-widest backdrop-blur-md">V 2.0</div>
                    <h3 class="text-2xl font-bold mb-2">Sistema Centralizado</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Control total sobre la producción de inyección, replicando fielmente la lógica de Excel en un entorno web rápido y colaborativo.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
