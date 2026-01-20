<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Panel')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>

<body class="bg-slate-100 min-h-screen flex">

{{-- SIDEBAR --}}
<aside class="w-72 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900
              text-slate-200 hidden md:flex flex-col shadow-xl">

    {{-- BRAND --}}
    <div class="px-6 py-5 text-xl font-bold tracking-wide border-b border-slate-700">
        <span class="text-indigo-400">Master </span>
        <span class="text-red-400">G</span> Admin
    </div>

    {{-- NAV --}}
    <nav class="flex-1 px-4 py-4 space-y-1 text-sm">

        {{-- DASHBOARD --}}
        @can('view dashboard')
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg
                      hover:bg-slate-700 transition
                      {{ request()->routeIs('admin.dashboard') ? 'bg-slate-700 text-white' : '' }}">
                <i class="ri-dashboard-line text-lg text-indigo-400"></i>
                Dashboard
            </a>
        @endcan


        {{-- RETAILERS --}}
        @can('manage retailers')
            <div class="mt-6 mb-1 px-4 text-xs uppercase tracking-wider text-slate-400">
                Retailers
            </div>

            <a href="{{ route('admin.retailers.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                <i class="ri-store-2-line text-lg text-emerald-400"></i>
                All Retailers
            </a>

            <a href="{{ route('admin.retailers.create') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                <i class="ri-add-circle-line text-lg text-emerald-400"></i>
                Add Retailer
            </a>
        @endcan


        {{-- USER MANAGEMENT --}}
        @role('super_admin')
        <div class="mt-6 mb-1 px-4 text-xs uppercase tracking-wider text-slate-400">
            User Management
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
            <i class="ri-group-line text-lg text-blue-400"></i>
            Users
        </a>
        @endrole


        {{-- ROLES & PERMISSIONS --}}
        @role('super_admin')
        <div class="mt-6 mb-1 px-4 text-xs uppercase tracking-wider text-slate-400">
            Access Control
        </div>

        <a href="{{ route('admin.roles.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
            <i class="ri-shield-user-line text-lg text-purple-400"></i>
            Roles
        </a>

        <a href="{{ route('admin.permissions.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
            <i class="ri-key-line text-lg text-yellow-400"></i>
            Permissions
        </a>
        @endrole


        {{-- ACCOUNT --}}
        <div class="mt-6 mb-1 px-4 text-xs uppercase tracking-wider text-slate-400">
            Account
        </div>

        <a href="{{ route('admin.profile') }}"
           class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
            <i class="ri-user-line text-lg text-cyan-400"></i>
            Profile
        </a>


        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-6">
            @csrf
            <button
                class="w-full flex items-center gap-3 px-4 py-2 rounded-lg
                       text-red-400 hover:bg-red-600 hover:text-white transition">
                <i class="ri-logout-box-line text-lg"></i>
                Logout
            </button>
        </form>

    </nav>
</aside>


{{-- MAIN --}}
<div class="flex-1 flex flex-col">

    {{-- TOPBAR --}}
    <header class="bg-white shadow px-6 py-3 flex justify-between items-center">
        <button class="md:hidden text-xl">☰</button>

        <div class="text-sm text-slate-600">
            Welcome,
            <span class="font-semibold text-slate-800">
                {{ auth()->user()->name }}
            </span>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="text-sm text-red-600 hover:underline">
                Logout
            </button>
        </form>
    </header>

    {{-- CONTENT --}}
    <main class="p-6">
        @yield('content')
    </main>

</div>

@yield('scripts')
</body>
</html>
