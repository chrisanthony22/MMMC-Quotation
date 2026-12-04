@extends('layouts.app', ['title' => 'Edit UOM'])
@section('content')
<div class="max-w-md">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Edit UOM: {{ $uom->name }}</h1>
        <a href="{{ route('uoms.index') }}" class="text-sm text-slate-600 hover:underline">Back to UOM list</a>
    </div>

    <form action="{{ route('uoms.update', $uom) }}" method="POST" class="bg-white rounded-lg border border-slate-200 p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">UOM Name *</label>
            <input type="text" name="name" value="{{ old('name', $uom->name) }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('uoms.index') }}" class="h-10 px-4 inline-flex items-center rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Update UOM</button>
        </div>
    </form>
</div>
@endsection