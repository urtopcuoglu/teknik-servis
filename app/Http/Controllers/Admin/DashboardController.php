<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {
        // Özet veriler
        $usersCount = User::count();
        $rolesCount = Role::count();
        $roles = Role::withCount('users')->get();
        $currentRoleName = optional(auth()->user())->role?->name;

        // Satış istatistikleri
        $today = Carbon::today();
        $dailySales = Sale::whereDate('sale_date', $today)->sum('total_price');

        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        $weeklySales = Sale::whereBetween('sale_date', [$weekStart, $weekEnd])->sum('total_price');

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $monthlySales = Sale::whereBetween('sale_date', [$monthStart, $monthEnd])->sum('total_price');

        return view('admin.dashboard', [
            'usersCount' => $usersCount,
            'rolesCount' => $rolesCount,
            'roles' => $roles,
            'currentRoleName' => $currentRoleName,
            'dailySales' => $dailySales,
            'weeklySales' => $weeklySales,
            'monthlySales' => $monthlySales,
        ]);
    }
}
