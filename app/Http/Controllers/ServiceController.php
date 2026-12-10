<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\Uom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = '%' . $request->q . '%';
                $query->where(fn ($w) => $w->where('description', 'like', $q)->orWhere('sub_category', 'like', $q));
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->orderBy('category_id')->orderBy('id')
            ->paginate(40)->withQueryString();

        return view('services.index', [
            'services'   => $services,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'uoms'       => Uom::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return back()->with('status', 'Service added to the master list.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return back()->with('status', 'Service updated. Existing projects keep their original rate.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return back()->with('status', 'Service deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'sub_category' => ['nullable', 'string', 'max:255'],
            'description'  => ['required', 'string'],
            'uom'          => ['nullable', Rule::exists('uoms', 'name')],
            'extra_uoms'   => ['nullable', 'array'],
            'extra_uoms.*' => ['nullable', Rule::exists('uoms', 'name')],
            'rate'         => ['nullable', 'numeric', 'min:0'],
            'rate_note'    => ['nullable', 'string', 'max:255'],
        ]);
        $data['extra_uoms'] = array_values(array_filter($data['extra_uoms'] ?? []));
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}