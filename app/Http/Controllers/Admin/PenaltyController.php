<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penalty;
use App\Models\BorrowRequest;
use App\Models\User;

class PenaltyController extends Controller
{
    public function index(Request $request)
    {
        $query = Penalty::with(['user', 'borrowRequest.item', 'issuer']);

        $tab = $request->get('tab', 'unpaid');

        if ($tab === 'unpaid') {
            $query->where('status', 'unpaid');
        } elseif ($tab === 'paid') {
            $query->where('status', 'paid');
        } elseif ($tab === 'waived') {
            $query->where('status', 'waived');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $penalties = $query->latest()->paginate(20);

        $unpaidCount = Penalty::where('status', 'unpaid')->count();
        $unpaidTotal = Penalty::where('status', 'unpaid')->sum('amount');
        $paidTotal = Penalty::where('status', 'paid')->sum('amount');
        $totalPenalties = Penalty::count();

        return view('admin.penalties', compact(
            'penalties', 'tab', 'unpaidCount', 'unpaidTotal', 'paidTotal', 'totalPenalties'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:overdue,damaged,lost',
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        $penalty = Penalty::create([
            'user_id' => $request->user_id,
            'issued_by' => auth()->id(),
            'type' => $request->type,
            'damage_severity' => $request->damage_severity,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'admin_notes' => $request->admin_notes,
            'status' => 'unpaid',
        ]);

        User::where('id', $request->user_id)->update(['status' => 'restricted']);

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Penalty Issued',
            'description' => "Issued {$request->type} penalty of ₱{$request->amount} to user #{$request->user_id}",
        ]);

        return back()->with('success', 'Penalty issued. User restricted.');
    }

    public function markPaid(Request $request, $id)
    {
        $penalty = Penalty::findOrFail($id);
        $penalty->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $request->payment_method ?? 'cash',
            'payment_reference' => $request->payment_reference,
        ]);

        $hasUnpaid = Penalty::where('user_id', $penalty->user_id)
            ->where('status', 'unpaid')
            ->exists();

        if (!$hasUnpaid) {
            User::where('id', $penalty->user_id)->update(['status' => 'active']);
        }

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Penalty Paid',
            'description' => "Penalty #{$id} paid - ₱{$penalty->amount}",
        ]);

        return back()->with('success', 'Payment recorded. Penalty marked as paid.');
    }

    public function waive($id)
    {
        $penalty = Penalty::findOrFail($id);
        $penalty->update(['status' => 'waived']);

        $hasUnpaid = Penalty::where('user_id', $penalty->user_id)
            ->where('status', 'unpaid')
            ->exists();

        if (!$hasUnpaid) {
            User::where('id', $penalty->user_id)->update(['status' => 'active']);
        }

        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Penalty Waived',
            'description' => "Penalty #{$id} waived",
        ]);

        return back()->with('success', 'Penalty waived.');
    }
}