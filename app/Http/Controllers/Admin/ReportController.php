<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowRequest;
use App\Models\Item;
use App\Models\Penalty;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $dateRange = match($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
        
        // Summary Stats
        $totalBorrows = BorrowRequest::whereBetween('created_at', $dateRange)->count();
        $totalReturns = BorrowRequest::whereBetween('returned_at', $dateRange)->where('status', 'returned')->count();
        $totalOverdue = BorrowRequest::where('status', 'overdue')->count();
        $totalPenalties = Penalty::whereBetween('created_at', $dateRange)->count();
        $totalPenaltyAmount = Penalty::whereBetween('paid_at', $dateRange)->where('status', 'paid')->sum('amount');
        $unpaidPenalties = Penalty::where('status', 'unpaid')->sum('amount');
        $activeBorrows = BorrowRequest::whereIn('status', ['borrowed', 'overdue'])->count();
        
        // Popular Items
        $popularItems = Item::orderBy('borrow_count', 'desc')->take(10)->get();
        
        // Top Borrowers
        $topBorrowers = User::where('role', 'borrower')
            ->withCount(['borrowRequests'])
            ->orderBy('borrow_requests_count', 'desc')
            ->take(10)
            ->get();
        
        // Category Distribution
        $categoryStats = Category::withCount('items')->get();
        
        // Monthly Trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyTrend[] = [
                'month' => $month->format('M Y'),
                'borrows' => BorrowRequest::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'returns' => BorrowRequest::whereYear('returned_at', $month->year)
                    ->whereMonth('returned_at', $month->month)
                    ->where('status', 'returned')
                    ->count(),
                'penalties' => Penalty::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }
        
        // Status Distribution
        $statusDistribution = [
            'available' => Item::where('status', 'available')->count(),
            'borrowed' => Item::where('status', 'borrowed')->count(),
            'overdue' => BorrowRequest::where('status', 'overdue')->count(),
            'damaged' => Item::where('status', 'damaged')->count(),
            'lost' => Item::where('status', 'lost')->count(),
        ];
        
        // Recent Activity
        $recentActivities = \App\Models\ActivityLog::with('user')
            ->latest()
            ->take(20)
            ->get();
        
        return view('admin.reports', compact(
            'period', 'totalBorrows', 'totalReturns', 'totalOverdue',
            'totalPenalties', 'totalPenaltyAmount', 'unpaidPenalties',
            'activeBorrows', 'popularItems', 'topBorrowers',
            'categoryStats', 'monthlyTrend', 'statusDistribution',
            'recentActivities'
        ));
    }
}