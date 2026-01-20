@extends('admin.layout')
@section('title','Admin Dashboard')

@section('content')

    <div class="space-y-8">

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-700 text-white p-6 rounded-xl shadow">
                <h3 class="text-sm opacity-80">Total Retailers</h3>
                <p class="text-3xl font-bold">{{ $stats['retailers'] }}</p>
            </div>

            <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-6 rounded-xl shadow">
                <h3 class="text-sm opacity-80">Active Users</h3>
                <p class="text-3xl font-bold">{{ $stats['users'] }}</p>
            </div>

            <div class="bg-gradient-to-r from-orange-500 to-orange-700 text-white p-6 rounded-xl shadow">
                <h3 class="text-sm opacity-80">Today Retailers</h3>
                <p class="text-3xl font-bold">{{ $todayRetailers }}</p>
            </div>

            @role('super_admin')
            <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-6 rounded-xl shadow">
                <h3 class="text-sm opacity-80">Total Roles</h3>
                <p class="text-3xl font-bold">{{ $stats['roles'] }}</p>
            </div>
            @endrole
        </div>

        {{-- CHART + MONTH --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- DAY WISE --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold mb-4">📈 Retailer Registration (Last 7 Days)</h3>

                <div class="space-y-2">
                    @foreach($dailyRetailers as $day)
                        <div class="flex justify-between">
                            <span>{{ \Carbon\Carbon::parse($day->date)->format('d M') }}</span>
                            <span class="font-semibold">{{ $day->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- MONTH --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-semibold mb-4">📊 This Month</h3>
                <p class="text-4xl font-bold text-indigo-600">{{ $monthRetailers }}</p>
                <p class="text-sm text-slate-500">Retailers registered this month</p>
            </div>
        </div>

        {{-- ADMIN WISE ANALYTICS --}}
        @role('super_admin')
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-semibold mb-4">👤 Admin Wise Retailer Registration</h3>

            <table class="w-full text-sm">
                <thead class="bg-slate-100">
                <tr>
                    <th class="px-4 py-2 text-left">Admin Name</th>
                    <th class="px-4 py-2 text-right">Total Retailers</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @foreach($adminRetailers as $admin)
                    <tr>
                        <td class="px-4 py-2">{{ $admin->name }}</td>
                        <td class="px-4 py-2 text-right font-semibold">{{ $admin->total }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endrole

    </div>

@endsection
