<?php
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\project;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $currentRevenue = Transaction::whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $lastMonth   = Carbon::now()->subMonth();
        $lastRevenue = Transaction::whereMonth('transaction_date', $lastMonth->month)
            ->whereYear('transaction_date', $lastMonth->year)
            ->sum('amount');

        $revenueGrowth = 0;

        if ($lastRevenue > 0) {
            $revenueGrowth = (($currentRevenue - $lastRevenue) / $lastRevenue) * 100;
        } elseif ($currentRevenue > 0) {
            $revenueGrowth = 100;
        } else {
            $revenueGrowth = 0;
        }

        $totalProjects  = Project::count();
        $activeProjects = Project::whereIn('project_status', ['processing', 'deal'])->count();
        $totalClients   = Client::count();

        $recentTransactions = Transaction::with('project.client')
            ->latest('transaction_date')
            ->take(5)
            ->get();
        $stats = [
            'revenue'         => $currentRevenue,
            'revenue_last'    => $lastRevenue,
            'revenue_growth'  => $revenueGrowth,
            'total_projects'  => $totalProjects,
            'active_projects' => $activeProjects,
            'total_clients'   => $totalClients,
        ];

        return view('dashboard', compact('stats', 'recentTransactions'));
    }
}
