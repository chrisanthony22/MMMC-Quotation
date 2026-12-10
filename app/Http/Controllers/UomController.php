<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Uom;
use Illuminate\Http\Request;

class UomController extends Controller
{
    public function index()
    {
        $usage = $this->usage();

        $uoms = Uom::orderBy('name')->get()->each(
            fn ($uom) => $uom->used_count = $usage[mb_strtolower($uom->name)] ?? 0
        );

        return view('uoms.index', compact('uoms'));
    }

    public function create()
    {
        return view('uoms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:50|unique:uoms,name']);

        $uom = Uom::create($validated);

        if ($request->expectsJson()) {
            return response()->json($uom, 201);
        }

        return redirect()->route('uoms.index')->with('status', 'UOM added.');
    }

    public function edit(Uom $uom)
    {
        return view('uoms.edit', compact('uom'));
    }

    public function update(Request $request, Uom $uom)
    {
        $validated = $request->validate(['name' => 'required|string|max:50|unique:uoms,name,' . $uom->id]);

        $old = $uom->name;
        $uom->update($validated);

        Service::where('uom', $old)->update(['uom' => $uom->name]);
        Service::whereNotNull('extra_uoms')->get()->each(fn ($s) => $s->update([
            'extra_uoms' => array_map(fn ($u) => $u === $old ? $uom->name : $u, $s->extra_uoms),
        ]));

        return redirect()->route('uoms.index')->with('status', 'UOM updated.');
    }

    public function destroy(Uom $uom)
    {
        $count = $this->usage()[mb_strtolower($uom->name)] ?? 0;

        if ($count > 0) {
            return redirect()->route('uoms.index')
                ->with('status', "Cannot delete {$uom->name}: used by {$count} service(s).");
        }

        $uom->delete();

        return redirect()->route('uoms.index')->with('status', 'UOM deleted.');
    }

    /** Number of services using each UOM (first or extra), keyed by lowercase name. */
    private function usage(): array
    {
        return Service::get(['id', 'uom', 'extra_uoms'])
            ->flatMap(fn ($s) => collect([$s->uom])
                ->merge($s->extra_uoms ?? [])
                ->filter()
                ->map(fn ($name) => mb_strtolower($name))
                ->unique())
            ->countBy()
            ->all();
    }
}