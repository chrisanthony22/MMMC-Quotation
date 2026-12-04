<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('customer')->withCount('services')
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->customer_id))
            ->latest('planned_start')->get();

        return view('projects.index', [
            'projects'  => $projects,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('projects.create', [
            'customers'  => Customer::orderBy('name')->get(),
            'customerId' => $request->query('customer_id'),
        ]);
    }

    public function store(Request $request)
    {
        $project = Project::create($this->validated($request));

        return redirect()->route('projects.show', $project)->with('status', 'Project created. Now add the services for this job.');
    }

    public function show(Project $project)
    {
        $project->load('customer', 'services');

        $tasks = $project->services->map(fn ($s) => [
            'id'        => $s->id,
            'category'  => $s->category_name,
            'name'      => $s->description,
            'qty'       => $s->qty,
            'uom'       => $s->uom,
            'rate'      => $s->rate,
            'total'     => $s->total,
            'ps'        => $s->planned_start->toDateString(),
            'pe'        => $s->planned_end->toDateString(),
            'as'        => $s->actual_start?->toDateString(),
            'ae'        => $s->actual_end?->toDateString(),
            'pct'       => $s->percent_complete,
            'remarks'   => $s->remarks,
            'updateUrl' => route('project-services.update', $s),
            'deleteUrl' => route('project-services.destroy', $s),
        ])->values();

        // Tariff catalogue for the "Add services" picker (active services only)
        $catalog = Service::with('category:id,name')->where('is_active', true)
            ->orderBy('category_id')->orderBy('id')->get()
            ->map(fn ($s) => [
                'id'       => $s->id,
                'category' => $s->category->name,
                'label'    => $s->label,
                'uom'      => $s->uom,
                'rate'     => $s->rate,
                'note'     => $s->rate_note,
            ])->values();

        return view('projects.show', [
            'project' => $project,
            'tasks'   => $tasks,
            'catalog' => $catalog,
        ]);
    }

    public function edit(Project $project)
    {
        return view('projects.create', [
            'project'    => $project,
            'customers'  => Customer::orderBy('name')->get(),
            'customerId' => $project->customer_id,
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)->with('status', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Project deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'customer_id'   => ['required', 'exists:customers,id'],
            'name'          => ['required', 'string', 'max:255'],
            'vessel_name'   => ['required', 'string', 'max:255'],
            'vessel_loa'    => ['nullable', 'numeric', 'min:0'],
            'planned_start' => ['required', 'date'],
            'planned_end'   => ['required', 'date', 'after_or_equal:planned_start'],
            'status'        => ['required', 'in:' . implode(',', array_keys(Project::STATUSES))],
            'notes'         => ['nullable', 'string'],
        ]);
    }
}
