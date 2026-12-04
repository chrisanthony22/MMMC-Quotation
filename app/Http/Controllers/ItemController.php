<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Uom;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::query()
            ->when($request->search, fn($q, $search) => $q->where(function ($sub) use ($search) {
                $sub->where('itemname', 'like', "%{$search}%")
                    ->orWhere('itemcode', 'like', "%{$search}%");
            }))
            ->orderBy('itemname')
            ->get();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        $uoms = Uom::orderBy('name')->get();
        return view('items.create', compact('uoms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'itemcode' => 'required|string|max:50|unique:items,itemcode',
            'itemname' => 'required|string|max:255',
            'uom' => 'required|string|max:50|exists:uoms,name',
            'unitprice' => 'required|numeric|min:0',
            'sellingprice' => 'required|numeric|min:0',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')->with('status', 'Item added to masterlist.');
    }

    public function edit(Item $item)
    {
        $uoms = Uom::orderBy('name')->get();
        return view('items.edit', compact('item', 'uoms'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'itemcode' => 'required|string|max:50|unique:items,itemcode,' . $item->id,
            'itemname' => 'required|string|max:255',
            'uom' => 'required|string|max:50|exists:uoms,name',
            'unitprice' => 'required|numeric|min:0',
            'sellingprice' => 'required|numeric|min:0',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('status', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('status', 'Item deleted.');
    }
}