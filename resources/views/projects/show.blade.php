@extends('layouts.app', ['title' => $project->name])
@section('content')
<div class="flex flex-wrap items-start justify-between gap-3 mb-4">
    <div>
        <div class="text-sm text-slate-500"><a class="hover:underline" href="{{ route('projects.index', ['customer_id' => $project->customer_id]) }}">{{ $project->customer->name }}</a></div>
        <h1 class="text-xl font-semibold">{{ $project->name }}</h1>
        <div class="text-sm text-slate-600">
            {{ $project->vessel_name }}@if ($project->vessel_loa) · {{ rtrim(rtrim($project->vessel_loa, '0'), '.') }} m LOA @endif
            · {{ $project->planned_start->format('M j, Y') }} – {{ $project->planned_end->format('M j, Y') }}
            · {{ \App\Models\Project::STATUSES[$project->status] ?? $project->status }}
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('projects.edit', $project) }}" class="h-10 px-4 inline-flex items-center rounded-md border border-slate-300 bg-white text-sm">Edit project</a>
        <button onclick="openAdd()" class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Add services</button>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4" id="summary"></div>

<div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-slate-600 mb-2" id="legend"></div>

@if ($tasks->isEmpty())
    <div class="bg-white rounded-lg border border-dashed border-slate-300 p-10 text-center">
        <p class="font-medium">No services in this project yet.</p>
        <p class="text-sm text-slate-500 mb-4">Pick services from your tariff and set when each one is planned. The Gantt chart appears here.</p>
        <button onclick="openAdd()" class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">Add services</button>
    </div>
@else
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden flex" id="gantt">
        <div id="gLeft" class="shrink-0 border-r-2 border-slate-300" style="width:912px"></div>
        <div id="gRight" class="overflow-x-auto flex-1"></div>
    </div>
@endif

{{-- Add services --}}
<dialog id="addDialog" class="rounded-lg p-0 w-full max-w-2xl">
    <form method="POST" action="{{ route('projects.services.store', $project) }}" class="p-5">
        @csrf
        <h2 class="font-semibold text-lg mb-3">Add a service to this project</h2>
        <input id="addSearch" type="search" placeholder="Search the tariff (e.g. blasting, propeller, crane)…" class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm" autocomplete="off">
        <div id="addList" class="mt-2 h-56 overflow-y-auto border border-slate-200 rounded-md divide-y divide-slate-100 text-sm"></div>
        <input type="hidden" name="service_id" id="addServiceId">
        <div id="addPicked" class="hidden mt-3">
            <div class="text-sm font-medium mb-2" id="addPickedLabel"></div>
            <div class="grid grid-cols-3 gap-3">
                <label class="block text-sm">Quantity<input name="qty" id="addQty" type="number" step="0.01" min="0" value="1" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
                <label class="block text-sm">UOM <span class="text-slate-400">(from tariff)</span><input id="addUomField" type="text" readonly tabindex="-1" class="mt-1 w-full h-10 rounded-md border border-slate-300 bg-slate-100 text-slate-600 px-3 cursor-not-allowed"></label>
                <label class="block text-sm">Rate (₱) <span class="text-slate-400">(from tariff)</span><input id="addRate" type="number" step="0.01" readonly tabindex="-1" class="mt-1 w-full h-10 rounded-md border border-slate-300 bg-slate-100 text-slate-600 px-3 cursor-not-allowed"></label>
            </div>
            {{-- one quantity box per extra UOM --}}
            <div id="addMults" class="grid grid-cols-3 gap-3 mt-3"></div>
            <div class="grid grid-cols-2 gap-3 mt-3">
                <label class="block text-sm">Planned start<input name="planned_start" id="addStart" type="date" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
                <label class="block text-sm">Planned finish<input name="planned_end" id="addEnd" type="date" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            </div>
            <div class="mt-3 flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                <span class="text-slate-600">Computation: <span id="addCalc" class="tabular-nums"></span></span>
                <span>Total: <b id="addTotal" class="tabular-nums"></b></span>
            </div>
            <p class="text-xs text-slate-500 mt-1" id="addNote"></p>
        </div>
        <div class="flex justify-end gap-2 pt-4">
            <button type="button" onclick="addDialog.close()" class="h-10 px-4 rounded-md border border-slate-300 text-sm">Close</button>
            <button id="addSubmit" disabled class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium disabled:opacity-40">Add to project</button>
        </div>
    </form>
