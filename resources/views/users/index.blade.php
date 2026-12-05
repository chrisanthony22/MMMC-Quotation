@extends('layouts.app', ['title' => 'Users'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4 max-w-4xl">
    <h1 class="text-xl font-semibold">Users</h1>
    <a href="{{ route('users.create') }}" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">New user</a>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-x-auto max-w-4xl">
    <table class="w-full text-sm">
        <thead class="bg-hull-100 text-left text-slate-600">
            <tr>
                <th class="px-4 py-2 font-medium">Name</th>
                <th class="px-4 py-2 font-medium">Email</th>
                <th class="px-4 py-2 font-medium">Created</th>
                <th class="px-4 py-2 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($users as $user)
            <tr class="hover:bg-hull-50">
                <td class="px-4 py-2 font-medium">
                    {{ $user->name }}
                    @if ($user->id === auth()->id())
                        <span class="ml-1.5 rounded-full bg-hull-100 px-2 py-0.5 text-xs text-hull-800">You</span>
                    @endif
                </td>
                <td class="px-4 py-2 text-slate-600">{{ $user->email }}</td>
                <td class="px-4 py-2 text-slate-500">{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                <td class="px-4 py-2 text-right whitespace-nowrap space-x-3">
                    <a href="{{ route('users.edit', $user) }}" class="text-hull-700 hover:underline font-medium">Edit</a>
                    @if ($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete user {{ addslashes($user->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-medium">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-4 py-8 text-center text-slate-500">No users found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection