@extends('layouts.dashboard')

@section('title', 'Registro de Producción')
@section('view_name', 'Registro de Producción')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Main Form -->
    <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100">
        <h2 class="text-xl font-semibold mb-6 flex items-center text-slate-700">
            <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </span>
            Nuevo Registro Diario
        </h2>

        <form id="produccion-form" class="space-y-6">
            <!-- Top Row: Meta info -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Fecha</label>
                    <input type="date" name="fecha" id="fecha" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Hora</label>
                    <input type="time" name="hora" id="hora" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Turno</label>
                    <select name="turno" id="turno-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Supervisor</label>
                    <select name="supervisor_id" id="supervisor-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Inyectora</label>
                    <select name="inyectora" id="inyectora-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Estatus de Inyectora</label>
                    <select name="estatus_inyectora" id="estatus-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Modelo (Línea)</label>
                    <select name="modelo" id="modelo-select" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Cod. Molde (SAP)</label>
                    <div class="relative">
                        <input type="text" name="cod_molde" id="cod_molde" required placeholder="Buscar molde..." class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                        <button type="button" id="search-molde-btn" class="absolute right-2 top-2 p-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                    <input type="hidden" name="base_iny_id" id="base_iny_id">
                </div>
            </div>

            <!-- Product Info Bar (Read-only auto-filled) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 p-6 bg-slate-50 rounded-2xl border border-slate-200 border-dashed">
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-slate-400 uppercase">Producto</label>
                    <p id="info-producto" class="text-slate-700 font-medium">--</p>
                    <input type="hidden" name="producto" id="hidden-producto">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-slate-400 uppercase">Familia</label>
                    <p id="info-familia" class="text-slate-700 font-medium">--</p>
                    <input type="hidden" name="familia" id="hidden-familia">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-slate-400 uppercase">Cavidades Estándar</label>
                    <p id="info-cav-est" class="text-slate-700 font-medium">--</p>
                    <input type="hidden" name="cavidades_estandar" id="hidden-cav-est">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-slate-400 uppercase">Peso Estándar (kg)</label>
                    <p id="info-peso-est" class="text-slate-700 font-medium">--</p>
                    <input type="hidden" name="peso_estandar_kg" id="hidden-peso-est">
                </div>
            </div>

            <!-- Operational Data -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Cav. Operativas</label>
                    <input type="number" name="cav_operativas" id="cav_operativas" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Peso Real Pieza (kg)</label>
                    <input type="text" name="peso_real_pieza_kg" id="peso_real_pieza_kg" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm" placeholder="0,0000">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Ciclo Real (seg)</label>
                    <input type="text" name="ciclo_real_seg" id="ciclo_real_seg" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm" placeholder="0,00">
                    <input type="hidden" name="ciclo_estandar_seg" id="hidden-ciclo-est">
                </div>
            </div>

            <!-- Real-time Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div id="card-var-peso" class="flex items-center justify-between p-4 bg-blue-50 border border-blue-100 rounded-2xl">
                    <div class="flex items-center">
                        <div class="bg-blue-200 p-2 rounded-lg text-blue-700 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                            </svg>
                        </div>
                        <span class="text-blue-800 font-semibold">% Variación Peso</span>
                    </div>
                    <span id="stat-var-peso" class="text-2xl font-bold text-blue-900">0.00%</span>
                </div>
                <div id="card-efic-ciclo" class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-100 rounded-2xl">
                    <div class="flex items-center">
                        <div class="bg-emerald-200 p-2 rounded-lg text-emerald-700 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span class="text-emerald-800 font-semibold">% Eficiencia Ciclo</span>
                    </div>
                    <span id="stat-efic-ciclo" class="text-2xl font-bold text-emerald-900">0.00%</span>
                </div>
            </div>

            <!-- Material & Causal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Material</label>
                    <select name="material" id="material-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-slate-600 uppercase tracking-widest">Categoría de Causal (Observación)</label>
                    <select name="observacion" id="causal-select" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition shadow-sm"></select>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100">
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-2xl hover:from-indigo-700 hover:to-violet-700 transition font-bold shadow-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    GUARDAR REGISTRO
                </button>
            </div>
        </form>
    </div>

    <!-- History Section 
    <div class="space-y-4">
        <h3 class="text-lg font-bold text-slate-700 flex items-center">
            Historial de Registros Recientes
        </h3>
        <div class="bg-white rounded-3xl p-1 overflow-hidden shadow-sm border border-slate-100">
            <div id="produccion-table"></div>
        </div>
    </div>
    -->
