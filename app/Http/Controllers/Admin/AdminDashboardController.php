<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Retailer;
use App\Models\User;


class AdminDashboardController extends Controller
{


    public function index()
{
    // BASIC STATS
    $stats = [
        'retailers' => Retailer::count(),
        'users'     => User::count(),
        'roles'     => Role::count(),
    ];

    // DAY WISE RETAILER REGISTRATION (Last 7 days)
    $dailyRetailers = Retailer::select(
        DB::raw('DATE(created_at) as date'),
        DB::raw('COUNT(*) as total')
    )
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    // ADMIN WISE RETAILER COUNT
    $adminRetailers = Retailer::select(
        'users.name',
        DB::raw('COUNT(retailers.id) as total')
    )
        ->join('users', 'users.id', '=', 'retailers.agent_id')
        ->groupBy('users.name')
        ->orderByDesc('total')
        ->get();

    // TODAY / MONTH STATS
    $todayRetailers = Retailer::whereDate('created_at', today())->count();
    $monthRetailers = Retailer::whereMonth('created_at', now()->month)->count();

    return view('admin.dashboard', compact(
        'stats',
        'dailyRetailers',
        'adminRetailers',
        'todayRetailers',
        'monthRetailers'
    ));
}
}

