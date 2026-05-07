@extends('layouts.admin.admin')

@section('title', 'Lost Items')
@section('page-title', 'Lost & Damaged Items')
@section('page-subtitle', 'Track and resolve lost/damaged items')

@section('content')
<div class="p-6">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Item</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Replacement Cost</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Last Borrower</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Penalty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($lostItems as $item)
                    @php $lastBorrow = $item->borrowRequests->first(); $penalty = $lastBorrow ? $lastBorrow->penalties->first() : null; @endphp
                    <tr>
                        <td class="px-6 py-4"><div class="font-semibold">{{ $item->name }}</div><div class="text-xs text-gray-400">Serial: {{ $item->serial_number }}</div></td>
                        <td class="px-6 py-4"><span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $item->status == 'lost' ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">{{ ucfirst($item->status) }}</span></td>
                        <td class="px-6 py-4 font-bold">₱{{ number_format($item->replacement_cost, 2) }}</td>
                        <td class="px-6 py-4">{{ $lastBorrow->user->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">@if($penalty)<span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $penalty->status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($penalty->status) }}</span>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-gray-400">No lost or damaged items</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection