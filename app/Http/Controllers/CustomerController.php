<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index', ['customers' => Customer::withCount('projects')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Customer::create($this->validated($request));

        return back()->with('status', 'Customer added.');
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->validated($request));

        return back()->with('status', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->projects()->exists()) {
            return back()->withErrors(['delete' => 'This customer has projects and cannot be deleted.']);
        }
        $customer->delete();

        return back()->with('status', 'Customer deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email'          => ['nullable', 'email', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'address'        => ['nullable', 'string'],
        ]);
    }
}
