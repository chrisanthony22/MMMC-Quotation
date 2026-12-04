@extends('layouts.app', ['title' => 'New UOM'])
@section('content')
<div class="max-w-md">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">New UOM</h1>
        <a href="{{ route('uoms.index') }}" class="text-sm text-slate-600 hover:underline">Back to UOM list</a>
    </div>

    <form action="{{ route('uoms.store') }}" method="POST" class="bg-white rounded-lg border border-slate-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">UOM Name * <span class="text-xs font-normal text-slate-500">(e.g. pcs, kg, m, box)</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('uoms.index') }}" class="h-10 px-4 inline-flex items-center rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Save UOM</button>
        </div>
    </form>
</div>
@endsection