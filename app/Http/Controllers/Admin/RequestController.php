<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowRequest;
use App\Models\Penalty;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'pending');
        
        $query = BorrowRequest::with(['user', 'item.category']);

        // Filter by tab
        switch ($tab) {
            case 'pending':
                $query->where('status', 'pending');
                break;
            case 'active':
                $query->whereIn('status', ['borrowed', 'overdue']);
                break;
            case 'overdue':
                $query->where(function($q) {
                    $q->where('status', 'overdue')
                      ->orWhere(function($sq) {
                          $sq->where('status', 'borrowed')->where('due_date', '<', now());
                      });
                });
                break;
            case 'returned':
                $query->where('status', 'returned');
                break;
            case 'rejected':
                $query->whereIn('status', ['rejected', 'cancelled']);
                break;
            default:
                $tab = 'pending';
                $query->where('status', 'pending');
                break;
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%");
                })->orWhereHas('item', function($i) use ($search) {
                    $i->where('name', 'like', "%{$search}%");
                });
            });
        }

        $requests = $query->latest()->paginate(20);

        // Tab counts
        $counts = [
            'pending' => BorrowRequest::where('status', 'pending')->count(),
            'active' => BorrowRequest::whereIn('status', ['borrowed', 'overdue'])->count(),
            'overdue' => BorrowRequest::where(function($q) {
                $q->where('status', 'overdue')
                  ->orWhere(function($sq) {
                      $sq->where('status', 'borrowed')->where('due_date', '<', now());
                  });
            })->count(),
            'returned' => BorrowRequest::where('status', 'returned')->count(),
            'rejected' => BorrowRequest::whereIn('status', ['rejected', 'cancelled'])->count(),
        ];

        return view('admin.requests', compact('requests', 'tab', 'counts'));
    }

    public function approve($id)
    {
        $req = BorrowRequest::with('user', 'item')->findOrFail($id);

        if ($req->user->status === 'restricted') {
            return back()->with('error', 'User is restricted. Cannot approve.');
        }
        if ($req->item->status !== 'available') {
            return back()->with('error', 'Item is not available.');
        }

        $req->update([
            'status' => 'borrowed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'due_date' => now()->addDays(3),
            'condition_before' => $req->item->condition,
        ]);

        $req->item->update([
            'status' => 'borrowed',
            'borrow_count' => $req->item->borrow_count + 1
        ]);

        return back()->with('success', "Request approved! Due: " . now()->addDays(3)->format('M d, Y'));
    }

    public function reject(Request $request, $id)
    {
        $req = BorrowRequest::findOrFail($id);
        $req->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->reason ?? 'No reason provided',
        ]);

        return back()->with('success', 'Request rejected.');
    }

    public function markReturned(Request $request, $id)
    {
        $req = BorrowRequest::with('item', 'user')->findOrFail($id);

        $req->update([
            'status' => 'returned',
            'returned_at' => now(),
            'condition_after' => $request->condition_after,
        ]);

        $isDamaged = $request->condition_after === 'damaged';
        $newStatus = $isDamaged ? 'damaged' : 'available';
        $req->item->update(['status' => $newStatus, 'condition' => $request->condition_after]);

        if ($req->due_date && Carbon::parse($req->due_date)->lt(now())) {
            $days = Carbon::parse($req->due_date)->diffInDays(now());
            Penalty::create([
                'borrow_request_id' => $req->id,
                'user_id' => $req->user_id,
                'issued_by' => auth()->id(),
                'type' => 'overdue',
                'amount' => max($days * 50, 50),
                'reason' => "Late return - {$days} days overdue",
                'status' => 'unpaid',
            ]);
            $req->user->update(['status' => 'restricted']);
        }

        if ($isDamaged) {
            Penalty::create([
                'borrow_request_id' => $req->id,
                'user_id' => $req->user_id,
                'issued_by' => auth()->id(),
                'type' => 'damaged',
                'damage_severity' => 'minor',
                'amount' => $req->item->replacement_cost * 0.3,
                'reason' => "Damaged: {$req->item->name}",
                'status' => 'unpaid',
            ]);
            $req->user->update(['status' => 'restricted']);
        }

        return back()->with('success', 'Item marked as returned.');
    }

    public function markOverdue($id)
    {
        $req = BorrowRequest::findOrFail($id);
        $req->update(['status' => 'overdue']);

        $days = $req->due_date ? Carbon::parse($req->due_date)->diffInDays(now()) : 1;
        Penalty::create([
            'borrow_request_id' => $req->id,
            'user_id' => $req->user_id,
            'issued_by' => auth()->id(),
            'type' => 'overdue',
            'amount' => max($days * 50, 50),
            'reason' => "Overdue - {$days} days",
            'status' => 'unpaid',
        ]);
        $req->user->update(['status' => 'restricted']);

        return back()->with('success', 'Marked overdue. Penalty issued.');
    }
}