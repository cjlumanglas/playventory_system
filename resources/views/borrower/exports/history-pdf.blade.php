<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrow History — {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{font-family:'Inter',sans-serif;padding:40px}
        @media print{body{padding:20px}.no-print{display:none}}
    </style>
</head>
<body class="bg-white">
    
    <div class="max-w-4xl mx-auto">
        
        <div class="text-center mb-8 pb-6 border-b-2 border-gray-200">
            <h1 class="text-3xl font-extrabold">🎮 Playventory</h1>
            <p class="text-gray-500 text-lg">Borrow History Report</p>
        </div>

        <div class="mb-8 bg-gray-50 rounded-xl p-6">
            <div class="grid grid-cols-3 gap-4 text-sm">
                <div><span class="text-gray-500">Name:</span> <strong>{{ $user->name }}</strong></div>
                <div><span class="text-gray-500">Email:</span> <strong>{{ $user->email }}</strong></div>
                <div><span class="text-gray-500">Date:</span> <strong>{{ now()->format('F d, Y') }}</strong></div>
                <div><span class="text-gray-500">Total Borrows:</span> <strong>{{ $borrows->count() }}</strong></div>
                <div><span class="text-gray-500">Active:</span> <strong>{{ $borrows->whereIn('status', ['borrowed', 'overdue'])->count() }}</strong></div>
                <div><span class="text-gray-500">Penalties:</span> <strong>{{ $penalties->count() }}</strong></div>
            </div>
        </div>

        {{-- Print Button --}}
        <div class="no-print mb-6 text-right">
            <button onclick="window.print()" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                🖨️ Print This Page
            </button>
        </div>

        <h2 class="text-xl font-bold mb-4">📋 Borrow History</h2>
        @if($borrows->count() > 0)
        <table class="w-full text-sm mb-8 border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left border">#</th>
                    <th class="p-3 text-left border">Item</th>
                    <th class="p-3 text-left border">Type</th>
                    <th class="p-3 text-left border">Status</th>
                    <th class="p-3 text-left border">Requested</th>
                    <th class="p-3 text-left border">Due</th>
                    <th class="p-3 text-left border">Returned</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrows as $b)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 border">{{ $b->id }}</td>
                    <td class="p-3 border font-medium">{{ $b->item->name ?? 'N/A' }}</td>
                    <td class="p-3 border">{{ ucfirst($b->item->type ?? 'N/A') }}</td>
                    <td class="p-3 border">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full 
                            {{ $b->status == 'returned' ? 'bg-green-100 text-green-700' : ($b->status == 'overdue' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                    <td class="p-3 border text-xs">{{ $b->created_at ? $b->created_at->format('M d, Y') : 'N/A' }}</td>
                    <td class="p-3 border text-xs">{{ $b->due_date ? $b->due_date->format('M d, Y') : 'N/A' }}</td>
                    <td class="p-3 border text-xs">{{ $b->returned_at ? $b->returned_at->format('M d, Y') : '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-gray-400 italic mb-8">No borrow history found.</p>
        @endif

        <h2 class="text-xl font-bold mb-4">💰 Penalties</h2>
        @if($penalties->count() > 0)
        <table class="w-full text-sm border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left border">#</th>
                    <th class="p-3 text-left border">Type</th>
                    <th class="p-3 text-left border">Amount</th>
                    <th class="p-3 text-left border">Reason</th>
                    <th class="p-3 text-left border">Status</th>
                    <th class="p-3 text-left border">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penalties as $p)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 border">{{ $p->id }}</td>
                    <td class="p-3 border font-medium">{{ ucfirst($p->type) }}</td>
                    <td class="p-3 border font-bold">₱{{ number_format($p->amount, 2) }}</td>
                    <td class="p-3 border text-xs">{{ Str::limit($p->reason, 50) }}</td>
                    <td class="p-3 border">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $p->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="p-3 border text-xs">{{ $p->created_at ? $p->created_at->format('M d, Y') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-gray-400 italic">No penalties found.</p>
        @endif

        <div class="text-center mt-8 pt-6 border-t text-xs text-gray-400">
            Generated by Playventory on {{ now()->format('F d, Y h:i A') }} | This is an official record.
        </div>
    </div>

    <script>window.onload = function() { /* Auto print ready */ };</script>
</body>
</html>