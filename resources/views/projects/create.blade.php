@extends('layouts.app', ['title' => isset($project) ? 'Edit project' : 'New project'])
@section('content')
@php $p = $project ?? null; @endphp
<div class="max-w-2xl">
    <h1 class="text-xl font-semibold mb-4">{{ $p ? 'Edit project' : 'New project' }}</h1>
    <form method="POST" action="{{ $p ? route('projects.update', $p) : route('projects.store') }}" class="bg-white rounded-lg border border-slate-200 p-5 space-y-4">
        @csrf @if ($p) @method('PUT') @endif
        <label class="block text-sm">Customer
            <select name="customer_id" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3">
                <option value="">Select customer…</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $customerId) == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
            @if ($customers->isEmpty())<span class="text-xs text-red-700">Add a customer first under Customers.</span>@endif
        </label>
        <label class="block text-sm">Project name
            <input name="name" required value="{{ old('name', $p?->name) }}" placeholder="e.g. 2027 annual drydocking" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <div class="grid grid-cols-3 gap-3">
            <label class="block text-sm col-span-2">Vessel name
                <input name="vessel_name" required value="{{ old('vessel_name', $p?->vessel_name) }}" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">LOA (m)
                <input name="vessel_loa" type="number" step="0.01" min="0" value="{{ old('vessel_loa', $p?->vessel_loa) }}" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <label class="block text-sm">Planned start
                <input name="planned_start" type="date" required value="{{ old('planned_start', $p?->planned_start?->toDateString()) }}" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Planned finish
                <input name="planned_end" type="date" required value="{{ old('planned_end', $p?->planned_end?->toDateString()) }}" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Status
                <select name="status" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3">
                    @foreach (\App\Models\Project::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $p?->status ?? 'planned') === $k)>{{ $v }}</option>@endforeach
                </select></label>
        </div>
        <label class="block text-sm">Notes<textarea name="notes" rows="3" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('notes', $p?->notes) }}</textarea></label>
        <div class="flex justify-end gap-2">
            <a href="{{ $p ? route('projects.show', $p) : route('projects.index') }}" class="h-10 px-4 inline-flex items-center rounded-md border border-slate-300 text-sm">Cancel</a>
            <button class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">{{ $p ? 'Save project' : 'Create project' }}</button>
        </div>
    </form>
</div>
@endsection
