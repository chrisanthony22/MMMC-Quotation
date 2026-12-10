<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectServiceController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $units = Service::find($request->service_id)?->extra_uoms ?? [];

        $rules = [
            'service_id'    => ['required', Rule::exists('services', 'id')->where('is_active', true)],
            'qty'           => ['required', 'numeric', 'min:0'],
            'planned_start' => ['required', 'date'],
            'planned_end'   => ['required', 'date', 'after_or_equal:planned_start'],
        ];
        foreach ($units as $i => $unit) {
            $rules["multipliers.$i"] = ['required', 'numeric', 'min:0'];
        }
        $data = $request->validate($rules);

        $service = Service::with('category')->findOrFail($data['service_id']);

        $project->services()->create([
            'service_id'    => $service->id,
            'category_name' => $service->category->name,
            'description'   => $service->label,
            'uom'           => $service->uom,
            'qty'           => $data['qty'],
            'multipliers'   => collect($units)->map(fn ($unit, $i) => ['uom' => $unit, 'qty' => (float) $data['multipliers'][$i]])->all(),
            'rate'          => $service->rate ?? 0,
            'planned_start' => $data['planned_start'],
            'planned_end'   => $data['planned_end'],
            'sort_order'    => ($project->services()->max('sort_order') ?? 0) + 10,
        ]);

        return back()->with('status', 'Service added to the project.');
    }

    public function update(Request $request, ProjectService $projectService)
    {
        $lines = $projectService->multipliers ?? [];

        $rules = [
            'qty'              => ['required', 'numeric', 'min:0'],
            'planned_start'    => ['required', 'date'],
            'planned_end'      => ['required', 'date', 'after_or_equal:planned_start'],
            'actual_start'     => ['nullable', 'date'],
            'actual_end'       => ['nullable', 'date', 'after_or_equal:actual_start'],
            'percent_complete' => ['required', 'integer', 'between:0,100'],
            'remarks'          => ['nullable', 'string'],
        ];
        foreach ($lines as $i => $line) {
            $rules["multipliers.$i"] = ['required', 'numeric', 'min:0'];
        }
        $data = $request->validate($rules);

        foreach ($lines as $i => $line) {
            $lines[$i]['qty'] = (float) $data['multipliers'][$i];
        }
        $data['multipliers'] = $lines;

        if ($data['percent_complete'] >= 100 && empty($data['actual_end'])) {
            $data['actual_end'] = now()->toDateString();
        }
        if (! empty($data['actual_end'])) {
            $data['percent_complete'] = 100;
        }
        if ($data['percent_complete'] > 0 && empty($data['actual_start'])) {
            $data['actual_start'] = $data['actual_end'] ?? now()->toDateString();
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