</dialog>

{{-- Edit planning + progress --}}
<dialog id="editDialog" class="rounded-lg p-0 w-full max-w-xl">
    <form id="editForm" method="POST" class="p-5 space-y-3">
        @csrf @method('PATCH')
        <div><h2 class="font-semibold text-lg">Update progress</h2><p id="editName" class="text-sm text-slate-600"></p></div>
        <fieldset class="grid grid-cols-2 gap-3">
            <legend class="text-sm font-medium mb-1">Plan (baseline)</legend>
            <label class="block text-sm">Planned start<input name="planned_start" id="ePs" type="date" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Planned finish<input name="planned_end" id="ePe" type="date" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        </fieldset>
        <fieldset class="grid grid-cols-2 gap-3">
            <legend class="text-sm font-medium mb-1">Actual</legend>
            <label class="block text-sm">Actual start<input name="actual_start" id="eAs" type="date" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Actual finish <span class="text-slate-400">(sets 100%)</span><input name="actual_end" id="eAe" type="date" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm col-span-2">% complete: <output id="ePctOut" class="font-medium"></output>
                <input name="percent_complete" id="ePct" type="range" min="0" max="100" step="5" class="w-full"></label>
        </fieldset>
        <div class="grid grid-cols-2 gap-3">
            <label class="block text-sm">Quantity<input name="qty" id="eQty" type="number" step="0.01" min="0" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Rate (₱) <span class="text-slate-400">(from tariff)</span><input id="eRate" type="number" step="0.01" readonly tabindex="-1" class="mt-1 w-full h-10 rounded-md border border-slate-300 bg-slate-100 text-slate-600 px-3 cursor-not-allowed"></label>
        </div>
        <div id="eMults" class="grid grid-cols-2 gap-3"></div>
        <div class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
            <span class="text-slate-600">Computation: <span id="eCalc" class="tabular-nums"></span></span>
            <span>Total: <b id="eTotal" class="tabular-nums"></b></span>
        </div>
        <label class="block text-sm">Remarks<textarea name="remarks" id="eRem" rows="2" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"></textarea></label>
        <div class="flex items-center justify-between pt-2">
            <button type="submit" form="delForm" class="h-10 px-3 text-sm text-red-700 hover:underline">Remove from project</button>
            <div class="flex gap-2">
                <button type="button" onclick="editDialog.close()" class="h-10 px-4 rounded-md border border-slate-300 text-sm">Cancel</button>
                <button class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">Save progress</button>
            </div>
        </div>
    </form>
    <form id="delForm" method="POST" onsubmit="return confirm('Remove this service from the project?')">@csrf @method('DELETE')</form>
</dialog>
@endsection

@push('scripts')
<script>
const TASKS = @json($tasks);
const CATALOG = @json($catalog);
const PROJECT = { start: '{{ $project->planned_start->toDateString() }}', end: '{{ $project->planned_end->toDateString() }}' };
/* sort A-Z: category, then sub-category, then description (label is "sub-category — description") */
const az = (a, b) => a.localeCompare(b, 'en', { numeric: true, sensitivity: 'base' });
const splitLabel = label => {
    const parts = String(label ?? '').split(' — ');
    return parts.length > 1 ? [parts.shift(), parts.join(' — ')] : ['', parts[0]];
};
const byService = key => (a, b) => {
    const [subA, descA] = splitLabel(a[key]), [subB, descB] = splitLabel(b[key]);
    return az(a.category || '', b.category || '') || az(subA, subB) || az(descA, descB);
};
TASKS.sort(byService('name'));
CATALOG.sort(byService('label'));
/* extra UOMs per tariff service, and saved quantities per project line */
const EXTRA_UOMS = {{ Js::from(\App\Models\Service::whereNotNull('extra_uoms')->pluck('extra_uoms', 'id')) }};
const MULTS = {{ Js::from($project->services->pluck('multipliers', 'id')) }};
/* the line id is the last part of its update URL */
const multsOf = t => MULTS[String(t.updateUrl).split('/').filter(Boolean).pop()] || [];

