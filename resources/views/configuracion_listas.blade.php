@extends('layouts.dashboard')

@section('title', 'Configuración de Listas')
@section('view_name', 'Mantenimiento de Listas')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Parámetros de Sistema</h3>
            <p class="text-slate-500 text-sm">Administra las opciones de los desplegables del reporte</p>
        </div>
        <button id="add-row" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-bold shadow-md">+ Añadir Opción</button>
    </div>

    <div class="bg-white p-2 rounded-3xl shadow-xl border border-slate-100">
        <div id="listas-table"></div>
    </div>

    <div class="bg-indigo-50 p-6 rounded-2xl border border-indigo-100 text-sm text-indigo-700">
        <strong>Instrucciones:</strong>
        <ul class="list-disc ml-5 mt-2 space-y-1">
            <li>Haz doble clic en cualquier celda para editar su valor.</li>
            <li>Los cambios se guardan automáticamente al salir de la celda.</li>
            <li>Cada columna representa una lista distinta.</li>
        </ul>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const table = new Tabulator("#listas-table", {
            ajaxURL: "/api/listas",
            layout: "fitColumns",
            height: "60vh",
            addRowPos: "top",
            columns: [
                {title: "Materiales", field: "materiales", editor: "input", headerFilter: "input"},
                {title: "Inyectoras", field: "inyectoras", editor: "input", headerFilter: "input"},
                {title: "Estatus Iny.", field: "estatus", editor: "input"},
                {title: "Turno", field: "turno", editor: "input"},
                {title: "Categoría Causal", field: "categoria_causal", editor: "input"},
                {title: "Modelo (Línea)", field: "modelo", editor: "input"},
                {
                    title: "Acción", 
                    formatter: function() { return "<button class='px-2 py-1 bg-red-100 text-red-600 rounded text-xs hover:bg-red-200 transition'>Eliminar</button>"; },
                    width: 90,
                    hozAlign: "center",
                    cellClick: function(e, cell) {
                        if(confirm("¿Seguro que deseas eliminar esta fila?")) {
                            const id = cell.getRow().getData().id;
                            if(id) {
                                axios.delete(`/api/listas/${id}`).then(() => cell.getRow().delete());
                            } else {
                                cell.getRow().delete();
                            }
                        }
                    }
                }
            ],
        });

        table.on("cellEdited", function(cell) {
            const data = cell.getRow().getData();
            if(data.id) {
                axios.put(`/api/listas/${data.id}`, data)
                    .catch(err => alert("Error al actualizar"));
            } else {
                axios.post(`/api/listas`, data)
                    .then(res => cell.getRow().update(res.data))
                    .catch(err => alert("Error al crear"));
            }
        });

        document.getElementById("add-row").addEventListener("click", () => {
            table.addRow({}, true);
        });
    });
</script>
@endsection
