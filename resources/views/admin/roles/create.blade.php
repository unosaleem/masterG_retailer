@extends('admin.layout')

@section('content')
    <h1>Create Role</h1>

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <input name="name" placeholder="Role Name" class="border p-2 w-full mb-4">

        <h3 class="font-bold mb-2">Permissions</h3>

        @foreach($permissions as $permission)
            <label class="block">
                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}">
                {{ $permission->name }}
            </label>
        @endforeach

        <button class="bg-green-600 text-white px-4 py-2 mt-4">Save</button>
    </form>
@endsection