const MS = 86400000, DAY = 28, ROW = 52, HEAD = 56;
/* Left table columns: Service | Planned | Actual | Qty | UOM | Rate | Total | Done */
const GRID = 'minmax(0,1fr) 92px 112px 48px 64px 84px 100px 38px';
const peso = n => '₱' + Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const money = n => Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const qtyFmt = n => Number(n || 0).toLocaleString('en-PH', { maximumFractionDigits: 2 });
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const D = s => (s ? new Date(s + 'T00:00:00') : null);
const ymd = x => x.getFullYear() + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + String(x.getDate()).padStart(2, '0');
const short = s => (s ? D(s).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : '—');
const diffDays = (a, b) => Math.round((a - b) / MS);
const today = (() => { const t = new Date(); t.setHours(0, 0, 0, 0); return t; })();

const STATUS = {
    done:    { label: 'Completed on time', color: '#15803d' },
    late:    { label: 'Completed late',    color: '#92400e' },
    ontrack: { label: 'On track',          color: '#1d4ed8' },
    behind:  { label: 'Behind plan',       color: '#c2410c' },
    overdue: { label: 'Start overdue',     color: '#b91c1c' },
    planned: { label: 'Not started',       color: '#64748b' },
};

function expected(t) {
    const a = D(t.ps), b = D(t.pe);
    if (today < a) return 0;
    if (today > b) return 100;
    return Math.round(((diffDays(today, a) + 1) / (diffDays(b, a) + 1)) * 100);
}
function statusOf(t) {
    if (t.ae || t.pct >= 100) return t.ae && t.ae > t.pe ? 'late' : 'done';
    if (!t.as) return today > D(t.ps) ? 'overdue' : 'planned';
    return today > D(t.pe) || expected(t) - t.pct > 10 ? 'behind' : 'ontrack';
}
function varianceText(t, st) {
    if (st === 'done' || st === 'late') {
        if (!t.ae) return 'Completed';
        const n = diffDays(D(t.ae), D(t.pe));
        return n > 0 ? n + 'd late' : n < 0 ? Math.abs(n) + 'd early' : 'on time';
    }
    if (st === 'behind') return Math.max(expected(t) - t.pct, 0) + '% behind plan';
    if (st === 'ontrack') return 'on plan';
    if (st === 'overdue') return diffDays(today, D(t.ps)) + 'd past planned start';
    return 'starts ' + short(t.ps);
}
/* line total: qty x every extra quantity x rate */
const lineTotal = t => multsOf(t).reduce((a, m) => a * Number(m.qty), Number(t.qty || 0) * Number(t.rate || 0));

/* ---------- Extra UOM inputs ---------- */
const multInput = (uom, i, value) => `<label class="block text-sm">${esc(uom)}<input name="multipliers[${i}]" data-uom="${esc(uom)}" type="number" step="0.01" min="0" value="${Number(value)}" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>`;

function compute(qty, uom, rate, box) {
    const parts = [qtyFmt(qty) + (uom ? ' ' + uom : '')];
    let total = qty * rate;
    box.querySelectorAll('input').forEach(input => {
        const n = parseFloat(input.value) || 0;
        parts.push(qtyFmt(n) + ' ' + input.dataset.uom);
        total *= n;
    });
    return { text: parts.join(' × ') + ' × ' + money(rate) + ' = ' + money(total), total };
}

