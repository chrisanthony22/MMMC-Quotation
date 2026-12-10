<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Uom;
use Illuminate\Http\Request;

class UomController extends Controller
{
    public function index()
    {
        $uoms = Uom::orderBy('name')->get();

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
        $used = Service::all()->contains(
            fn ($s) => $s->uom === $uom->name || in_array($uom->name, $s->extra_uoms ?? [])
        );

        if ($used) {
            return back()->with('status', 'UOM is used by a service and cannot be deleted.');
        }

        $uom->delete();

        return redirect()->route('uoms.index')->with('status', 'UOM deleted.');
    }
}