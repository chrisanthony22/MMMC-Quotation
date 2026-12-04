@extends('layouts.app', ['title' => 'Item Masterlist'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Item Masterlist</h1>
    <div class="flex gap-2">
        <form method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or name..." class="h-10 rounded-md border border-slate-300 bg-white px-3 text-sm">
        </form>
        <a href="{{ route('items.create') }}" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">New item</a>
    </div>
</div>

@if (session('success'))
    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600">
            <tr>
                <th class="px-4 py-2 font-medium">Item Code</th>
                <th class="px-4 py-2 font-medium">Item Name</th>
                <th class="px-4 py-2 font-medium">UOM</th>
                <th class="px-4 py-2 font-medium text-right">Unit Price</th>
                <th class="px-4 py-2 font-medium text-right">Selling Price</th>
                <th class="px-4 py-2 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($items as $item)
            <tr class="hover:bg-hull-50">
                <td class="px-4 py-2 font-mono text-xs text-slate-600">{{ $item->itemcode }}</td>
                <td class="px-4 py-2 font-medium">{{ $item->itemname }}</td>
                <td class="px-4 py-2">{{ $item->uom }}</td>
                <td class="px-4 py-2 text-right tabular-nums">{{ number_format($item->unitprice, 2) }}</td>
                <td class="px-4 py-2 text-right tabular-nums font-medium">{{ number_format($item->sellingprice, 2) }}</td>
                <td class="px-4 py-2 text-right whitespace-nowrap space-x-3">
                    <a href="{{ route('items.edit', $item) }}" class="text-hull-700 hover:underline font-medium">Edit</a>
                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete {{ addslashes($item->itemname) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-slate-500">No items yet. Click "New item" to add one to the masterlist.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection