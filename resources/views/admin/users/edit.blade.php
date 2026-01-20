@extends('admin.layout')

@section('content')

    <div class="max-w-3xl mx-auto space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Edit User</h1>
            <p class="text-sm text-slate-500">Update user details & assign roles</p>
        </div>

        {{-- FORM --}}
        <form method="POST"
              action="{{ route('admin.users.update', $user->id) }}"
              class="bg-white rounded-xl shadow p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- NAME --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                    <span class="text-xs text-slate-400">(leave blank to keep unchanged)</span>
                </label>
                <input type="password"
                       name="password"
                       class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- ROLES --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Assign Roles</label>

                <div class="grid grid-cols-2 gap-3">
                    <label class="block font-medium mb-1">Role</label>

                    <select name="role" class="w-full border rounded px-3 py-2">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}"
                                {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ',$role->name)) }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 rounded-lg border text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white shadow">
                    💾 Update User
                </button>
            </div>

        </form>
    </div>

@endsection
