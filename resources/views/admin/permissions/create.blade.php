@extends('admin.layout')

@section('content')

    <div class="max-w-xl mx-auto space-y-6">

        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Add Permission</h1>
            <p class="text-sm text-slate-500">
                Create new system permission
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <form method="POST"
                  action="{{ route('admin.permissions.store') }}"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Permission Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="w-full border rounded-lg px-4 py-2
                              focus:ring focus:ring-indigo-200
                              focus:border-indigo-500"
                           placeholder="example: create_retailers">

                    @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.permissions.index') }}"
                       class="px-4 py-2 rounded-lg border text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white shadow">
                        ➕ Create Permission
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
