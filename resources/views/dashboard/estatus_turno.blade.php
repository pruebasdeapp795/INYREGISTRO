@extends('layouts.dashboard')

@section('title', 'Control de Producción Inyección')
@section('view_name', 'CONTROL DE PRODUCCIÓN INYECCIÓN (Estatus Turno)')

@section('content')
<div class="space-y-6">
    <!-- Header Stats -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-wrap items-center justify-between gap-6">
        <div class="flex flex-wrap items-center gap-4">
            <div class="space-y-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">FECHA</label>
                <input type="date" id="filtro-fecha" value="{{ date('Y-m-d') }}" class="px-4 py-2 bg-slate-50 border-none rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition shadow-inner">
            </div>
            <div class="space-y-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">TURNO</label>
                <select id="filtro-turno" class="px-4 py-2 bg-slate-50 border-none rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500 transition shadow-inner min-w-[120px]">
                    <option value="">TODOS</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                </select>
            </div>
            <button id="refresh-btn" class="mt-5 p-2 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>

        <div id="stat-efic-card" class="px-8 py-3 bg-emerald-50 rounded-2xl border border-emerald-100 text-center">
            <p class="text-[10px] text-emerald-400 font-black uppercase mb-1 tracking-tighter">% EFIC. GLOBAL</p>
            <p id="stat-efic" class="text-2xl font-black text-emerald-600">--%</p>
        </div>
    </div>

    <!-- Main Table -->
    <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
        <div id="master-table"></div>
    </div>
</div>

