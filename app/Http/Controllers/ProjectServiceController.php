<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectService;
use App\Models\Service;
use Illuminate\Http\Request;

class ProjectServiceController extends Controller
{
    /** Add a tariff service to a project (rate is copied from the master list, but can be overridden). */
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'service_id'    => ['required', 'exists:services,id'],
            'qty'           => ['required', 'numeric', 'min:0'],
            'rate'          => ['nullable', 'numeric', 'min:0'],
            'planned_start' => ['required', 'date'],
            'planned_end'   => ['required', 'date', 'after_or_equal:planned_start'],
        ]);

        $service = Service::with('category')->findOrFail($data['service_id']);

        $project->services()->create([
            'service_id'    => $service->id,
            'category_name' => $service->category->name,
            'description'   => $service->label,
            'uom'           => $service->uom,
            'qty'           => $data['qty'],
            'rate'          => $data['rate'] ?? $service->rate ?? 0,
            'planned_start' => $data['planned_start'],
            'planned_end'   => $data['planned_end'],
            'sort_order'    => ($project->services()->max('sort_order') ?? 0) + 10,
        ]);

        return back()->with('status', 'Service added to the project.');
    }

    /** Update planning (baseline) and actual progress of one service line. */
    public function update(Request $request, ProjectService $projectService)
    {
        $data = $request->validate([
            'qty'              => ['required', 'numeric', 'min:0'],
            'rate'             => ['required', 'numeric', 'min:0'],
            'planned_start'    => ['required', 'date'],
            'planned_end'      => ['required', 'date', 'after_or_equal:planned_start'],
            'actual_start'     => ['nullable', 'date'],
            'actual_end'       => ['nullable', 'date', 'after_or_equal:actual_start'],
            'percent_complete' => ['required', 'integer', 'between:0,100'],
            'remarks'          => ['nullable', 'string'],
        ]);

        // Keep dates and progress consistent
        if ($data['percent_complete'] >= 100 && empty($data['actual_end'])) {
            $data['actual_end'] = now()->toDateString();
        }
        if (! empty($data['actual_end'])) {
            $data['percent_complete'] = 100;
        }
        if (($data['percent_complete'] > 0 || ! empty($data['actual_end'])) && empty($data['actual_start'])) {
            $data['actual_start'] = now()->toDateString();
        }

        $projectService->update($data);

        return back()->with('status', 'Progress saved.');
    }

    public function destroy(ProjectService $projectService)
    {
        $projectService->delete();

        return back()->with('status', 'Service removed from the project.');
    }
}
