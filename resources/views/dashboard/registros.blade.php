@extends('layouts.dashboard')

@section('title', 'Hoja REGISTROS')
@section('view_name', 'Matriz de REGISTROS (Seguimiento Diario)')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-bold text-slate-500 uppercase">Rango:</label>
            <input type="date" id="fecha-inicio" class="px-3 py-2 border rounded-lg text-sm">
            <span class="text-slate-400">a</span>
            <input type="date" id="fecha-fin" class="px-3 py-2 border rounded-lg text-sm">
        </div>
        <button id="filter-btn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 transition">Filtrar</button>
        <button id="export-btn" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-bold hover:bg-emerald-700 transition ml-auto">Excel (CSV)</button>
    </div>

    <div class="bg-white p-2 rounded-2xl shadow-lg border border-slate-100">
        <div id="registros-table" ></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = new Tabulator("#registros-table", {
            ajaxURL: "/api/dashboard/registros",
            layout: "fitDataFill",
            maxHeight: "75vh",
            columns: [
                {title: "Fecha", field: "fecha", frozen: true, width: 110},
                {title: "H", field: "hora", width: 70},
                {title: "T", field: "turno", width: 50},
                {title: "Sup.", field: "supervisor.alias", width: 100},
                {title: "INY", field: "inyectora", width: 70},
                {title: "Modelo", field: "modelo", width: 100},
                {title: "Cod. Molde", field: "cod_molde", width: 120},
                {title: "Producto", field: "producto", width: 250},
                {title: "Familia", field: "familia", width: 150},
                {title: "Cav. Op", field: "cav_operativas", width: 80},
                {title: "Peso Std", field: "peso_estandar_kg", width: 100, formatter: cell => {
                    const val = parseFloat(cell.getValue());
                    return isNaN(val) ? '--' : val.toFixed(4);
                }},
                {title: "Peso Real", field: "peso_real_pieza_kg", width: 100, formatter: cell => {
                    const val = parseFloat(cell.getValue());
                    return isNaN(val) ? '--' : val.toFixed(4);
                }},
                {
                    title: "% Var", 
                    field: "porc_variacion_peso", 
                    width: 90, 
                    formatter: cell => {
                        const val = parseFloat(cell.getValue());
                        if (isNaN(val)) return '--';
                        const color = Math.abs(val) > 3 ? 'text-red-600 font-bold' : 'text-slate-600';
                        return `<span class="${color}">${(val > 0 ? '+' : '') + val.toFixed(2)}%</span>`;
                    },
                    bottomCalc: "avg", bottomCalcParams: {precision: 2}
                },
                {title: "Ciclo Std", field: "ciclo_estandar_seg", width: 100},
                {title: "Ciclo Real", field: "ciclo_real_seg", width: 100},
                {
                    title: "% Efic", 
                    field: "porc_eficiencia_ciclo", 
                    width: 90, 
                    formatter: cell => {
                        const val = parseFloat(cell.getValue());
                        if (isNaN(val)) return '--';
                        const color = val < 95 ? 'text-red-600 font-bold' : 'text-emerald-600 font-bold';
                        return `<span class="${color}">${val.toFixed(2)}%</span>`;
                    },
                    bottomCalc: "avg", bottomCalcParams: {precision: 2}
                },
                {title: "Estatus", field: "estatus_inyectora", width: 150},
                {title: "Material", field: "material", width: 150},
                {title: "Causal", field: "observacion", width: 200},
                {title: "Creado en", field: "created_at", width: 150, formatter: cell => new Date(cell.getValue()).toLocaleString()},
            ],
            placeholder: "Esperando datos...",
        });

        document.getElementById('filter-btn').addEventListener('click', () => {
            const start = document.getElementById('fecha-inicio').value;
            const end = document.getElementById('fecha-fin').value;
            table.setData("/api/dashboard/registros", {fecha_inicio: start, fecha_fin: end});
        });

        document.getElementById('export-btn').addEventListener('click', () => {
            table.download("csv", "registros_produccion.csv");
        });
    });
</script>
@endsection
