@extends('layouts.app', ['title' => 'Customers'])
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Customers</h1>
    <button onclick="openCus()" class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Add customer</button>
</div>
<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600"><tr>
            <th class="px-4 py-2 font-medium">Customer</th><th class="px-4 py-2 font-medium">Contact</th><th class="px-4 py-2 font-medium">Email / phone</th>
            <th class="px-4 py-2 font-medium text-right">Projects</th><th class="px-4 py-2"></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($customers as $c)
            <tr>
                <td class="px-4 py-2 font-medium">{{ $c->name }}</td>
                <td class="px-4 py-2">{{ $c->contact_person }}</td>
                <td class="px-4 py-2">{{ $c->email }}<div class="text-slate-500">{{ $c->phone }}</div></td>
                <td class="px-4 py-2 text-right"><a class="text-hull-700 underline" href="{{ route('projects.index', ['customer_id' => $c->id]) }}">{{ $c->projects_count }}</a></td>
                <td class="px-4 py-2 text-right whitespace-nowrap">
                    <a class="px-2 py-1 text-hull-700 hover:underline" href="{{ route('projects.create', ['customer_id' => $c->id]) }}">New project</a>
                    <button class="px-2 py-1 text-hull-700 hover:underline"
                        onclick="openCus({{ Js::from($c->only(['id', 'name', 'contact_person', 'email', 'phone', 'address'])) }})">Edit</button>
                    <form class="inline" method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirm('Delete this customer?')">
                        @csrf @method('DELETE')<button class="px-2 py-1 text-red-700 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No customers yet. Add your first customer, then create a project for them.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<dialog id="cusDialog" class="rounded-lg p-0 w-full max-w-md">
    <form id="cusForm" method="POST" class="p-5 space-y-3">
        @csrf <input type="hidden" name="_method" id="cusMethod" value="POST">
        <h2 id="cusTitle" class="font-semibold text-lg">Add customer</h2>
        <label class="block text-sm">Company / owner name<input name="name" id="cusName" required class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <label class="block text-sm">Contact person<input name="contact_person" id="cusContact" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        <div class="grid grid-cols-2 gap-3">
            <label class="block text-sm">Email<input type="email" name="email" id="cusEmail" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
            <label class="block text-sm">Phone<input name="phone" id="cusPhone" class="mt-1 w-full h-10 rounded-md border border-slate-300 px-3"></label>
        </div>
        <label class="block text-sm">Address<textarea name="address" id="cusAddr" rows="2" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2"></textarea></label>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="cusDialog.close()" class="h-10 px-4 rounded-md border border-slate-300 text-sm">Cancel</button>
            <button class="h-10 px-4 rounded-md bg-hull-800 text-white text-sm font-medium">Save customer</button>
        </div>
    </form>
</dialog>
@endsection
@push('scripts')
<script>
function openCus(c) {
    cusForm.action = c ? '{{ url('customers') }}/' + c.id : '{{ route('customers.store') }}';
    cusMethod.value = c ? 'PATCH' : 'POST';
    cusTitle.textContent = c ? 'Edit customer' : 'Add customer';
    cusName.value = c ? c.name : ''; cusContact.value = c ? (c.contact_person || '') : '';
    cusEmail.value = c ? (c.email || '') : ''; cusPhone.value = c ? (c.phone || '') : ''; cusAddr.value = c ? (c.address || '') : '';
    cusDialog.showModal();
}
</script>
@endpush