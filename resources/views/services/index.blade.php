@extends('layouts.app', ['title' => 'Services & rates'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Services &amp; rates <span class="text-sm font-normal text-slate-500">({{ $services->total() }})</span></h1>
    <button onclick="openSvc()" class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Add service</button>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="Search description…" class="h-10 w-72 rounded-md border border-slate-300 px-3 text-sm">
    <select name="category_id" class="h-10 rounded-md border border-slate-300 px-3 text-sm max-w-xs">
        <option value="">All categories</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="h-10 px-4 rounded-md border border-slate-300 bg-white text-sm">Filter</button>
</form>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600"><tr>
            <th class="px-4 py-2 font-medium">Category</th><th class="px-4 py-2 font-medium">Service</th>
            <th class="px-4 py-2 font-medium">UOM</th><th class="px-4 py-2 font-medium text-right">Rate (₱)</th><th class="px-4 py-2"></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($services as $s)
            <tr class="{{ $s->is_active ? '' : 'opacity-50' }}">
                <td class="px-4 py-2 text-slate-500 w-64">{{ $s->category->name }}</td>
                <td class="px-4 py-2">
                    @if ($s->sub_category)<div class="text-xs text-slate-500">{{ $s->sub_category }}</div>@endif
                    {{ $s->description }}
                </td>
                <td class="px-4 py-2 whitespace-nowrap">{{ collect([$s->uom])->merge($s->extra_uoms ?? [])->filter()->implode(' × ') }}</td>
                <td class="px-4 py-2 text-right tabular-nums whitespace-nowrap">
                    @if (! is_null($s->rate)){{ number_format($s->rate, 2) }}@else<span class="text-slate-500">{{ $s->rate_note ?: 'No fixed rate' }}</span>@endif
                </td>
                <td class="px-4 py-2 text-right whitespace-nowrap">
                    <button class="px-2 py-1 text-hull-700 hover:underline"
                        onclick="openSvc({{ Js::from(['id' => $s->id, 'category_id' => $s->category_id, 'sub_category' => $s->sub_category, 'description' => $s->description, 'uom' => $s->uom, 'extra_uoms' => $s->extra_uoms ?? [], 'rate' => $s->rate, 'rate_note' => $s->rate_note, 'is_active' => $s->is_active]) }})">Edit</button>
                    <form class="inline" method="POST" action="{{ route('services.destroy', $s) }}" onsubmit="return confirm('Delete this service? Existing projects keep their copy.')">
                        @csrf @method('DELETE')<button class="px-2 py-1 text-red-700 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No services match. Run <code>php artisan db:seed</code> to import the tariff, or add one.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $services->links() }}</div>

<dialog id="svcDialog" class="rounded-lg p-0 w-full max-w-lg">
    <form id="svcForm" method="POST" class="p-5 space-y-3">
        @csrf <input type="hidden" name="_method" id="svcMethod" value="POST">
        <h2 id="svcTitle" class="font-semibold text-lg">Add service</h2>
        <label class="block text-sm">Category
            <select name="category_id" id="svcCat" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3">
                @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select></label>
        <label class="block text-sm">Sub-category / group <span class="text-slate-400">(optional)</span><input name="sub_category" id="svcSub" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <label class="block text-sm">Description<textarea name="description" id="svcDesc" rows="2" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"></textarea></label>

        <div class="text-sm">
            <div class="mb-1">UOM</div>
            <div id="svcUoms" class="space-y-2"></div>
            <button type="button" onclick="addUomRow()" class="mt-2 text-hull-700 hover:underline">＋ Add another UOM</button>
        </div>

        <label class="block text-sm">Rate (₱)<input name="rate" id="svcRate" type="number" step="0.01" min="0" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <label class="block text-sm">Rate note <span class="text-slate-400">(when there is no fixed rate)</span><input name="rate_note" id="svcNote" placeholder="e.g. Actual cost, +50% on above" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" id="svcActive" value="1" checked> Available when creating projects</label>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="svcDialog.close()" class="h-10 px-4 rounded-md border border-slate-300 text-sm">Cancel</button>
            <button class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">Save service</button>
        </div>
    </form>
</dialog>
@endsection
@push('scripts')
<script>
const uomList = @json($uoms->pluck('name'));

// first row is "uom", the rest are "extra_uoms[]"
function addUomRow(value = '', isMain = false) {
    const row = document.createElement('div');
    row.className = 'flex gap-2';

    const select = document.createElement('select');
    select.name = isMain ? 'uom' : 'extra_uoms[]';
    select.className = 'uom-select flex-1 min-w-0 h-10 rounded-md border border-slate-300 px-3';
    select.add(new Option('— select UOM —', ''));
    uomList.forEach(name => select.add(new Option(name, name)));
    if (value && !uomList.includes(value)) select.add(new Option(value, value)); // keep old values
    select.value = value;
    row.append(select, rowButton('＋', 'Create a new UOM', () => createUom(select)));

    if (!isMain) row.append(rowButton('✕', 'Remove', () => row.remove()));

    svcUoms.append(row);
}

function rowButton(text, title, onClick) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = text;
    button.title = title;
    button.className = 'w-10 h-10 rounded-md border border-slate-300';
    button.onclick = onClick;
    return button;
}

async function createUom(target) {
    const name = prompt('New UOM (e.g. Day, Hr, LM):')?.trim();
    if (!name) return;

    try {
        const response = await fetch(@json(route('uoms.store')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
            body: JSON.stringify({ name }),
        });
        const data = await response.json();
        if (!response.ok) return alert(data.message || 'Could not add the UOM.');

        uomList.push(data.name);
        svcUoms.querySelectorAll('.uom-select').forEach(s => s.add(new Option(data.name, data.name)));
        target.value = data.name;
    } catch (error) {
        alert('Could not add the UOM. Refresh the page and try again.');
    }
}

function openSvc(s) {
    svcForm.action = s ? '{{ url('services') }}/' + s.id : '{{ route('services.store') }}';
    svcMethod.value = s ? 'PATCH' : 'POST';
    svcTitle.textContent = s ? 'Edit service' : 'Add service';
    svcCat.value = s ? s.category_id : svcCat.options[0].value;
    svcSub.value = s ? (s.sub_category || '') : ''; svcDesc.value = s ? s.description : '';
    svcRate.value = s && s.rate !== null ? s.rate : ''; svcNote.value = s ? (s.rate_note || '') : '';
    svcActive.checked = s ? s.is_active : true;

    svcUoms.replaceChildren();
    addUomRow(s?.uom || '', true);
    (s?.extra_uoms || []).forEach(u => addUomRow(u));

    svcDialog.showModal();
}
</script>
@endpush