/* ---------- Summary + legend ---------- */
(function summary() {
    const el = document.getElementById('summary');
    const w = t => (lineTotal(t) > 0 ? lineTotal(t) : 1);
    const sw = TASKS.reduce((a, t) => a + w(t), 0) || 1;
    const plan = TASKS.reduce((a, t) => a + w(t) * expected(t), 0) / sw;
    const act = TASKS.reduce((a, t) => a + w(t) * t.pct, 0) / sw;
    const gap = Math.round(act - plan);
    const lateCount = TASKS.filter(t => ['behind', 'overdue', 'late'].includes(statusOf(t))).length;
    const card = (k, v, sub) => `<div class="bg-white rounded-lg border border-slate-200 px-4 py-3"><div class="text-xs text-slate-500">${k}</div><div class="text-xl font-semibold tabular-nums">${v}</div><div class="text-xs text-slate-500">${sub}</div></div>`;
    el.innerHTML =
        card('Project value', peso(TASKS.reduce((a, t) => a + lineTotal(t), 0)), TASKS.length + ' service line' + (TASKS.length === 1 ? '' : 's')) +
        card('Planned progress today', Math.round(plan) + '%', 'weighted by value') +
        card('Actual progress', Math.round(act) + '%', gap >= -5 ? 'on schedule' : Math.abs(gap) + '% behind plan') +
        card('Needs attention', lateCount, 'late, behind or overdue');
    document.getElementById('legend').innerHTML =
        '<span class="inline-flex items-center gap-1.5"><i class="inline-block w-5 h-2 rounded-sm bg-slate-300"></i>Planned</span>' +
        Object.values(STATUS).map(s => `<span class="inline-flex items-center gap-1.5"><i class="inline-block w-5 h-3 rounded-sm" style="background:${s.color}"></i>Actual: ${s.label}</span>`).join('') +
        '<span class="inline-flex items-center gap-1.5"><i class="inline-block w-0.5 h-3" style="background:#dc2626"></i>Today</span>';
})();

