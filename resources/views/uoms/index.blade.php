@extends('layouts.app', ['title' => 'Units of Measure'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4 max-w-xl">
    <h1 class="text-xl font-semibold">Units of Measure (UOM)</h1>
    <a href="{{ route('uoms.create') }}" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">New UOM</a>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto max-w-xl">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600">
            <tr>
                <th class="px-4 py-2 font-medium">UOM Name</th>
                <th class="px-4 py-2 font-medium text-right">Used by</th>
                <th class="px-4 py-2 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($uoms as $uom)
            <tr class="hover:bg-hull-50">
                <td class="px-4 py-2 font-medium">{{ $uom->name }}</td>
                <td class="px-4 py-2 text-right text-slate-500">{{ $uom->used_count }} service(s)</td>
                <td class="px-4 py-2 text-right whitespace-nowrap space-x-3">
                    <a href="{{ route('uoms.edit', $uom) }}" class="text-hull-700 hover:underline font-medium">Edit</a>
                    @if ($uom->used_count === 0)
                        <form action="{{ route('uoms.destroy', $uom) }}" method="POST" class="inline" onsubmit="return confirm({{ Js::from('Delete ' . $uom->name . '?') }})">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                        </form>
                    @else
                        <span class="text-slate-400 cursor-not-allowed" title="Remove it from the services first">Delete</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-slate-500">No UOMs yet. Add units like pcs, kg, or m first.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection