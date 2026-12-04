<?php

namespace App\Http\Controllers;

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
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:uoms,name',
        ]);

        Uom::create($validated);

        return redirect()->route('uoms.index')->with('status', 'UOM added.');
    }

    public function edit(Uom $uom)
    {
        return view('uoms.edit', compact('uom'));
    }

    public function update(Request $request, Uom $uom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:uoms,name,' . $uom->id,
        ]);

        $uom->update($validated);

        return redirect()->route('uoms.index')->with('status', 'UOM updated.');
    }

    public function destroy(Uom $uom)
    {
        $uom->delete();

        return redirect()->route('uoms.index')->with('status', 'UOM deleted.');
    }
}