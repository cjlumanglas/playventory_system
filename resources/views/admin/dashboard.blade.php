@extends('layouts.admin.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back, ' . auth()->user()->name)

@section('content')
<div class="p-6">

    {{-- TOP STATS ROW --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer" onclick="window.location='{{ route('admin.items') }}'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Total Items</span>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-gray-900">{{ $totalItems }}</div>
            <div class="text-xs text-gray-400 mt-1">
                <span class="text-green-500 font-medium">{{ $availableItems }} available</span> · 
                <span class="text-blue-500 font-medium">{{ $borrowedItems }} borrowed</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer" onclick="window.location='{{ route('admin.requests') }}'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Pending Requests</span>
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-amber-600">{{ $pendingRequests }}</div>
            <div class="text-xs text-gray-400 mt-1">
                <span class="text-blue-500 font-medium">{{ $activeBorrows }}</span> currently active
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer" onclick="window.location='{{ route('admin.requests') }}?status=overdue'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Overdue Items</span>
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-red-600">{{ $overdueItems }}</div>
            <div class="text-xs text-gray-400 mt-1">Needs immediate action</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer" onclick="window.location='{{ route('admin.penalties') }}'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Unpaid Penalties</span>
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-purple-600">₱{{ number_format($unpaidAmount, 0) }}</div>
            <div class="text-xs text-gray-400 mt-1">{{ $unpaidPenalties }} unpaid penalties</div>
        </div>
    </div>

    {{-- SECONDARY STATS ROW --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-lg font-bold text-gray-900">{{ $todayBorrows }}</div>
            <div class="text-xs text-gray-500">Borrows Today</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-lg font-bold text-green-600">{{ $todayReturns }}</div>
            <div class="text-xs text-gray-500">Returns Today</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-lg font-bold text-emerald-600">₱{{ number_format($paidToday, 0) }}</div>
            <div class="text-xs text-gray-500">Collected Today</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center cursor-pointer" onclick="window.location='{{ route('admin.users') }}?status=restricted'">
            <div class="text-lg font-bold text-red-600">{{ $restrictedUsers }}</div>
            <div class="text-xs text-gray-500">Restricted Users</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- ============================================ --}}
        {{-- LEFT: PENDING REQUESTS + WEEKLY CHART --}}
        {{-- ============================================ --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Pending Requests Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <span class="w-2 h-2 bg-amber-400 rounded-full"></span>
                        Pending Borrow Requests
                    </h3>
                    <a href="{{ route('admin.requests') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All →</a>
                </div>
                @if($recentRequests->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Requester</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Item</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Type</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">When</th>
                                <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentRequests as $req)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-600">
                                            {{ strtoupper(substr($req->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $req->user->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $req->item->name ?? 'Unknown Item' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-medium bg-gray-100 text-gray-700 px-2 py-1 rounded-full">
                                        {{ ucfirst($req->item->type ?? 'N/A') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $req->created_at ? $req->created_at->diffForHumans() : 'Just now' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition">
                                                Approve
                                            </button>
                                        </form>
                                        <button onclick="rejectRequest({{ $req->id }})" class="px-3 py-1.5 bg-red-500 text-white text-xs font-semibold rounded-lg hover:bg-red-600 transition">
                                            Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="px-6 py-12 text-center text-gray-400">
                    <div class="text-3xl mb-2">✅</div>
                    <p>No pending requests</p>
                </div>
                @endif
            </div>

            {{-- Weekly Trend Mini Chart --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📈 Borrow Activity (Last 7 Days)</h3>
                <div class="flex items-end gap-3 h-32">
                    @php $maxWeekly = max($weeklyData) ?: 1; @endphp
                    @foreach($weeklyData as $index => $count)
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <span class="text-xs font-bold text-gray-700">{{ $count }}</span>
                        <div class="w-full bg-blue-500 rounded-t-lg transition-all hover:bg-blue-600 cursor-pointer" 
                             style="height: {{ ($count / $maxWeekly) * 100 }}%; min-height: 4px;"
                             title="{{ $weeklyLabels[$index] }}: {{ $count }} borrows">
                        </div>
                        <span class="text-xs text-gray-400">{{ $weeklyLabels[$index] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- RIGHT SIDEBAR --}}
        {{-- ============================================ --}}
        <div class="space-y-6">
            
            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">⚡ Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.pos') }}" class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition group">
                        <span class="text-xl">🛒</span>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">POS Counter</div>
                            <div class="text-xs text-gray-400">Quick borrow & return</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('admin.items.create') }}" class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition group">
                        <span class="text-xl">➕</span>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">Add New Item</div>
                            <div class="text-xs text-gray-400">Add to inventory</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('admin.requests') }}" class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition group">
                        <span class="text-xl">📋</span>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">Review Requests</div>
                            <div class="text-xs text-gray-400">{{ $pendingRequests }} pending</div>
                        </div>
                        <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingRequests }}</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition group">
                        <span class="text-xl">👥</span>
                        <div class="flex-1">
                            <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition">Manage Users</div>
                            <div class="text-xs text-gray-400">{{ $totalUsers }} borrowers</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            {{-- Popular Items --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">🔥 Popular Items</h3>
                @if($popularItems->count() > 0)
                <div class="space-y-3">
                    @foreach($popularItems as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm">
                                @if($item->type == 'game') 🎮
                                @elseif($item->type == 'console') 🕹️
                                @else 🎧
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900 truncate max-w-[130px]" title="{{ $item->name }}">{{ $item->name }}</div>
                                <div class="text-xs text-gray-400">{{ $item->borrow_count }}x borrowed</div>
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $item->borrow_count > 15 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $item->borrow_count > 15 ? 'Hot' : 'Regular' }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400 text-center py-4">No items yet</p>
                @endif
            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📝 Recent Activity</h3>
                @if($recentActivities->count() > 0)
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @foreach($recentActivities as $activity)
                    <div class="flex items-start gap-3 text-sm">
                        <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-700 truncate">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $activity->user->name ?? 'System' }} · 
                                {{ $activity->created_at ? $activity->created_at->diffForHumans() : 'Just now' }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400 text-center py-4">No recent activity</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function rejectRequest(id) {
        if (confirm('Reject this borrow request?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/requests/' + id + '/reject';
            form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="reason" value="Rejected from dashboard">';
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection