<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\User;
use App\Models\Subscription;

  

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMovies = Movie::count();
        $totalUsers = User::count();

        $totalSubscriptions = Subscription::where('end_date', '>=', now())->count();
        $totalRevenue = Subscription::sum('amount');

        $weeklyMovies = Movie::where('created_at', '>=', now()->subDays(7))->count();
        $weeklyUsers = User::where('created_at', '>=', now()->subDays(7))->count();

        
        $revenueData = Subscription::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total');

        
        $userGrowth = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total');

        
        $planAnalytics = Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->select('plans.name')
            ->selectRaw('COUNT(*) as total_users, SUM(subscriptions.amount) as revenue')
            ->groupBy('plans.name')
            ->get();

        

        return view('admin.dashboard', compact(
            'totalMovies',
            'totalUsers',
            'totalSubscriptions',
            'totalRevenue',
            'weeklyMovies',
            'weeklyUsers',
            'revenueData',
            'userGrowth',
            'planAnalytics'
        ));
    }
}
