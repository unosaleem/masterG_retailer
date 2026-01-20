@extends('admin.layout')

@section('content')

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Edit Role</h1>
            <p class="text-sm text-slate-500">
                Update role name and manage permissions
            </p>
        </div>

        {{-- FORM --}}
        <form method="POST"
              action="{{ route('admin.roles.update', $role->id) }}"
              class="bg-white rounded-xl shadow p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- ROLE NAME --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Role Name
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $role->name) }}"
                       class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- PERMISSIONS --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Assign Permissions
                </label>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-2 p-3 border rounded-lg hover:bg-slate-50 cursor-pointer">
                            <input type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->name }}"
                                   {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                   class="rounded text-indigo-600">

                            <span class="text-slate-700 text-sm">
                            {{ ucfirst(str_replace('_',' ', $permission->name)) }}
                        </span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.roles.index') }}"
                   class="px-4 py-2 rounded-lg border text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white shadow">
                    💾 Update Role
                </button>
            </div>

        </form>

    </div>

@endsection