</div>

<!-- Notification system -->
<div id="toast-container" class="fixed bottom-6 right-6 z-50"></div>
@endsection

@section('scripts')
<script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // State
    let formData = {
        supervisores: [],
        materiales: [],
        inyectoras: [],
        estatus: [],
        turnos: [],
        causales: [],
        modelos: []
    };
    let currentStandard = { peso: 0, ciclo: 0, cavidades: 0 };

    // DOM Elements
    const form = document.getElementById('produccion-form');
    const moldeInput = document.getElementById('cod_molde');
    const searchBtn = document.getElementById('search-molde-btn');

    // Init
    document.addEventListener('DOMContentLoaded', () => {
        setDefaults();
        loadFormData();
        initTable();
    });

    function setDefaults() {
        const now = new Date();
        document.getElementById('fecha').value = now.toISOString().split('T')[0];
        document.getElementById('hora').value = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    }

    async function loadFormData() {
        try {
            const res = await axios.get('/api/produccion-form-data');
            formData = res.data;
            populateSelect('supervisor-select', formData.supervisores, 'id', 'name');
            populateSelect('material-select', formData.materiales);
            populateSelect('inyectora-select', formData.inyectoras);
            populateSelect('estatus-select', formData.estatus);
            populateSelect('turno-select', formData.turnos);
            populateSelect('causal-select', formData.causales);
            populateSelect('modelo-select', formData.modelos);
        } catch (err) {
            showToast('Error cargando listas', 'error');
        }
    }

    function populateSelect(id, list, valKey = null, textKey = null) {
        const select = document.getElementById(id);
        if(!select) return;
        select.innerHTML = '<option value="">Seleccionar...</option>';
        list.forEach(item => {
            const opt = document.createElement('option');
            if (valKey) {
                opt.value = item[valKey];
                opt.innerText = textKey ? item[textKey] : item[valKey];
            } else {
                opt.value = item;
                opt.innerText = item;
            }
            select.appendChild(opt);
        });
    }

    searchBtn.addEventListener('click', searchMolde);
    moldeInput.addEventListener('keypress', (e) => { if(e.key === 'Enter') { e.preventDefault(); searchMolde(); } });

    async function searchMolde() {
        const cod = moldeInput.value.trim();
        if(!cod) return;
        try {
            const res = await axios.get(`/api/find-base-iny/${cod}`);
            const data = res.data;
            
            document.getElementById('base_iny_id').value = data.id;
            document.getElementById('info-producto').innerText = data.descripcion || 'N/A';
            document.getElementById('info-familia').innerText = data.familia || 'N/A';
            document.getElementById('info-cav-est').innerText = data.num_cavidades || '0';
            document.getElementById('info-peso-est').innerText = (data.peso_por_pieza_kg || 0).toFixed(4);
            
            document.getElementById('hidden-producto').value = data.descripcion;
            document.getElementById('hidden-familia').value = data.familia;
            document.getElementById('hidden-cav-est').value = data.num_cavidades;
            document.getElementById('hidden-peso-est').value = data.peso_por_pieza_kg;
            document.getElementById('hidden-ciclo-est').value = data.ciclo_estandar_seg;

            currentStandard = {
                peso: data.peso_por_pieza_kg || 0,
                ciclo: data.ciclo_estandar_seg || 0,
                cavidades: data.num_cavidades || 0
            };
            
            calculateStats();
            showToast('Molde vinculado');
        } catch (err) {
            showToast('Molde no encontrado', 'error');
            clearProductInfo();
        }
    }

    function clearProductInfo() {
        ['info-producto', 'info-familia', 'info-cav-est', 'info-peso-est'].forEach(id => {
            const el = document.getElementById(id);
            if(el) el.innerText = '--';
        });
        currentStandard = { peso: 0, ciclo: 0, cavidades: 0 };
        document.getElementById('base_iny_id').value = '';
    }

    // Live calculations
    const liveInputs = ['peso_real_pieza_kg', 'ciclo_real_seg', 'cav_operativas'];
    liveInputs.forEach(id => {
        document.getElementById(id).addEventListener('input', calculateStats);
    });

    function calculateStats() {
        const pesoReal = parseLocalNum(document.getElementById('peso_real_pieza_kg').value);
        const cicloReal = parseLocalNum(document.getElementById('ciclo_real_seg').value);

        // Variation Peso (Formula Excel K25: 1 - (Std / Real))
        if (currentStandard.peso > 0 && pesoReal > 0) {
            const varPeso = (1 - (currentStandard.peso / pesoReal)) * 100;
            document.getElementById('stat-var-peso').innerText = varPeso.toFixed(2) + '%';
            updateStatColor('card-var-peso', Math.abs(varPeso) < 5 ? 'blue' : 'orange');
        } else {
            document.getElementById('stat-var-peso').innerText = '0.00%';
        }

        // Efficiency Ciclo (Formula Excel K27: Std / Real)
        if (currentStandard.ciclo > 0 && cicloReal > 0) {
            const efic = (currentStandard.ciclo / cicloReal) * 100;
            document.getElementById('stat-efic-ciclo').innerText = efic.toFixed(2) + '%';
            updateStatColor('card-efic-ciclo', efic > 90 ? 'emerald' : 'rose');
        } else {
            document.getElementById('stat-efic-ciclo').innerText = '0.00%';
        }
    }

    function parseLocalNum(val) {
        if(!val) return 0;
        return parseFloat(val.toString().replace(',', '.')) || 0;
    }

    function updateStatColor(id, color) {
        const el = document.getElementById(id);
        if(!el) return;
        if (color === 'emerald') el.className = "flex items-center justify-between p-4 bg-emerald-50 border border-emerald-100 rounded-2xl";
        if (color === 'rose') el.className = "flex items-center justify-between p-4 bg-rose-50 border border-rose-100 rounded-2xl";
        if (color === 'blue') el.className = "flex items-center justify-between p-4 bg-blue-50 border border-blue-100 rounded-2xl";
        if (color === 'orange') el.className = "flex items-center justify-between p-4 bg-orange-50 border border-orange-100 rounded-2xl";
    }

    // Form Submit
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const raw = new FormData(form);
        const data = {};
        
        // List of fields that MUST be numeric
        const numericFields = [
            'peso_real_pieza_kg', 'ciclo_real_seg', 'cav_operativas', 
            'peso_estandar_kg', 'ciclo_estandar_seg', 'cavidades_estandar'
        ];

        raw.forEach((val, key) => {
            if (numericFields.includes(key)) {
                data[key] = parseLocalNum(val);
            } else {
                data[key] = val;
            }
        });

        try {
            await axios.post('/api/produccion-registros', data);
            showToast('Registro guardado');
            form.reset();
            setDefaults();
            clearProductInfo();
            table.setData('/api/produccion-registros');
        } catch (err) {
            console.error(err);
            const msg = err.response?.data?.message || 'Error al guardar';
            showToast(msg, 'error');
        }
    });

    // Table Init
    let table;
    function initTable() {
        table = new Tabulator("#produccion-table", {
            ajaxURL: "/api/produccion-registros",
            layout: "fitColumns",
            pagination: "local",
            paginationSize: 10,
            columns: [
                {title: "Fecha", field: "fecha", width: 120},
                {title: "Turno", field: "turno", width: 80},
                {title: "Estatus", field: "estatus_inyectora", width: 100},
                {title: "Modelo", field: "modelo", width: 100},
                {title: "Molde", field: "cod_molde", width: 120},
                {title: "Supervisor", field: "supervisor.name", width: 150},
                {title: "% Var Peso", field: "porc_variacion_peso", hozAlign: "right", formatter: (cell) => cell.getValue()?.toFixed(2) + '%'},
                {title: "% Efic Ciclo", field: "porc_eficiencia_ciclo", hozAlign: "right", formatter: (cell) => cell.getValue()?.toFixed(2) + '%'},
            ],
            placeholder: "Cargando historial..."
        });
    }

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const colorClass = type === 'success' ? 'bg-slate-800' : 'bg-red-600';
        toast.className = `${colorClass} text-white px-6 py-4 rounded-2xl shadow-2xl mb-4 transition-all duration-500 transform translate-y-0 opacity-100 flex items-center`;
        toast.innerHTML = `<span class="font-semibold">${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
</script>
@endsection
