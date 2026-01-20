@extends('admin.layout')

@section('content')

    <div class="max-w-xl mx-auto space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Edit Permission</h1>
            <p class="text-sm text-slate-500">
                Update system permission name
            </p>
        </div>

        {{-- FORM CARD --}}
        <div class="bg-white rounded-xl shadow p-6">

            <form method="POST"
                  action="{{ route('admin.permissions.update', $permission->id) }}"
                  class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Permission Name --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Permission Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $permission->name) }}"
                           class="w-full border rounded-lg px-4 py-2
                              focus:ring focus:ring-indigo-200
                              focus:border-indigo-500"
                           placeholder="example: edit_users">

                    @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Guard --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Guard
                    </label>

                    <input type="text"
                           disabled
                           value="{{ $permission->guard_name }}"
                           class="w-full bg-slate-100 border rounded-lg px-4 py-2 text-slate-600">
                </div>

                {{-- ACTIONS --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.permissions.index') }}"
                       class="px-4 py-2 rounded-lg border text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white shadow">
                        💾 Update Permission
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
