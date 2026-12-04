@extends('layouts.app', ['title' => 'New User'])
@section('content')
<div class="max-w-lg">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">New User</h1>
        <a href="{{ route('users.index') }}" class="text-sm text-slate-600 hover:underline">Back to users</a>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="bg-white rounded-lg border border-slate-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password *</label>
            <input type="password" name="password" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password *</label>
            <input type="password" name="password_confirmation" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('users.index') }}" class="h-10 px-4 inline-flex items-center rounded-md border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="h-10 px-4 inline-flex items-center rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">Create user</button>
        </div>
    </form>
</div>
@endsection