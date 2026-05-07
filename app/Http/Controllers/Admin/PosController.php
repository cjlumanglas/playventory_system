<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowRequest;
use App\Models\Penalty;
use App\Models\Item;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

class PosController extends Controller
{
    public function index()
    {
        $activeBorrows = BorrowRequest::with(['user', 'item'])
            ->whereIn('status', ['borrowed', 'overdue'])
            ->latest()
            ->get();

        $unpaidPenalties = Penalty::with(['user', 'borrowRequest.item'])
            ->where('status', 'unpaid')
            ->latest()
            ->get();

        $availableItems = Item::where('status', 'available')
            ->latest()
            ->take(8)
            ->get();

        $todayBorrows = BorrowRequest::whereDate('created_at', today())->count();
        $todayReturns = BorrowRequest::whereDate('returned_at', today())->count();
        $todayPayments = Penalty::whereDate('paid_at', today())->where('status', 'paid')->sum('amount');
        $users = User::where('role', 'borrower')->where('status', 'active')->get();

        return view('admin.pos.index', compact(
            'activeBorrows', 'unpaidPenalties', 'availableItems',
            'todayBorrows', 'todayReturns', 'todayPayments', 'users'
        ));
    }

    public function quickBorrow(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $item = Item::findOrFail($request->item_id);

        if ($user->status === 'restricted') {
            return back()->with('error', 'User is restricted. Cannot borrow.');
        }
        if ($item->status !== 'available') {
            return back()->with('error', 'Item is not available.');
        }

        $activeCount = BorrowRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])->count();
        if ($activeCount >= 3) {
            return back()->with('error', 'User already has 3 active borrows.');
        }

        $borrow = BorrowRequest::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'borrowed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'due_date' => now()->addDays(3),
            'condition_before' => $item->condition,
        ]);

        $item->update(['status' => 'borrowed', 'borrow_count' => $item->borrow_count + 1]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'POS Quick Borrow',
            'description' => "{$item->name} borrowed by {$user->name} via POS",
        ]);

        return back()->with('success', "Item borrowed! Due: " . now()->addDays(3)->format('M d, Y'));
    }

    public function quickReturn(Request $request)
    {
        $request->validate([
            'borrow_id' => 'required|exists:borrow_requests,id',
            'condition_after' => 'required|in:good,fair,damaged',
        ]);

        $borrow = BorrowRequest::with('item', 'user')->findOrFail($request->borrow_id);

        $borrow->update([
            'status' => 'returned',
            'returned_at' => now(),
            'condition_after' => $request->condition_after,
        ]);

        $borrow->item->update([
            'status' => $request->condition_after === 'damaged' ? 'damaged' : 'available',
            'condition' => $request->condition_after,
        ]);

        $isOverdue = $borrow->due_date && Carbon::parse($borrow->due_date)->lt(now());
        $penaltyAmount = 0;

        if ($isOverdue) {
            $daysLate = Carbon::parse($borrow->due_date)->diffInDays(now());
            $penaltyAmount = max($daysLate * 50, 50);

            Penalty::create([
                'borrow_request_id' => $borrow->id,
                'user_id' => $borrow->user_id,
                'issued_by' => auth()->id(),
                'type' => 'overdue',
                'amount' => $penaltyAmount,
                'reason' => "Late return - {$daysLate} days overdue",
                'status' => 'unpaid',
            ]);

            $borrow->user->update(['status' => 'restricted']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'POS Quick Return',
            'description' => "{$borrow->item->name} returned by {$borrow->user->name}",
        ]);

        $message = 'Item returned successfully!';
        if ($isOverdue) {
            $message .= " Overdue penalty: ₱" . number_format($penaltyAmount, 2);
        }

        return back()->with('success', $message);
    }

    public function payPenalty(Request $request)
    {
        $request->validate([
            'penalty_id' => 'required|exists:penalties,id',
            'payment_method' => 'required|in:cash,gcash,bank_transfer',
            'amount_tendered' => 'required|numeric|min:0',
        ]);

        $penalty = Penalty::with('user')->findOrFail($request->penalty_id);
        $change = $request->amount_tendered - $penalty->amount;

        if ($change < 0) {
            return back()->with('error', 'Insufficient payment. Amount due: ₱' . number_format($penalty->amount, 2));
        }

        $penalty->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $request->payment_method,
            'payment_reference' => 'POS-' . now()->format('Ymd') . '-' . str_pad($penalty->id, 4, '0', STR_PAD_LEFT),
        ]);

        $hasUnpaid = Penalty::where('user_id', $penalty->user_id)->where('status', 'unpaid')->exists();
        if (!$hasUnpaid) {
            $penalty->user->update(['status' => 'active']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'POS Payment',
            'description' => "Payment of ₱{$penalty->amount} from {$penalty->user->name} via {$request->payment_method}",
        ]);

        return back()->with([
            'payment_success' => true,
            'penalty_id' => $penalty->id,
            'amount_paid' => $penalty->amount,
            'amount_tendered' => $request->amount_tendered,
            'change' => $change,
            'payment_method' => $request->payment_method,
            'reference' => $penalty->payment_reference,
        ]);
    }

    public function reportLost(Request $request)
    {
        $request->validate(['borrow_id' => 'required|exists:borrow_requests,id']);

        $borrow = BorrowRequest::with(['item', 'user'])->findOrFail($request->borrow_id);

        $borrow->item->update(['status' => 'lost', 'condition' => 'lost']);
        $borrow->update(['status' => 'overdue']);

        $penalty = Penalty::create([
            'borrow_request_id' => $borrow->id,
            'user_id' => $borrow->user_id,
            'issued_by' => auth()->id(),
            'type' => 'lost',
            'amount' => $borrow->item->replacement_cost,
            'reason' => "Lost item: {$borrow->item->name} (Serial: {$borrow->item->serial_number}). Full replacement cost.",
            'status' => 'unpaid',
        ]);

        $borrow->user->update(['status' => 'restricted']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Item Reported Lost',
            'description' => "{$borrow->item->name} reported lost by {$borrow->user->name}. Penalty: ₱{$borrow->item->replacement_cost}",
        ]);

        return back()->with('success', "Item marked as LOST. Replacement penalty: ₱" . number_format($borrow->item->replacement_cost, 2));
    }

    public function markReplaced(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'replacement_type' => 'required|in:refund,replaced',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->replacement_type === 'replaced') {
            $item->update([
                'status' => 'available',
                'condition' => 'good',
                'serial_number' => $request->new_serial ?? $item->serial_number . '-REPLACED',
                'borrow_count' => 0,
            ]);
            $message = "Item replaced with new unit. Ready for borrowing.";
        } else {
            $item->update(['status' => 'available', 'condition' => 'good']);
            $message = "Item resolved via refund. Ready for borrowing.";
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Item Replaced',
            'description' => "{$item->name} resolved: " . $request->replacement_type,
        ]);

        return back()->with('success', $message);
    }

    public function lostItems()
    {
        $lostItems = Item::whereIn('status', ['lost', 'damaged'])
            ->with(['borrowRequests' => function($q) {
                $q->whereIn('status', ['borrowed', 'overdue'])->latest();
            }, 'borrowRequests.user', 'borrowRequests.penalties'])
            ->latest()
            ->get();

        return view('admin.pos.lost-items', compact('lostItems'));
    }

    public function receipt($type, $id)
    {
        if ($type === 'borrow') {
            $data = BorrowRequest::with(['user', 'item', 'approver'])->findOrFail($id);
            return view('admin.pos.receipts.borrow', compact('data'));
        } elseif ($type === 'penalty') {
            $data = Penalty::with(['user', 'borrowRequest.item', 'issuer'])->findOrFail($id);
            return view('admin.pos.receipts.penalty', compact('data'));
        } elseif ($type === 'return') {
            $data = BorrowRequest::with(['user', 'item'])->findOrFail($id);
            return view('admin.pos.receipts.return', compact('data'));
        }
        abort(404);
    }

    public function searchItems(Request $request)
    {
        $items = Item::where('status', 'available')
            ->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                  ->orWhere('serial_number', 'like', "%{$request->q}%");
            })->take(10)->get();
        return response()->json($items);
    }

    public function searchUsers(Request $request)
    {
        $users = User::where('role', 'borrower')
            ->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                  ->orWhere('email', 'like', "%{$request->q}%");
            })->take(10)->get();
        return response()->json($users);
    }
}