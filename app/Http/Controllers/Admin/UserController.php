<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BorrowRequest;
use App\Models\Penalty;
use App\Models\ActivityLog;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['borrowRequests', 'penalties']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $users = $query->latest()->paginate(20);
        
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $borrowerCount = User::where('role', 'borrower')->count();
        $restrictedCount = User::where('status', 'restricted')->count();
        
        return view('admin.users', compact(
            'users', 'totalUsers', 'adminCount', 'borrowerCount', 'restrictedCount'
        ));
    }
    
    public function show($id)
    {
        $user = User::withCount(['borrowRequests', 'penalties'])->findOrFail($id);
        $recentBorrows = BorrowRequest::with('item')
            ->where('user_id', $id)
            ->latest()
            ->take(10)
            ->get();
        $penalties = Penalty::where('user_id', $id)->latest()->get();
        $activities = ActivityLog::where('user_id', $id)->latest()->take(10)->get();
        
        return view('admin.users-show', compact('user', 'recentBorrows', 'penalties', 'activities'));
    }
    
    public function toggleRestriction($id)
    {
        $user = User::findOrFail($id);
        $newStatus = $user->status === 'restricted' ? 'active' : 'restricted';
        $user->update(['status' => $newStatus]);
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $newStatus === 'restricted' ? 'User Restricted' : 'User Unrestricted',
            'description' => "{$user->name} has been {$newStatus}",
        ]);
        
        return back()->with('success', "User {$newStatus} successfully.");
    }
    
    public function changeRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,borrower']);
        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Role Changed',
            'description' => "{$user->name} role changed to {$request->role}",
        ]);
        
        return back()->with('success', "Role updated to {$request->role}.");
    }
    
    public function getUserDetails($id)
    {
        $user = User::withCount(['borrowRequests', 'penalties'])->findOrFail($id);
        return response()->json([
            'user' => $user,
            'active_borrows' => BorrowRequest::where('user_id', $id)->whereIn('status', ['borrowed', 'overdue'])->count(),
            'total_penalties' => Penalty::where('user_id', $id)->count(),
            'unpaid_penalties' => Penalty::where('user_id', $id)->where('status', 'unpaid')->sum('amount'),
        ]);
    }
}