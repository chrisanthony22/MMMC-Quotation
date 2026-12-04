@extends('layouts.app', ['title' => 'Projects'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Projects</h1>
    <div class="flex gap-2">
        <form method="GET">
            <select name="customer_id" onchange="this.form.submit()" class="h-10 rounded-md border border-slate-300 bg-white px-3 text-sm">
                <option value="">All customers</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(request('customer_id') == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </form>
        <a href="{{ route('projects.create') }}" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">New project</a>
    </div>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600"><tr>
            <th class="px-4 py-2 font-medium">Project</th><th class="px-4 py-2 font-medium">Customer</th><th class="px-4 py-2 font-medium">Vessel</th>
            <th class="px-4 py-2 font-medium">Planned dates</th><th class="px-4 py-2 font-medium text-right">Services</th><th class="px-4 py-2 font-medium">Status</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($projects as $p)
            <tr class="hover:bg-hull-50">
                <td class="px-4 py-2 font-medium"><a class="text-hull-700 hover:underline" href="{{ route('projects.show', $p) }}">{{ $p->name }}</a></td>
                <td class="px-4 py-2">{{ $p->customer->name }}</td>
                <td class="px-4 py-2">{{ $p->vessel_name }}@if ($p->vessel_loa)<span class="text-slate-500"> · {{ rtrim(rtrim($p->vessel_loa, '0'), '.') }} m</span>@endif</td>
                <td class="px-4 py-2 whitespace-nowrap">{{ $p->planned_start->format('M j, Y') }} – {{ $p->planned_end->format('M j, Y') }}</td>
                <td class="px-4 py-2 text-right tabular-nums">{{ $p->services_count }}</td>
                <td class="px-4 py-2">{{ \App\Models\Project::STATUSES[$p->status] ?? $p->status }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No projects yet. Create one for a customer, then add services to see its Gantt chart.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