/* ---------- Gantt ---------- */
function renderGantt() {
    const left = document.getElementById('gLeft'), right = document.getElementById('gRight');
    if (!left) return;

    const all = [PROJECT.start, PROJECT.end];
    TASKS.forEach(t => all.push(t.ps, t.pe, t.as, t.ae));
    let min = new Date(Math.min(...all.filter(Boolean).map(s => +D(s))));
    let max = new Date(Math.max(...all.filter(Boolean).map(s => +D(s))));
    const showToday = today >= new Date(+min - 14 * MS) && today <= new Date(+max + 30 * MS);
    if (showToday) { if (today < min) min = new Date(today); if (today > max) max = new Date(today); }
    min = new Date(+min - 2 * MS); max = new Date(+max + 6 * MS);
    const n = diffDays(max, min) + 1, W = n * DAY, X = d => diffDays(d, min) * DAY;

    /* header */
    const months = [], days = [];
    for (let i = 0; i < n; i++) {
        const d = new Date(+min + i * MS), key = d.getFullYear() + '-' + d.getMonth();
        if (!months.length || months[months.length - 1].key !== key) months.push({ key, label: d.toLocaleDateString('en-US', { month: 'long', year: 'numeric' }), n: 0 });
        months[months.length - 1].n++;
        const we = d.getDay() === 0 || d.getDay() === 6;
        days.push(`<div class="text-center text-[11px] leading-4 pt-1 border-l border-slate-200 ${we ? 'bg-slate-100 text-slate-500' : 'text-slate-700'}" style="width:${DAY}px"><div class="font-medium">${d.getDate()}</div><div>${'SMTWTFS'[d.getDay()]}</div></div>`);
    }
    const header = `<div style="height:${HEAD}px" class="border-b-2 border-slate-300 bg-white sticky top-0">
        <div class="flex h-6 border-b border-slate-200">${months.map(m => `<div class="px-2 text-xs font-medium truncate border-l border-slate-200 leading-6" style="width:${m.n * DAY}px">${m.label}</div>`).join('')}</div>
        <div class="flex">${days.join('')}</div></div>`;

    /* weekend + day grid background */
    let weekend = '';
    for (let i = 0; i < n; i++) { const g = new Date(+min + i * MS).getDay(); if (g === 0 || g === 6) weekend += `<div class="absolute top-0 bottom-0 bg-slate-100" style="left:${i * DAY}px;width:${DAY}px"></div>`; }

    /* rows */
    let leftRows = '', bars = '';
    TASKS.forEach((t, i) => {
        const st = statusOf(t), S = STATUS[st], top = i * ROW;
        const extraQty = multsOf(t).map(m => `<span class="block">× ${qtyFmt(m.qty)}</span>`).join('');
        const extraUom = multsOf(t).map(m => `<span class="block truncate">× ${esc(m.uom)}</span>`).join('');
        leftRows += `<button type="button" data-i="${i}" class="grid w-full text-left items-center gap-2 px-3 border-b border-slate-100 hover:bg-hull-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-hull-700"
              style="height:${ROW}px;grid-template-columns:${GRID}">
            <span class="min-w-0"><span class="block text-[11px] text-slate-500 truncate">${esc(t.category)}</span><span class="block text-sm truncate" title="${esc(t.name)}">${esc(t.name)}</span></span>
            <span class="text-xs tabular-nums text-slate-600">${short(t.ps)} – ${short(t.pe)}</span>
            <span class="text-xs tabular-nums"><span class="block text-slate-700">${short(t.as)} – ${t.ae ? short(t.ae) : (t.as ? 'ongoing' : '—')}</span><span class="block font-medium" style="color:${S.color}">${varianceText(t, st)}</span></span>
            <span class="text-xs tabular-nums text-right text-slate-700">${qtyFmt(t.qty)}${extraQty}</span>
            <span class="pl-3 min-w-0 text-xs text-slate-600"><span class="block truncate">${esc(t.uom || '—')}</span>${extraUom}</span>
            <span class="text-xs tabular-nums text-right text-slate-700">${money(t.rate)}</span>
            <span class="text-xs tabular-nums text-right font-semibold text-slate-800">${money(lineTotal(t))}</span>
            <span class="text-sm tabular-nums text-right font-medium">${t.pct}%</span></button>`;

        const ps = D(t.ps), pe = D(t.pe);
        bars += `<div class="absolute left-0 border-b border-slate-100 cursor-pointer" data-i="${i}" style="top:${top}px;height:${ROW}px;width:${W}px">
            <div class="absolute rounded-sm" style="left:${X(ps)}px;width:${(diffDays(pe, ps) + 1) * DAY}px;top:11px;height:9px;background:#cbd5e1" title="Planned: ${t.ps} → ${t.pe}"></div>`;
        if (t.as) {
            const a = D(t.as), end = t.ae ? D(t.ae) : (today > a ? today : a);
            const w = (diffDays(end, a) + 1) * DAY;
            bars += `<div class="absolute rounded overflow-hidden" style="left:${X(a)}px;width:${w}px;top:26px;height:14px;background:${S.color}33;outline:1px solid ${S.color}" title="Actual: ${t.as} → ${t.ae || 'ongoing'} (${t.pct}%)">
                <div style="width:${t.pct}%;height:100%;background:${S.color}"></div></div>
                <span class="absolute text-[11px] tabular-nums font-medium" style="left:${X(a) + w + 6}px;top:25px;color:${S.color}">${t.pct}%</span>`;
        } else if (st === 'overdue') {
            bars += `<div class="absolute rounded-sm" style="left:${X(ps)}px;width:${(diffDays(pe, ps) + 1) * DAY}px;top:11px;height:9px;outline:2px solid ${S.color}"></div>`;
        }
        bars += '</div>';
    });

    const todayLine = showToday ? `<div class="absolute top-0 bottom-0 z-10 pointer-events-none" style="left:${X(today) + DAY / 2 - 1}px;width:2px;background:#dc2626"></div>` : '';
    left.innerHTML = `<div style="height:${HEAD}px" class="flex items-end px-3 pb-1.5 text-xs font-medium text-slate-600 border-b-2 border-slate-300 bg-hull-100"><div style="display:grid;grid-template-columns:${GRID};gap:8px;width:100%"><span>Service</span><span>Planned</span><span>Actual</span><span class="text-right">Qty</span><span class="pl-3">UOM</span><span class="text-right">Rate (₱)</span><span class="text-right">Total (₱)</span><span class="text-right">Done</span></div></div>${leftRows}`;
    right.innerHTML = `<div style="width:${W}px">${header}<div class="relative" style="height:${TASKS.length * ROW}px">${weekend}${bars}${todayLine}</div></div>`;

    left.querySelectorAll('button[data-i]').forEach(b => b.addEventListener('click', () => openEdit(TASKS[b.dataset.i])));
    right.querySelectorAll('[data-i]').forEach(r => r.addEventListener('click', () => openEdit(TASKS[r.dataset.i])));
    if (showToday) right.scrollLeft = Math.max(X(today) - 240, 0);
}

