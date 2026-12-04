@extends('layouts.app', ['title' => 'Categories'])
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Service categories</h1>
    <button onclick="openCat()" class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Add category</button>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600"><tr>
            <th class="px-4 py-2 font-medium">Category</th><th class="px-4 py-2 font-medium">Note</th>
            <th class="px-4 py-2 font-medium text-right">Services</th><th class="px-4 py-2 font-medium text-right">Order</th><th class="px-4 py-2"></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        @foreach ($categories as $c)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $c->name }}</td>
                <td class="px-4 py-2 text-slate-500 max-w-md truncate" title="{{ $c->note }}">{{ $c->note }}</td>
                <td class="px-4 py-2 text-right tabular-nums"><a class="text-hull-700 underline" href="{{ route('services.index', ['category_id' => $c->id]) }}">{{ $c->services_count }}</a></td>
                <td class="px-4 py-2 text-right tabular-nums">{{ $c->sort_order }}</td>
                <td class="px-4 py-2 text-right whitespace-nowrap">
                    <button class="px-2 py-1 text-hull-700 hover:underline"
                            onclick="openCat({{ Js::from(['id' => $c->id, 'name' => $c->name, 'note' => $c->note, 'sort_order' => $c->sort_order]) }})">Edit</button>
                    <form class="inline" method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Delete this category?')">
                        @csrf @method('DELETE')<button class="px-2 py-1 text-red-700 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<dialog id="catDialog" class="rounded-lg p-0 w-full max-w-md">
    <form id="catForm" method="POST" class="p-5 space-y-3">
        @csrf <input type="hidden" name="_method" id="catMethod" value="POST">
        <h2 id="catTitle" class="font-semibold text-lg">Add category</h2>
        <label class="block text-sm">Name<input name="name" id="catName" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <label class="block text-sm">Note<textarea name="note" id="catNote" rows="3" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"></textarea></label>
        <label class="block text-sm">Sort order<input type="number" min="0" name="sort_order" id="catOrder" value="0" class="mt-1 w-28 h-10 rounded-md border border-slate-300 px-3"></label>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="catDialog.close()" class="h-10 px-4 rounded-md border border-slate-300 text-sm">Cancel</button>
            <button class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">Save category</button>
        </div>
    </form>
</dialog>
@endsection
@push('scripts')
<script>
function openCat(c) {
    catForm.action = c ? '{{ url('categories') }}/' + c.id : '{{ route('categories.store') }}';
    catMethod.value = c ? 'PATCH' : 'POST';
    catTitle.textContent = c ? 'Edit category' : 'Add category';
    catName.value = c ? c.name : ''; catNote.value = c ? (c.note || '') : ''; catOrder.value = c ? c.sort_order : 0;
    catDialog.showModal();
}
</script>
@endpush