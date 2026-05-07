<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\BorrowRequest;
use App\Models\Category;
use App\Models\Penalty;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        
        $games = Item::with('category')
            ->where('type', 'game')
            ->where('status', 'available')
            ->latest()
            ->get();
            
        $consoles = Item::with('category')
            ->where('type', 'console')
            ->where('status', 'available')
            ->latest()
            ->get();
            
        $accessories = Item::with('category')
            ->where('type', 'accessory')
            ->where('status', 'available')
            ->latest()
            ->get();

        $user = auth()->user();
        $isRestricted = $user->status === 'restricted';
        $unpaidPenalties = Penalty::where('user_id', $user->id)
            ->where('status', 'unpaid')
            ->sum('amount');
        
        $activeBorrows = BorrowRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->count();

        return view('borrower.catalog', compact(
            'categories', 'games', 'consoles', 'accessories',
            'isRestricted', 'unpaidPenalties', 'activeBorrows'
        ));
    }

    public function borrow(Request $request, $itemId)
    {
        $user = auth()->user();
        
        if ($user->status === 'restricted') {
            $total = Penalty::where('user_id', $user->id)->where('status', 'unpaid')->sum('amount');
            return back()->with('error', 'Account restricted. Unpaid penalties: ₱' . number_format($total, 2));
        }

        $activeCount = BorrowRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->count();
            
        if ($activeCount >= 3) {
            return back()->with('error', 'You have 3 active borrows. Return some items first.');
        }

        $item = Item::findOrFail($itemId);
        if ($item->status !== 'available') {
            return back()->with('error', 'This item is no longer available.');
        }

        BorrowRequest::create([
            'user_id' => $user->id,
            'item_id' => $itemId,
            'status' => 'pending',
        ]);

        return back()->with('success', "Request submitted for '{$item->name}'!");
    }

    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('borrower.partials.item-detail', compact('item'));
    }
}