@extends('admin.layout')

@section('content')

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Permissions</h1>
                <p class="text-sm text-slate-500">
                    Manage system permissions and access control
                </p>
            </div>

            <a href="{{ route('admin.permissions.create') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700
                  text-white px-4 py-2 rounded-lg text-sm shadow">
                ➕ Add Permission
            </a>
        </div>

        {{-- PERMISSIONS CARD --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Permission Name</th>
                    <th class="px-4 py-3 text-left">Guard</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($permissions as $permission)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 text-slate-500">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-medium text-slate-800">
                            {{ ucfirst(str_replace('_',' ', $permission->name)) }}
                        </td>

                        <td class="px-4 py-3">
                        <span class="inline-block px-3 py-1 text-xs rounded-full
                                     bg-blue-100 text-blue-700">
                            {{ $permission->guard_name }}
                        </span>
                        </td>

                        <td class="px-4 py-3 text-right space-x-2">

                            <a href="{{ route('admin.permissions.edit', $permission->id) }}"
                               class="inline-flex items-center gap-1 px-3 py-1 rounded-md
                                  text-indigo-600 hover:bg-indigo-50">
                                ✏️ Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.permissions.destroy', $permission->id) }}"
                                  class="inline">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Delete this permission?')"
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-md
                                           text-red-600 hover:bg-red-50">
                                    🗑 Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"
                            class="text-center py-10 text-slate-500">
                            No permissions found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>

@endsection
