@extends('admin.layout')
@section('content')
    <h1 class="text-xl font-bold mb-4">Create User</h1>
    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white p-6 rounded shadow max-w-lg">@csrf
        <input name="name" placeholder="Name" class="w-full border p-2 mb-3 rounded" required>
        <input name="email" placeholder="Email" class="w-full border p-2 mb-3 rounded" required>
        <input name="mobile" placeholder="Mobile" class="w-full border p-2 mb-3 rounded">
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-3 rounded" required>
        <select name="role" class="border p-2 w-full mb-4">
            @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
            @endforeach
        </select>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
    </form>
@endsection
