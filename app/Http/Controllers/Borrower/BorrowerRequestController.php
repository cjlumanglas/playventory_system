<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowRequest;
use App\Models\Penalty;

class BorrowerRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = BorrowRequest::where('user_id', $user->id)->with('item.category');
        $status = $request->get('status', 'active');
        
        if ($status === 'active') {
            $query->whereIn('status', ['pending', 'borrowed', 'overdue']);
        } elseif ($status === 'returned') {
            $query->where('status', 'returned');
        } else {
            $query->whereIn('status', ['cancelled', 'rejected']);
        }

        $requests = $query->latest()->get();
        $penalties = Penalty::where('user_id', $user->id)->where('status', 'unpaid')->get();
        $hasUnpaidPenalties = $penalties->count() > 0;
        $totalUnpaid = $penalties->sum('amount');

        return view('borrower.my-requests', compact(
            'requests', 'status', 'penalties', 'hasUnpaidPenalties', 'totalUnpaid'
        ));
    }

    public function cancel($id)
    {
        $req = BorrowRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);
        $req->update(['status' => 'cancelled']);
        return back()->with('success', 'Request cancelled.');
    }
}