<!-- Modal: Ficha Técnica Replicando Excel EXACTO -->
<div id="detail-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-md" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-6xl sm:w-full border border-slate-200">
            <!-- Header Group -->
            <div class="bg-[#0f172a] px-10 py-8 text-white">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="flex items-center gap-6">
                        <div id="m-status-dot" class="w-12 h-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-2xl font-black shadow-lg">--</div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">INYECTORA</p>
                            <h3 class="text-3xl font-black uppercase tracking-tight" id="m-title">INY --</h3>
                        </div>
                    </div>
                    <div class="flex flex-col justify-center border-l border-white/10 pl-8">
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest leading-none mb-2">SUPERVISOR</p>
                        <p id="m-supervisor" class="text-xl font-bold text-white uppercase tracking-tight">--</p>
                    </div>
                    <div class="flex items-center justify-end">
                        <button onclick="closeModal()" class="p-3 bg-white/5 hover:bg-white/10 rounded-2xl transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="px-10 py-10 bg-slate-50/50">
                <!-- Row 1: PRODUCTO SECTION -->
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-8">
                    <div class="lg:col-span-1 p-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-1">CODIGO PRODUCTO</p>
                        <p id="m-sap" class="text-lg font-black text-slate-800 tracking-tighter">--</p>
                    </div>
                    <div class="lg:col-span-2 p-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-1">DESCRIPCION DEL PRODUCTO</p>
                        <p id="m-desc" class="text-lg font-black text-slate-800 truncate">--</p>
                    </div>
                    <div class="p-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-1">ESTATUS</p>
                        <div id="m-estatus-badge" class="text-sm font-black px-4 py-1 rounded-lg inline-block text-white uppercase">--</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Column Left: Technical Info -->
                    <div class="lg:col-span-3 space-y-4">
                        <div class="p-6 bg-indigo-50/50 rounded-3xl border border-indigo-100 flex flex-col gap-4">
                            <div>
                                <p class="text-[9px] text-indigo-400 font-black uppercase tracking-widest">FAMILIA / MATERIAL</p>
                                <p id="m-familia-mat" class="text-sm font-black text-indigo-900 leading-tight">--</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-indigo-100">
                                <div><p class="text-[8px] text-indigo-400 font-black"># CAV TEO</p><p id="m-cav-est" class="text-lg font-bold text-indigo-900">--</p></div>
                                <div><p class="text-[8px] text-indigo-400 font-black"># CAV OPE</p><p id="m-cav-op" class="text-lg font-bold text-indigo-900">--</p></div>
                            </div>
                        </div>

                        <!-- CONSUMO Y SPRUE SECTION -->
                        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                            <div>
                                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-2 border-b pb-1">CONSUMO MATERIAL (KG/T)</p>
                                <div class="flex justify-between font-black text-xs">
                                    <span class="text-slate-400">TEO:</span> <span id="m-cons-teo" class="text-slate-700">--</span>
                                </div>
                                <div class="flex justify-between font-black text-xs">
                                    <span class="text-indigo-400">REAL:</span> <span id="m-cons-real" class="text-indigo-600">--</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mb-2 border-b pb-1">GENERACION DE SPRUE (KG/T)</p>
                                <div class="flex justify-between font-black text-xs">
                                    <span class="text-slate-400">TEO:</span> <span id="m-sprue-teo" class="text-slate-700">--</span>
                                </div>
                                <div class="flex justify-between font-black text-xs">
                                    <span class="text-indigo-400">REAL:</span> <span id="m-sprue-real" class="text-indigo-600">--</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column Right: Large Excel Matrix Section -->
                    <div class="lg:col-span-9 space-y-6">
                        <!-- Group PESO (kg) -->
                        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-slate-800 text-white px-6 py-2 flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
                                <span>PESO (kg)</span>
                                <span class="text-slate-400 opacity-50">SINCRONIZADO EXCEL</span>
                            </div>
                            <div class="p-6 grid grid-cols-2 md:grid-cols-5 gap-6 text-center">
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">EST.</p><p id="m-pesostd" class="text-xl font-black text-slate-700">--</p></div>
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">RAMA</p><p id="m-pesorama" class="text-xl font-black text-slate-700">--</p></div>
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">SHOT</p><p id="m-pesoshot" class="text-xl font-black text-slate-700">--</p></div>
                                <div class="bg-indigo-50 rounded-2xl p-2"><p class="text-[9px] text-indigo-400 font-black mb-1 underline uppercase text-xs">REAL</p><p id="m-pesoreal" class="text-xl font-black text-indigo-700">--</p></div>
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">VAR.</p><p id="m-varpeso" class="text-xl font-black">--</p></div>
                            </div>
                        </div>

                        <!-- Group CICLO (s) -->
                        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-slate-800 text-white px-6 py-2 flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
                                <span>CICLO (s) / EFICIENCIA</span>
                                <span class="text-slate-400 opacity-50">DYNAMIC MONITOR</span>
                            </div>
                            <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">TEO</p><p id="m-ciclot" class="text-xl font-black text-slate-700">--</p></div>
                                <div class="bg-emerald-50 rounded-2xl p-2"><p class="text-[9px] text-emerald-400 font-black mb-1 underline uppercase text-xs">REAL</p><p id="m-cicloreal" class="text-xl font-black text-emerald-700">--</p></div>
                                <div><p class="text-[9px] text-slate-400 font-black mb-1 uppercase text-xs">TEO / REAL %</p><p id="m-teo-real" class="text-xl font-black">--</p></div>
                                <div class="flex flex-col justify-center"><p class="text-[9px] text-slate-400 font-black uppercase mb-1">ALARMAS</p><div id="m-alarma" class="mt-1 text-xs font-black bg-emerald-100 text-emerald-600 rounded-lg px-3 py-1 inline-block">OK</div></div>
                            </div>
                        </div>

                        <!-- Group PRODUCTIVIDAD Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-slate-900 text-white rounded-[2.5rem] p-8 border border-white/5">
                                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-6 border-b border-white/10 pb-2">PRODUCTIVIDAD TEÓRICA</h4>
                                <div class="grid grid-cols-2 gap-y-6 gap-x-4 text-center">
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">KG/H</p><p id="m-kgh-teo" class="text-xl font-black text-white">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">KG/TUR</p><p id="m-kgt-teo" class="text-xl font-black text-white">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">PZS/H</p><p id="m-pzsh-teo" class="text-xl font-black text-white">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">PZS/TUR</p><p id="m-pzst-teo" class="text-xl font-black text-white">--</p></div>
                                </div>
                            </div>
                            <div class="bg-slate-900 text-white rounded-[2.5rem] p-8 border border-white/5 shadow-2xl">
                                <h4 class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-6 border-b border-white/10 pb-2">PRODUCTIVIDAD REAL</h4>
                                <div class="grid grid-cols-2 gap-y-6 gap-x-4 text-center">
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">KG/H</p><p id="m-kgh-real" class="text-xl font-black text-emerald-400">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">KG/TUR</p><p id="m-kgt-real" class="text-xl font-black text-emerald-400">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">PZS/H</p><p id="m-pzsh-real" class="text-xl font-black text-emerald-400">--</p></div>
                                    <div><p class="text-[8px] text-white/40 font-black uppercase">PZS/TUR</p><p id="m-pzst-real" class="text-xl font-black text-emerald-400">--</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-100 px-10 py-6 flex justify-between items-center">
                <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider italic leading-none" id="m-obs-footer">OBSERVACIONES: --</p>
                <button onclick="closeModal()" class="px-10 py-3 bg-[#0f172a] text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl transition hover:bg-slate-800">CERRAR MONITOR</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
    .tabulator { border: none !important; background: transparent !important; }
    .tabulator-header { background-color: #f8fafc !important; color: #64748b !important; font-weight: 900 !important; text-transform: uppercase !important; font-size: 10px !important; letter-spacing: 0.05em !important; border-bottom: 2px solid #e2e8f0 !important; }
    .tabulator-col { background: #f8fafc !important; border-bottom: none !important; border-right: 1px solid #f1f5f9 !important; }
    .tabulator-row { border-bottom: 1px solid #f1f5f9 !important; font-size: 12px !important; transition: background 0.2s !important; cursor: pointer; height: 50px !important; display: flex !important; align-items: center !important; }
    .tabulator-row:hover { background-color: #f1f5f9 !important; }
    .badge-status { padding: 4px 12px; border-radius: 6px; font-weight: 900; font-size: 10px; text-transform: uppercase; text-align: center; display: inline-block; width: 100%; letter-spacing: 0.02em; }
</style>
<script>
    let table;

    function closeModal() {
        document.getElementById('detail-modal').classList.add('hidden');
    }

    function openModal(data) {
        console.log("Modal Excel Data:", data);
        const modal = document.getElementById('detail-modal');
        const bi = data.base_iny || {};
        
        // Estatus Formatting (Excel: PARADA / OPERATIVA)
        const isOperativa = data.estatus_inyectora?.includes('PRODU') || data.estatus_inyectora?.includes('AJUSTE');
        const statusLabel = isOperativa ? 'OPERATIVA' : 'PARADA';

        // Header
        document.getElementById('m-status-dot').innerText = data.inyectora;
        document.getElementById('m-status-dot').className = `w-12 h-12 rounded-2xl flex items-center justify-center text-2xl font-black shadow-lg ${isOperativa ? 'bg-emerald-500' : 'bg-rose-500'}`;
        document.getElementById('m-title').innerText = `INYECTORA #${data.inyectora}`;
        document.getElementById('m-supervisor').innerText = data.supervisor?.name || '--';

        // Excel Main Fields
        document.getElementById('m-sap').innerText = data.sap_cod || '--';
        document.getElementById('m-desc').innerText = data.producto || '--';
        
        const estBadge = document.getElementById('m-estatus-badge');
        estBadge.innerText = statusLabel;
        estBadge.className = `text-sm font-black px-6 py-1 rounded-lg inline-block text-white uppercase ${isOperativa ? 'bg-emerald-500' : 'bg-rose-500'}`;

        document.getElementById('m-familia-mat').innerText = `${data.familia || '--'} / ${data.material || '--'}`;
        document.getElementById('m-cav-est').innerText = data.cavidades_estandar || '--';
        document.getElementById('m-cav-op').innerText = data.cav_operativas || '--';

        // PESO Group
        const getNum = (v, d=2) => !isNaN(parseFloat(v)) ? parseFloat(v).toFixed(d) : '--';
        const pStd = parseFloat(data.peso_estandar_kg) || 0;
        const pRama = parseFloat(data.peso_rama_kg) || 0;
        const cavS = parseFloat(data.cavidades_estandar) || 0;
        const shotStd = (pStd * cavS) + pRama;

        document.getElementById('m-pesostd').innerText = getNum(pStd, 4);
        document.getElementById('m-pesorama').innerText = getNum(pRama, 4);
        document.getElementById('m-pesoshot').innerText = shotStd.toFixed(4);
        
        const real = parseFloat(data.peso_real_pieza_kg);
        document.getElementById('m-pesoreal').innerText = getNum(real, 4);
        
        const vPeso = parseFloat(data.porc_variacion_peso);
        const vEl = document.getElementById('m-varpeso');
        vEl.innerText = (isNaN(vPeso)?'--':(vPeso>0?'+':'')+vPeso.toFixed(2)) + '%';
        vEl.className = `text-xl font-black ${Math.abs(vPeso)>3 ? 'text-rose-600' : 'text-slate-700'}`;

        // CICLO Group
        const stdC = parseFloat(data.ciclo_estandar_seg) || 1;
        const realC = parseFloat(data.ciclo_real_seg) || 0;
        document.getElementById('m-ciclot').innerText = getNum(stdC, 1);
        document.getElementById('m-cicloreal').innerText = getNum(realC, 1);
        
        const efic = parseFloat(data.porc_eficiencia_ciclo);
        document.getElementById('m-teo-real').innerText = (isNaN(efic)?'--':efic.toFixed(1)) + '%';
        document.getElementById('m-teo-real').className = `text-xl font-black ${efic<95 ? 'text-rose-600' : 'text-emerald-600'}`;
        
        const alarm = document.getElementById('m-alarma');
        if(efic < 95 || Math.abs(vPeso) > 3) {
            alarm.innerText = 'ALERTA!';
            alarm.className = 'mt-1 text-xs font-black bg-rose-100 text-rose-600 rounded-lg px-3 py-1 inline-block';
        } else {
            alarm.innerText = 'OK';
            alarm.className = 'mt-1 text-xs font-black bg-emerald-100 text-emerald-600 rounded-lg px-3 py-1 inline-block';
        }

        // PRODUCTIVIDAD & CONSUMOS (8h)
        const pzshTeo = (3600 / stdC) * cavS;
        const pzstTeo = pzshTeo * 8;
        const kghTeo = pzshTeo * pStd;
        const kgtTeo = kghTeo * 8;
        
        // Consumos Teo
        const shotsHrTeo = (3600 / stdC);
        const sprueTeo = (shotsHrTeo * pRama * 8); // KG/TUR
        const consTeo = (shotsHrTeo * shotStd * 8); // KG/TUR

        document.getElementById('m-kgh-teo').innerText = kghTeo.toFixed(2);
        document.getElementById('m-kgt-teo').innerText = kgtTeo.toFixed(2);
        document.getElementById('m-pzsh-teo').innerText = Math.round(pzshTeo).toLocaleString();
        document.getElementById('m-pzst-teo').innerText = Math.round(pzstTeo).toLocaleString();
        document.getElementById('m-cons-teo').innerText = consTeo.toFixed(2);
        document.getElementById('m-sprue-teo').innerText = sprueTeo.toFixed(2);

        if (realC > 0) {
            const cavO = parseFloat(data.cav_operativas) || 0;
            const pReal = parseFloat(data.peso_real_pieza_kg) || 0;
            const pzshReal = (3600 / realC) * cavO;
            const pzstReal = pzshReal * 8;
            const kghReal = pzshReal * pReal;
            const kgtReal = kghReal * 8;
            
            // Consumos Real
            const shotsHrReal = (3600 / realC);
            const sprueReal = (shotsHrReal * pRama * 8); // Still use std rama
            const shotRealVal = (pReal * cavO) + pRama;
            const consReal = (shotsHrReal * shotRealVal * 8);

            document.getElementById('m-kgh-real').innerText = kghReal.toFixed(2);
            document.getElementById('m-kgt-real').innerText = kgtReal.toFixed(2);
            document.getElementById('m-pzsh-real').innerText = Math.round(pzshReal).toLocaleString();
            document.getElementById('m-pzst-real').innerText = Math.round(pzstReal).toLocaleString();
            document.getElementById('m-cons-real').innerText = consReal.toFixed(2);
            document.getElementById('m-sprue-real').innerText = sprueReal.toFixed(2);
        } else {
            ['m-kgh-real', 'm-kgt-real', 'm-pzsh-real', 'm-pzst-real', 'm-cons-real', 'm-sprue-real'].forEach(id => document.getElementById(id).innerText = '--');
        }

        document.getElementById('m-obs-footer').innerText = `OBSERVACIONES: ${data.observacion || 'NINGUNA'}`;
        modal.classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const fDate = document.getElementById('filtro-fecha');
        const fShift = document.getElementById('filtro-turno');

        table = new Tabulator("#master-table", {
            ajaxURL: "/api/dashboard/estatus-turno",
            ajaxParams: { fecha: fDate.value, turno: fShift.value },
            layout: "fitColumns",
            height: "65vh",
            loadingElement: "<div class='py-20 text-center font-black text-slate-300 tracking-widest'>CONTROL DE PRODUCCIÓN INYECCIÓN</div>",
            columns: [
                {title: "INY", field: "inyectora", width: 60, hozAlign: "center",
                    formatter: c => `<div class="bg-[#0f172a] text-white w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs shadow-lg">${c.getValue()}</div>`
                },
                {title: "ON/OFF", field: "estatus_inyectora", width: 80, hozAlign: "center",
                    formatter: cell => {
                        const val = cell.getValue() || '';
                        const isOn = val.includes('PRODU') || val.includes('AJUSTE');
                        return `<div class="w-4 h-4 rounded-full ${isOn ? 'bg-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.5)]' : 'bg-rose-500'}"></div>`;
                    }
                },
                {title: "DESCRIPCIÓN DEL PRODUCTO", field: "producto", minWidth: 300},
                {title: "% VAR PESO", field: "porc_variacion_peso", width: 110, hozAlign: "right",
                    formatter: c => {
                        const v = parseFloat(c.getValue()||0);
                        const cls = Math.abs(v) > 3 ? 'text-rose-600 font-black' : 'text-slate-900 font-bold';
                        return `<span class="${cls}">${(v>0?'+':'')+v.toFixed(2)}%</span>`;
                    }
                },
                {title: "% EFIC CICLO", field: "porc_eficiencia_ciclo", width: 110, hozAlign: "right",
                    formatter: c => {
                        const v = parseFloat(c.getValue()||0);
                        const cls = v < 95 ? 'text-rose-600 font-black' : 'text-emerald-600 font-black';
                        return `<span class="${cls}">${v.toFixed(2)}%</span>`;
                    }
                },
                {title: "ESTATUS", field: "estatus_inyectora", width: 130,
                    formatter: cell => {
                        const val = cell.getValue() || '';
                        const isOp = val.includes('PRODU') || val.includes('AJUSTE');
                        const label = isOp ? 'OPERATIVA' : 'PARADA';
                        const cls = isOp ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700';
                        return `<span class="badge-status ${cls}">${label}</span>`;
                    }
                },
                {title: "VER", width: 90, hozAlign: "center", headerSort: false,
                    formatter: () => `<button class="bg-[#1e293b] text-white px-3 py-1.5 rounded-xl text-[10px] font-black uppercase shadow-lg transition hover:scale-110">ABRIR</button>`,
                    cellClick: (e, cell) => openModal(cell.getRow().getData())
                }
            ],
            rowClick: (e, row) => openModal(row.getData()),
            dataLoaded: function(data) {
                const efics = data.map(i => parseFloat(i.porc_eficiencia_ciclo)).filter(n => !isNaN(n));
                const avg = efics.length > 0 ? (efics.reduce((a, b) => a + b, 0) / efics.length) : 0;
                document.getElementById('stat-efic').innerText = avg.toFixed(1) + '%';
                document.getElementById('stat-efic-card').className = `px-8 py-3 rounded-2xl border-2 text-center ${avg>=95?'bg-emerald-50 border-emerald-200':'bg-rose-50 border-rose-200'}`;
            }
        });

        const refresh = () => table.setData("/api/dashboard/estatus-turno", { fecha: fDate.value, turno: fShift.value });
        fDate.addEventListener('change', refresh);
        fShift.addEventListener('change', refresh);
        document.getElementById('refresh-btn').addEventListener('click', refresh);
    });
</script>
@endsection
