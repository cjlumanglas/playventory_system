<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('serial_number', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $items = $query->latest()->paginate(16);
        $categories = Category::all();

        $totalItems = Item::count();
        $availableItems = Item::where('status', 'available')->count();
        $borrowedItems = Item::where('status', 'borrowed')->count();
        $lostItems = Item::whereIn('status', ['lost', 'damaged'])->count();

        return view('admin.items', compact(
            'items', 'categories', 'totalItems', 'availableItems', 'borrowedItems', 'lostItems'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:game,console,accessory',
            'platform' => 'nullable|string|max:50',
            'serial_number' => 'nullable|string|max:100|unique:items',
            'replacement_cost' => 'required|numeric|min:0',
            'condition' => 'required|in:good,fair',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except(['image', '_token', '_method']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $data['status'] = 'available';
        $data['borrow_count'] = 0;
        
        Item::create($data);

        return redirect()->route('admin.items')->with('success', 'Item added successfully!');
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:game,console,accessory',
            'platform' => 'nullable|string|max:50',
            'serial_number' => 'nullable|string|max:100',
            'replacement_cost' => 'required|numeric|min:0',
            'condition' => 'required|in:good,fair,damaged,lost',
            'status' => 'required|in:available,borrowed,damaged,lost,under_repair',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except(['image', '_token', '_method']);

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items')->with('success', 'Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.items')->with('success', 'Item deleted.');
    }

    public function show(Item $item)
    {
        return response()->json($item->load('category'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items-create', compact('categories'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items-edit', compact('item', 'categories'));
    }
}