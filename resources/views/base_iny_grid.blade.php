@extends('layouts.dashboard')

@section('title', 'Base de Moldes - Modo Grid')
@section('view_name', 'Registro Base Inyección')

@section('styles')
    <style>
        /* Custom styles for grid container to emulate Excel look */
        #data-grid-container {
            height: calc(100vh - 250px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .tabulator {
            border: none;
            background-color: #fff;
        }

        .tabulator .tabulator-header .tabulator-col {
            background-color: #f8fafc;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
        }

        .tabulator .tabulator-header .tabulator-col .tabulator-col-content {
            padding: 8px;
        }

        .tabulator-row {
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b !important;
        }

        .tabulator-row .tabulator-cell {
            border-right: 1px solid #f1f5f9;
            padding: 8px;
        }

        .tabulator-row.tabulator-selectable:hover {
            background-color: #f0fdf4 !important; /* light green hover */
        }
    </style>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-800 tracking-tight">Catálogo Maestro</h3>
            <div class="space-x-3">
                <button id="show-add-form-btn" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition">
                    + Nuevo Registro
                </button>
            </div>
        </div>

        <!-- Entry Form Section -->
        <div id="form-section" class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8 transition-all duration-300 ease-in-out">
            <h2 id="form-title" class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </span>
                Nuevo Registro de Inyección
            </h2>

            <form id="base-iny-form" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <input type="hidden" id="entry-id" name="id">

                <!-- Row 1 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">COD DEL MOLDE</label>
                    <input type="text" name="cod_del_molde" id="cod_del_molde" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700"># DE MOLDES</label>
                    <input type="text" name="num_de_moldes" id="num_de_moldes" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">COD. ANT.</label>
                    <input type="text" name="cod_ant" id="cod_ant" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">SAP</label>
                    <input type="text" name="sap_cod" id="sap_cod" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>

                <!-- Row 2 -->
                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Diametro</label>
                    <input type="text" name="diametro" id="diametro" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">N° de cavidades</label>
                    <input type="text" name="num_cavidades" id="num_cavidades" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>

                <!-- Row 3 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclo Desarrollo</label>
                    <input type="text" name="ciclo_desarrollo" id="ciclo_desarrollo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclo Sugerido FABRICANTE seg.</label>
                    <input type="text" name="ciclo_sugerido_fabricante" id="ciclo_sugerido_fabricante" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclo Real seg.</label>
                    <input type="text" name="ciclo_real_seg" id="ciclo_real_seg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclos por hora</label>
                    <input type="text" name="ciclos_por_hora" id="ciclos_por_hora" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>

                <!-- Row 4 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Piezas por Hora</label>
                    <input type="text" name="piezas_por_hora" id="piezas_por_hora" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Piezas por día</label>
                    <input type="text" name="piezas_por_dia" id="piezas_por_dia" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Peso por Pieza kg.</label>
                    <input type="text" name="peso_por_pieza_kg" id="peso_por_pieza_kg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Peso Rama kg.</label>
                    <input type="text" name="peso_rama_kg" id="peso_rama_kg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>

                <!-- Row 5 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Peso Total Piezas kg.</label>
                    <input type="text" name="peso_total_piezas_kg" id="peso_total_piezas_kg" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Peso Total Inyeccion kg.</label>
                    <input type="text" name="peso_total_inyeccion_kg" id="peso_total_inyeccion_kg" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Estimado Inicio y Cuadre kg.</label>
                    <input type="text" name="estimado_inicio_cuadre_kg" id="estimado_inicio_cuadre_kg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Produccion estimada en kg/h</label>
                    <input type="text" name="produccion_estimada_kgh" id="produccion_estimada_kgh" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>

                <!-- Row 6 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">DATO SAP BASE 100</label>
                    <input type="text" name="dato_sap_base_100" id="dato_sap_base_100" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">ciclo actual año 2022</label>
                    <input type="text" name="ciclo_actual_año" id="ciclo_actual_año" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">% participación del sprue</label>
                    <input type="text" name="por_participacion_sprue" id="por_participacion_sprue" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclo Calculado seg.</label>
                    <input type="text" name="ciclo_calculado_seg" id="ciclo_calculado_seg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>

                <!-- Row 7 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Ciclo Estandar seg.</label>
                    <input type="text" name="ciclo_estandar_seg" id="ciclo_estandar_seg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Familia</label>
                    <input type="text" name="familia" id="familia" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Dias corrida minima</label>
                    <input type="text" name="dias_corrida_minima" id="dias_corrida_minima" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Cant. Piezas Corrida minima</label>
                    <input type="text" name="cant_piezas_corrida" id="cant_piezas_corrida" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>

                <!-- Row 8 -->
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Pzas / Caja</label>
                    <input type="text" name="pzas_caja" id="pzas_caja" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Codigo caja</label>
                    <input type="text" name="codigo_caja" id="codigo_caja" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Cajas por estiba</label>
                    <input type="text" name="cajas_por_estiba" id="cajas_por_estiba" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-gray-700">Pzas. / Estiba</label>
                    <input type="text" name="pzas_por_estiba" id="pzas_por_estiba" readonly class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-500 text-sm">
                </div>

                <div class="lg:col-span-4 flex justify-end space-x-3 mt-4 border-t pt-6">
                    <button type="button" id="cancel-btn" class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition">
                        Limpiar / Cancelar
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-bold shadow-md transform active:scale-95 transition">
                        Guardar Registro
                    </button>
                </div>
            </form>
        </div>

        <!-- Grid Section -->
        <div id="data-grid-container" class="relative">
            <div id="base-iny-table"></div>
        </div>
    </div>

    <!-- Notification system -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50"></div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Setup Axios CSRF Token
            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Notification helper
            function showToast(message, type = 'success') {
                const toastContainer = document.getElementById('toast-container');
                const toast = document.createElement('div');

                const bgColor = type === 'success' ? 'bg-green-600' : (type === 'error' ? 'bg-red-600' : 'bg-blue-600');

                toast.className = `flex items-center w-full max-w-xs p-4 space-x-3 text-white ${bgColor} rounded-xl shadow-2xl mt-3`;
                toast.innerHTML = `<div class="text-sm font-semibold uppercase tracking-wider">${message}</div>`;

                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('opacity-0');
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            }

            // Custom Action Formatters
            var deleteIcon = function(cell){ 
                return "<button class='text-red-500 hover:text-red-700 transition' title='Eliminar'><svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' viewBox='0 0 20 20' fill='currentColor'><path fill-rule='evenodd' d='M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z' clip-rule='evenodd' /></svg></button>";
            };

            var editIcon = function(cell){ 
                return "<button class='text-indigo-600 hover:text-indigo-800 transition' title='Cargar en Formulario'><svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' viewBox='0 0 20 20' fill='currentColor'><path d='M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z' /></svg></button>";
            };

            // Initialize Tabulator with Excel-like functionality
            var table = new Tabulator("#base-iny-table", {
                ajaxURL: "/api/base-iny",
                layout: "fitData", 
                height: "600px",
                history: true,
                index: "id",
                reactiveData: true,
                pagination: "local",
                paginationSize: 20,

                columns: [
                    { title: "ID", field: "id", width: 60, hozAlign: "center", frozen: true, headerSort: false },
                    { title: "Ver/Edit", formatter: editIcon, width: 80, hozAlign: "center", frozen: true, headerSort: false, cellClick: function(e, cell){
                        populateForm(cell.getRow().getData());
                    }},
                    { title: "Borrar", formatter: deleteIcon, width: 70, hozAlign: "center", frozen: true, headerSort: false, cellClick: function(e, cell){
                        if(confirm("¿Estás seguro de que deseas borrar este registro?")) {
                            let id = cell.getRow().getData().id;
                            axios.delete(`/api/base-iny/${id}`)
                                .then(response => {
                                    cell.getRow().delete();
                                    showToast("Registro eliminado");
                                })
                                .catch(error => {
                                    showToast("Error al eliminar", "error");
                                });
                        }
                    }},
                    { title: "COD DEL MOLDE", field: "cod_del_molde", editor: "input", width: 140, frozen: true, headerFilter: "input" },
                    { title: "Descripción", field: "descripcion", editor: "input", minWidth: 250, frozen: true, headerFilter: "input" },
                    { title: "# DE MOLDES", field: "num_de_moldes", editor: "input", width: 130 },
                    { title: "COD. ANT.", field: "cod_ant", editor: "input", width: 120 },
                    { title: "SAP", field: "sap_cod", editor: "input", width: 120 },
                    { title: "Diametro", field: "diametro", editor: "input", width: 110 },
                    { title: "N° de cavidades", field: "num_cavidades", editor: "input", width: 130 },
                    { title: "Ciclo Desarrollo", field: "ciclo_desarrollo", editor: "input", width: 140 },
                    { title: "Ciclo Sugerido FABRICANTE seg.", field: "ciclo_sugerido_fabricante", editor: "input", width: 220 },
                    { title: "Ciclo Real seg.", field: "ciclo_real_seg", editor: "input", width: 140 },
                    { title: "Ciclos por hora", field: "ciclos_por_hora", width: 140, hozAlign: "right", formatter: "money", formatterParams: { precision: 2, symbol: "" } },
                    { title: "Piezas por Hora", field: "piezas_por_hora", width: 140, hozAlign: "right", formatter: "money", formatterParams: { precision: 2, symbol: "" } },
                    { title: "Piezas por día", field: "piezas_por_dia", width: 140, hozAlign: "right", formatter: "money", formatterParams: { precision: 0, symbol: "" } },
                    { title: "Peso por Pieza kg.", field: "peso_por_pieza_kg", editor: "input", width: 150 },
                    { title: "Peso Rama kg.", field: "peso_rama_kg", editor: "input", width: 140 },
                    { title: "Peso Total Piezas kg.", field: "peso_total_piezas_kg", width: 170, hozAlign: "right" },
                    { title: "Peso Total Inyeccion kg.", field: "peso_total_inyeccion_kg", width: 180, hozAlign: "right" },
                    { title: "Estimado Inicio y Cuadre kg.", field: "estimado_inicio_cuadre_kg", editor: "input", width: 200 },
                    { title: "Produccion estimada en kg/h", field: "produccion_estimada_kgh", width: 200, hozAlign: "right" },
                    { title: "DATO SAP BASE 100", field: "dato_sap_base_100", width: 160, hozAlign: "right" },
                    { title: "ciclo actual año 2022", field: "ciclo_actual_año", editor: "input", width: 160 },
                    { title: "% participación del sprue", field: "por_participacion_sprue", width: 180, hozAlign: "right", formatter: "money", formatterParams: { precision: 2, symbol: "%", append: true } },
                    { title: "Ciclo Calculado seg.", field: "ciclo_calculado_seg", editor: "input", width: 160 },
                    { title: "Ciclo Estandar seg.", field: "ciclo_estandar_seg", editor: "input", width: 160 },
                    { title: "Familia", field: "familia", editor: "input", width: 150 },
                    { title: "Dias corrida minima", field: "dias_corrida_minima", editor: "input", width: 160 },
                    { title: "Cant. Piezas Corrida minima", field: "cant_piezas_corrida", width: 200, hozAlign: "right" },
                    { title: "Pzas / Caja", field: "pzas_caja", editor: "input", width: 120 },
                    { title: "Codigo caja", field: "codigo_caja", editor: "input", width: 130 },
                    { title: "Cajas por estiba", field: "cajas_por_estiba", editor: "input", width: 140 },
                    { title: "Pzas. / Estiba", field: "pzas_por_estiba", width: 140, hozAlign: "right" },
                ],
                placeholder: "No hay datos disponibles"
            });

            // Helper to parse localized numbers (comma or dot)
            function parseLocalNum(val) {
                if (typeof val === 'string') {
                    val = val.replace(',', '.');
                }
                return parseFloat(val) || 0;
            }

            function calculateFormFields() {
                const g = parseLocalNum(document.getElementById('num_cavidades').value);
                const x = parseLocalNum(document.getElementById('ciclo_estandar_seg').value);
                const n = parseLocalNum(document.getElementById('peso_por_pieza_kg').value);
                const o = parseLocalNum(document.getElementById('peso_rama_kg').value);
                const j = parseLocalNum(document.getElementById('ciclo_real_seg').value);
                const z = parseLocalNum(document.getElementById('dias_corrida_minima').value);
                const ad = parseLocalNum(document.getElementById('cajas_por_estiba').value);
                const ab = parseLocalNum(document.getElementById('pzas_caja').value);

                // K = 3600 / X
                const k = x > 0 ? (3600 / x) : 0;
                document.getElementById('ciclos_por_hora').value = k.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                // L = K * G
                const l = k * g;
                document.getElementById('piezas_por_hora').value = l.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                // M = L * 24
                const m = l * 24;
                document.getElementById('piezas_por_dia').value = m.toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 });

                // P = G * N
                const p = g * n;
                document.getElementById('peso_total_piezas_kg').value = p.toLocaleString('es-ES', { minimumFractionDigits: 4, maximumFractionDigits: 4 });

                // Q = O + P
                const q = o + p;
                document.getElementById('peso_total_inyeccion_kg').value = q.toLocaleString('es-ES', { minimumFractionDigits: 4, maximumFractionDigits: 4 });

                // S = L * N
                const s = l * n;
                document.getElementById('produccion_estimada_kgh').value = s.toLocaleString('es-ES', { minimumFractionDigits: 4, maximumFractionDigits: 4 });

                // T = (100 * (J / 3600)) / G
                const t = g > 0 ? ((100 * (j / 3600)) / g) : 0;
                document.getElementById('dato_sap_base_100').value = t.toLocaleString('es-ES', { minimumFractionDigits: 4, maximumFractionDigits: 4 });

                // V = O / Q
                const v = q > 0 ? (o / q) : 0;
                document.getElementById('por_participacion_sprue').value = (v * 100).toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "%";

                // AA = Z * M
                const aa = z * m;
                document.getElementById('cant_piezas_corrida').value = Math.round(aa).toLocaleString('es-ES');

                // AE = AD * AB
                const ae = ad * ab;
                document.getElementById('pzas_por_estiba').value = Math.round(ae).toLocaleString('es-ES');
            }

            // Auto-save on cell edit
            table.on("cellEdited", function(cell){
                let rowData = cell.getRow().getData();
                let id = rowData.id;
                let field = cell.getField();
                let newValue = cell.getValue();

                if(!id) return;

                if (typeof newValue === 'string' && newValue.includes(',')) {
                    newValue = newValue.replace(',', '.');
                }

                axios.put(`/api/base-iny/${id}`, { [field]: newValue })
                .then(response => {
                    cell.getRow().update(response.data);
                    showToast("Guardado automáticamente");
                })
                .catch(error => showToast("Error al guardar celda", "error"));
            });

            const entryForm = document.getElementById('base-iny-form');
            const entryIdInput = document.getElementById('entry-id');
            const formTitle = document.getElementById('form-title');

            function populateForm(data) {
                entryIdInput.value = data.id;
                formTitle.innerHTML = `
                    <span class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </span>
                    Editando Registro ID: ${data.id}
                `;

                Object.keys(data).forEach(key => {
                    const input = document.getElementById(key);
                    if (input) {
                        let val = data[key];
                        input.value = (val !== null && !isNaN(val) && typeof val !== 'string') ? val.toString().replace('.', ',') : (val || '');
                    }
                });

                window.scrollTo({ top: 0, behavior: 'smooth' });
                calculateFormFields();
            }

            function resetForm() {
                entryForm.reset();
                entryIdInput.value = '';
                formTitle.innerHTML = `
                    <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </span>
                    Nuevo Registro de Inyección
                `;
                calculateFormFields();
            }

            const calcInputs = ['num_cavidades', 'ciclo_estandar_seg', 'peso_por_pieza_kg', 'peso_rama_kg', 'ciclo_real_seg', 'dias_corrida_minima', 'cajas_por_estiba', 'pzas_caja'];
            calcInputs.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.addEventListener('input', calculateFormFields);
            });

            entryForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(entryForm);
                const data = {};

                formData.forEach((value, key) => {
                    if (key !== 'id' && key !== 'cod_del_molde' && key !== 'descripcion' && key !== 'familia' && key !== 'codigo_caja' && key !== 'cod_ant' && key !== 'diametro' && key !== 'num_de_moldes' && key !== 'sap_cod') {
                        data[key] = value.replace(',', '.');
                    } else {
                        data[key] = value;
                    }
                });

                const id = entryIdInput.value;
                const request = id ? axios.put(`/api/base-iny/${id}`, data) : axios.post('/api/base-iny', data);

                request.then(response => {
                    showToast(id ? "Registro actualizado" : "Registro creado");
                    table.setData("/api/base-iny"); 
                    resetForm();
                }).catch(error => showToast("Error al guardar", "error"));
            });

            document.getElementById('cancel-btn').addEventListener('click', resetForm);
            document.getElementById('show-add-form-btn').addEventListener('click', () => {
                resetForm();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                document.getElementById('cod_del_molde').focus();
            });
        });
    </script>
@endsection
