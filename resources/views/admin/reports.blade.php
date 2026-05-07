@extends('layouts.admin.admin')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('page-subtitle', 'Overview of borrowing activity and statistics')

@section('content')
<div class="p-6">

    {{-- Period Filter --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="?period=today" class="px-4 py-2 rounded-xl text-sm font-medium {{ $period == 'today' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">Today</a>
        <a href="?period=week" class="px-4 py-2 rounded-xl text-sm font-medium {{ $period == 'week' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">This Week</a>
        <a href="?period=month" class="px-4 py-2 rounded-xl text-sm font-medium {{ $period == 'month' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">This Month</a>
        <a href="?period=year" class="px-4 py-2 rounded-xl text-sm font-medium {{ $period == 'year' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">This Year</a>
    </div>

    {{-- Key Metrics --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Total Borrows</div>
            <div class="text-3xl font-extrabold text-gray-900">{{ $totalBorrows }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Returns</div>
            <div class="text-3xl font-extrabold text-green-600">{{ $totalReturns }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Active Borrows</div>
            <div class="text-3xl font-extrabold text-blue-600">{{ $activeBorrows }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Overdue</div>
            <div class="text-3xl font-extrabold text-red-600">{{ $totalOverdue }}</div>
        </div>
    </div>

    {{-- Penalty Stats --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Penalties Issued</div>
            <div class="text-3xl font-extrabold text-amber-600">{{ $totalPenalties }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Collected</div>
            <div class="text-3xl font-extrabold text-emerald-600">₱{{ number_format($totalPenaltyAmount, 0) }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Outstanding</div>
            <div class="text-3xl font-extrabold text-red-600">₱{{ number_format($unpaidPenalties, 0) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        {{-- Monthly Trend --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📈 Monthly Trend</h3>
            <div class="space-y-4">
                @foreach($monthlyTrend as $trend)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-500">{{ $trend['month'] }}</span>
                        <span class="font-medium">{{ $trend['borrows'] }} borrows</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        @php $max = max(array_column($monthlyTrend, 'borrows')) ?: 1; @endphp
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($trend['borrows'] / $max) * 100 }}%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] text-gray-400 mt-1">
                        <span>{{ $trend['returns'] }} returns</span>
                        <span>{{ $trend['penalties'] }} penalties</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Status Distribution --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Item Status Distribution</h3>
            @php $total = array_sum($statusDistribution) ?: 1; @endphp
            <div class="space-y-4">
                @foreach($statusDistribution as $status => $count)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-500 capitalize">{{ $status }}</span>
                        <span class="font-medium">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        @php $colors = ['available' => 'bg-green-500', 'borrowed' => 'bg-blue-500', 'overdue' => 'bg-red-500', 'damaged' => 'bg-amber-500', 'lost' => 'bg-gray-800']; @endphp
                        <div class="{{ $colors[$status] ?? 'bg-gray-400' }} h-3 rounded-full transition-all" style="width: {{ ($count / $total) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Popular Items --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🔥 Most Popular Items</h3>
            <div class="space-y-3">
                @foreach($popularItems as $item)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm">
                            @if($item->type == 'game') 🎮 @elseif($item->type == 'console') 🕹️ @else 🎧 @endif
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]">{{ $item->name }}</div>
                            <div class="text-xs text-gray-400">{{ ucfirst($item->type) }}</div>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-gray-900">{{ $item->borrow_count }}x</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Top Borrowers --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🏆 Top Borrowers</h3>
            <div class="space-y-3">
                @foreach($topBorrowers as $index => $borrower)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white {{ $index == 0 ? 'bg-yellow-500' : ($index == 1 ? 'bg-gray-400' : ($index == 2 ? 'bg-amber-600' : 'bg-gray-300')) }}">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $borrower->name }}</div>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-gray-900">{{ $borrower->borrow_requests_count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📋 Recent Activity</h3>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                @foreach($recentActivities as $activity)
                <div class="flex items-start gap-3 text-sm">
                    <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-gray-700">{{ $activity->description }}</p>
                        <p class="text-xs text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection