@extends('layouts.dashboard')

@section('title', 'Hoja DATOS')
@section('view_name', 'Histórico - Hoja DATOS')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-2 rounded-2xl shadow-lg  border border-slate-100">
        <div id="datos-table"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = new Tabulator("#datos-table", {
            ajaxURL: "/api/produccion-registros",
            layout: "fitColumns",
            pagination: "local",
            paginationSize: 20,
            columns: [
                {title: "Fecha", field: "fecha", width: 100, headerFilter: "input"},
                {title: "Hora", field: "hora", width: 80},
                {title: "Turno", field: "turno", width: 80, headerFilter: "select", headerFilterParams: {values: {"A": "A", "B": "B"}}},
                {title: "Supervisor", field: "supervisor.name", width: 150, headerFilter: "input"},
                {title: "Inyectora", field: "inyectora", width: 100, headerFilter: "input"},
                {title: "Modelo", field: "modelo", width: 100},
                {title: "Molde", field: "cod_molde", width: 120, headerFilter: "input"},
                {title: "Estatus", field: "estatus_inyectora", width: 120},
                {title: "Cav. Op", field: "cav_operativas", width: 80},
                {title: "Peso Real", field: "peso_real_pieza_kg", width: 100, formatter: cell => {
                    const val = parseFloat(cell.getValue());
                    return isNaN(val) ? '--' : val.toFixed(4);
                }},
                {title: "Ciclo Real", field: "ciclo_real_seg", width: 100},
                {title: "% Var Peso", field: "porc_variacion_peso", hozAlign: "right", 
                    formatter: cell => {
                        const val = parseFloat(cell.getValue());
                        if (isNaN(val)) return '--';
                        const color = Math.abs(val) > 3 ? 'text-red-500 font-bold' : 'text-slate-600';
                        return `<span class="${color}">${(val > 0 ? '+' : '') + val.toFixed(2)}%</span>`;
                    }
                },
                {title: "% Efic Ciclo", field: "porc_eficiencia_ciclo", hozAlign: "right",
                    formatter: cell => {
                        const val = parseFloat(cell.getValue());
                        if (isNaN(val)) return '--';
                        const color = val < 95 ? 'text-red-500 font-bold' : 'text-emerald-600 font-bold';
                        return `<span class="${color}">${val.toFixed(2)}%</span>`;
                    }
                },
                {title: "Material", field: "material", width: 120},
                {title: "Observación", field: "observacion", flex: 1},
            ],
            placeholder: "No hay registros disponibles",
        });
    });
</script>
@endsection
