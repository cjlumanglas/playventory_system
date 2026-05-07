@extends('layouts.borrower.borrower')

@section('title', 'My Requests')
@section('page-title', 'My Requests')
@section('page-subtitle', 'Track your borrowing activity and penalties')

@section('content')
<div class="p-6">

    @if(session('success'))
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl mb-6 text-sm shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white px-5 py-3 rounded-xl mb-6 text-sm shadow-sm">{{ session('error') }}</div>
    @endif

    {{-- Due Date Reminders --}}
    @include('borrower.partials.reminders')

    {{-- Penalty Warning --}}
    @if($hasUnpaidPenalties)
        <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-r-xl mb-6">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚠️</span>
                <div>
                    <h3 class="font-bold text-red-800">Outstanding Penalties: ₱{{ number_format($totalUnpaid, 2) }}</h3>
                    <p class="text-sm text-red-600 mt-1">Your account is restricted until paid.</p>
                    @foreach($penalties as $p)
                        <div class="mt-2 flex items-center gap-3 text-sm">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $p->type == 'lost' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($p->type) }}
                            </span>
                            <span class="text-gray-700">{{ $p->reason }}</span>
                            <span class="font-bold text-red-600">₱{{ number_format($p->amount, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Export Buttons --}}
    @include('borrower.partials.export-buttons')

    {{-- Tabs --}}
    <div class="flex border-b border-gray-200 mb-6">
        <a href="?status=active" class="px-5 py-3 text-sm font-semibold border-b-2 transition {{ $status == 'active' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Active ({{ $requests->whereIn('status', ['pending', 'borrowed', 'overdue'])->count() }})
        </a>
        <a href="?status=returned" class="px-5 py-3 text-sm font-semibold border-b-2 transition {{ $status == 'returned' ? 'border-green-600 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Returned
        </a>
        <a href="?status=cancelled" class="px-5 py-3 text-sm font-semibold border-b-2 transition {{ $status == 'cancelled' ? 'border-gray-600 text-gray-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Cancelled
        </a>
    </div>

    {{-- Requests List --}}
    @if($requests->count() > 0)
    <div class="space-y-4">
        @foreach($requests as $req)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        @if($req->item->type == 'game') 🎮
                        @elseif($req->item->type == 'console') 🕹️
                        @else 🎧
                        @endif
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $req->item->name }}</h3>
                        <p class="text-sm text-gray-500">{{ ucfirst($req->item->type) }} · {{ $req->item->platform ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            Requested: {{ $req->created_at ? $req->created_at->format('M d, h:i A') : 'N/A' }}
                            @if($req->due_date)
                                · Due: <span class="{{ $req->due_date < now() && $req->status == 'borrowed' ? 'text-red-600 font-bold' : '' }}">
                                    {{ $req->due_date->format('M d, Y') }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @php
                        $badges = [
                            'pending' => 'bg-amber-100 text-amber-700',
                            'borrowed' => 'bg-blue-100 text-blue-700',
                            'overdue' => 'bg-red-100 text-red-700',
                            'returned' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-gray-100 text-gray-500',
                            'rejected' => 'bg-gray-100 text-gray-500',
                        ];
                    @endphp
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badges[$req->status] ?? 'bg-gray-100' }}">
                        {{ strtoupper($req->status) }}
                    </span>

                    @if($req->status === 'pending')
                        <form action="{{ route('borrower.cancel', $req->id) }}" method="POST">
                            @csrf
                            <button class="text-xs text-red-500 hover:text-red-700 font-medium">Cancel</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16">
        <div class="text-5xl mb-4">📋</div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">No Requests Yet</h3>
        <p class="text-gray-500 mb-4">Browse available items to submit your first borrow request.</p>
        <a href="{{ route('borrower.catalog') }}" class="inline-block px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
            Browse Catalog
        </a>
    </div>
    @endif
</div>
@endsection