@extends('admin.layout')

@section('content')

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Roles</h1>
                <p class="text-sm text-slate-500">Manage user roles & access levels</p>
            </div>

            <a href="{{ route('admin.roles.create') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow text-sm">
                ➕ Add Role
            </a>
        </div>


        {{-- ROLES TABLE --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Role Name</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($roles as $role)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 font-medium text-slate-800">
                            <span class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full
                                    {{ $role->name === 'super_admin'
                                        ? 'bg-purple-600'
                                        : ($role->name === 'admin'
                                            ? 'bg-blue-600'
                                            : 'bg-green-600') }}">
                                </span>
                                {{ ucfirst(str_replace('_',' ', $role->name)) }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.roles.edit', $role) }}"
                               class="inline-flex items-center gap-1 px-3 py-1 rounded-md text-indigo-600 hover:bg-indigo-50">
                                ✏️ Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center py-10 text-slate-500">
                            No roles created yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>

@endsection
