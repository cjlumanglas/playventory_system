<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Item;
use App\Models\BorrowRequest;
use App\Models\Penalty;
use App\Models\Category;
use App\Models\ActivityLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Item Stats
        $totalItems = Item::count();
        $availableItems = Item::where('status', 'available')->count();
        $borrowedItems = Item::where('status', 'borrowed')->count();
        $damagedItems = Item::whereIn('status', ['damaged', 'lost'])->count();
        
        // Request Stats
        $pendingRequests = BorrowRequest::where('status', 'pending')->count();
        $activeBorrows = BorrowRequest::whereIn('status', ['borrowed', 'overdue'])->count();
        $overdueItems = BorrowRequest::where('status', 'overdue')
            ->orWhere(function($q) {
                $q->where('status', 'borrowed')->where('due_date', '<', now());
            })->count();
        $returnedToday = BorrowRequest::whereDate('returned_at', today())
            ->where('status', 'returned')->count();
        
        // Penalty Stats
        $unpaidPenalties = Penalty::where('status', 'unpaid')->count();
        $unpaidAmount = Penalty::where('status', 'unpaid')->sum('amount');
        $paidToday = Penalty::whereDate('paid_at', today())
            ->where('status', 'paid')->sum('amount');
        $totalPenaltiesIssued = Penalty::whereMonth('created_at', now()->month)->count();
        
        // User Stats
        $totalUsers = User::where('role', 'borrower')->count();
        $restrictedUsers = User::where('status', 'restricted')->count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)->count();
        
        // Today's Activity
        $todayBorrows = BorrowRequest::whereDate('created_at', today())->count();
        $todayReturns = BorrowRequest::whereDate('returned_at', today())
            ->where('status', 'returned')->count();
        
        // Recent Pending Requests
        $recentRequests = BorrowRequest::with(['user', 'item'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        // Recent Activity
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();
        
        // Popular Items This Month
        $popularItems = Item::orderBy('borrow_count', 'desc')
            ->take(5)
            ->get();
        
        // Category Distribution
        $categories = Category::withCount('items')->get();
        
        // Weekly Borrow Trend (last 7 days)
        $weeklyLabels = [];
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $weeklyLabels[] = $date->format('D');
            $weeklyData[] = BorrowRequest::whereDate('created_at', $date)->count();
        }

        return view('admin.dashboard', compact(
            'totalItems', 'availableItems', 'borrowedItems', 'damagedItems',
            'pendingRequests', 'activeBorrows', 'overdueItems', 'returnedToday',
            'unpaidPenalties', 'unpaidAmount', 'paidToday', 'totalPenaltiesIssued',
            'totalUsers', 'restrictedUsers', 'newUsersThisMonth',
            'todayBorrows', 'todayReturns',
            'recentRequests', 'recentActivities', 'popularItems',
            'categories', 'weeklyLabels', 'weeklyData'
        ));
    }
}