/* ---------- Edit dialog ---------- */
let editUom = '';
function calcEdit() {
    const c = compute(parseFloat(eQty.value) || 0, editUom, parseFloat(eRate.value) || 0, eMults);
    eCalc.textContent = c.text;
    eTotal.textContent = peso(c.total);
}
function openEdit(t) {
    editForm.action = t.updateUrl; delForm.action = t.deleteUrl;
    editName.textContent = t.category + ' — ' + t.name;
    ePs.value = t.ps; ePe.value = t.pe; eAs.value = t.as || ''; eAe.value = t.ae || '';
    ePct.value = t.pct; ePctOut.textContent = t.pct + '%'; eQty.value = t.qty; eRate.value = t.rate; eRem.value = t.remarks || '';
    editUom = t.uom || '';
    eMults.innerHTML = multsOf(t).map((m, i) => multInput(m.uom, i, m.qty)).join('');
    calcEdit();
    editDialog.showModal();
}
ePct.addEventListener('input', () => { ePctOut.textContent = ePct.value + '%'; });
eQty.addEventListener('input', calcEdit);
eMults.addEventListener('input', calcEdit);
eAe.addEventListener('change', () => { if (eAe.value) { ePct.value = 100; ePctOut.textContent = '100%'; if (!eAs.value) eAs.value = ePs.value; } });

/* ---------- Add dialog ---------- */
let addUom = '';
function calcAdd() {
    const c = compute(parseFloat(addQty.value) || 0, addUom, parseFloat(addRate.value) || 0, addMults);
    addCalc.textContent = c.text;
    addTotal.textContent = peso(c.total);
}
function renderCatalog() {
    const q = addSearch.value.trim().toLowerCase();
    const hits = CATALOG.filter(s => !q || (s.label + ' ' + s.category).toLowerCase().includes(q));
    const units = s => [s.uom, ...(EXTRA_UOMS[s.id] || [])].filter(Boolean).join(' × ');
    addList.innerHTML = hits.slice(0, 80).map(s => `<button type="button" data-id="${s.id}" class="block w-full text-left px-3 py-2 hover:bg-hull-50 focus:bg-hull-50 focus:outline-none">
        <span class="block text-[11px] text-slate-500">${esc(s.category)}</span>
        <span class="flex justify-between gap-3"><span>${esc(s.label)}</span><span class="shrink-0 tabular-nums text-slate-600">${s.rate !== null ? peso(s.rate) + (units(s) ? ' / ' + esc(units(s)) : '') : esc(s.note || 'no fixed rate')}</span></span></button>`).join('')
        + (hits.length > 80 ? `<div class="px-3 py-2 text-xs text-slate-500">${hits.length - 80} more… refine your search.</div>` : '')
        + (hits.length === 0 ? '<div class="px-3 py-6 text-center text-slate-500">No matching service. Add it under Services &amp; rates first.</div>' : '');
}
addList.addEventListener('click', e => {
    const b = e.target.closest('button[data-id]'); if (!b) return;
    const s = CATALOG.find(x => x.id == b.dataset.id);
    const extras = EXTRA_UOMS[s.id] || [];
    addServiceId.value = s.id; addPickedLabel.textContent = s.category + ' — ' + s.label;
    addUom = s.uom || '';
    addUomField.value = [s.uom, ...extras].filter(Boolean).join(' × ') || '—'; addRate.value = s.rate ?? '';
    addMults.innerHTML = extras.map((uom, i) => multInput(uom, i, 1)).join('');
    addNote.textContent = s.rate === null ? 'This tariff line has no fixed rate (' + (s.note || 'actual cost') + '). It will be added at ₱0.00. Set a rate under Services & rates first if needed.' : 'Rate is fixed from the tariff. To change it, edit it under Services & rates.';
    if (!addStart.value) { addStart.value = PROJECT.start; addEnd.value = PROJECT.start; }
    addPicked.classList.remove('hidden'); addSubmit.disabled = false;
    calcAdd();
});
addSearch.addEventListener('input', renderCatalog);
addQty.addEventListener('input', calcAdd);
addMults.addEventListener('input', calcAdd);
addStart.addEventListener('change', () => { if (!addEnd.value || addEnd.value < addStart.value) addEnd.value = addStart.value; });
function openAdd() { renderCatalog(); addDialog.showModal(); addSearch.focus(); }

renderGantt();
</script>
@endpush