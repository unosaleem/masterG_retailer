@extends('admin.layout')

@section('content')

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-800">Users</h1>
                <p class="text-sm text-slate-500">Manage system users & role assignments</p>
            </div>

            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow text-sm">
                ➕ Add User
            </a>
        </div>

        {{-- USERS TABLE --}}
        <div class="bg-white rounded-xl shadow border border-slate-100 overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Roles</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Last Login</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50 transition">

                        {{-- NAME --}}
                        <td class="px-4 py-3 font-medium text-slate-800">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="ml-2 text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">
                                You
                            </span>
                            @endif
                        </td>

                        {{-- EMAIL --}}
                        <td class="px-4 py-3 text-slate-600">
                            {{ $u->email }}
                        </td>

                        {{-- ROLES --}}
                        <td class="px-4 py-3 space-x-1">
                            @foreach($u->roles as $role)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs
                                {{ $role->name === 'super_admin'
                                    ? 'bg-purple-100 text-purple-700'
                                    : ($role->name === 'admin'
                                        ? 'bg-blue-100 text-blue-700'
                                        : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst(str_replace('_',' ', $role->name)) }}
                            </span>
                            @endforeach
                        </td>


                        {{-- STATUS --}}
                        <td class="px-4 py-3">
                            @if($u->is_online)
                                <span class="inline-flex items-center gap-2 text-green-600 text-xs font-medium">
            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
            Online
        </span>
                            @else
                                <span class="inline-flex items-center gap-2 text-gray-500 text-xs">
            <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
            Offline
        </span>
                            @endif
                        </td>

                        {{-- LAST LOGIN --}}
                        <td class="px-4 py-3 text-slate-600 text-xs">
                            {{ $u->last_login_at
        ? $u->last_login_at->diffForHumans()
        : 'Never logged in' }}
                        </td>

                        {{-- ACTIONS --}}
                        <td class="px-4 py-3 text-right space-x-2">

                            <a href="{{ route('admin.users.edit', $u->id) }}"
                               class="inline-flex items-center gap-1 px-3 py-1 rounded-md text-indigo-600 hover:bg-indigo-50">
                                ✏️ Edit
                            </a>

                            @if(auth()->id() !== $u->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Are you sure you want to delete this user?')"
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-md text-red-600 hover:bg-red-50">
                                        🗑 Delete
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-10 text-slate-500">
                            No users found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>
    </div>

@endsection
