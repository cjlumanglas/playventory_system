@extends('layouts.admin.admin')

@section('title', 'Borrow Requests')
@section('page-title', 'Borrow Requests')
@section('page-subtitle', 'Manage all borrow transactions')

@section('content')
<div class="p-6">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <span>✓ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <span>✕ {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif

    {{-- Tabs --}}
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <a href="{{ route('admin.requests', ['tab' => 'pending']) }}" 
           class="px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'pending' ? 'bg-amber-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            ⏳ Pending 
            @if($counts['pending'] > 0)
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab == 'pending' ? 'bg-amber-400 text-amber-900' : 'bg-amber-100 text-amber-700' }}">{{ $counts['pending'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.requests', ['tab' => 'active']) }}" 
           class="px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'active' ? 'bg-blue-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            📤 Active 
            @if($counts['active'] > 0)
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab == 'active' ? 'bg-blue-400 text-blue-900' : 'bg-blue-100 text-blue-700' }}">{{ $counts['active'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.requests', ['tab' => 'overdue']) }}" 
           class="px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'overdue' ? 'bg-red-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            ⚠️ Overdue 
            @if($counts['overdue'] > 0)
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab == 'overdue' ? 'bg-red-400 text-red-900' : 'bg-red-100 text-red-700' }}">{{ $counts['overdue'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.requests', ['tab' => 'returned']) }}" 
           class="px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'returned' ? 'bg-green-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            ✅ Returned
            @if($counts['returned'] > 0)
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab == 'returned' ? 'bg-green-400 text-green-900' : 'bg-green-100 text-green-700' }}">{{ $counts['returned'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.requests', ['tab' => 'rejected']) }}" 
           class="px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'rejected' ? 'bg-gray-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            ✕ Rejected
        </a>

        <div class="flex-1"></div>

        <form action="{{ route('admin.requests') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                class="border border-gray-200 rounded-xl px-3 py-2 text-sm w-44 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
            <button type="submit" class="px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-200">🔍</button>
        </form>
    </div>

    {{-- Requests List --}}
    @if($requests->count() > 0)
    <div class="space-y-3">
        @foreach($requests as $req)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                
                {{-- User --}}
                <div class="flex items-center gap-3 min-w-[180px]">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold text-white {{ optional($req->user)->status == 'restricted' ? 'bg-red-500' : 'bg-blue-500' }}">
                        {{ strtoupper(substr(optional($req->user)->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{ optional($req->user)->name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-400">{{ optional($req->user)->email ?? '' }}</div>
                    </div>
                </div>

                {{-- Arrow --}}
                <div class="hidden lg:block text-gray-300">→</div>

                {{-- Item --}}
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center text-lg">
                        @if(optional($req->item)->type == 'game') 🎮
                        @elseif(optional($req->item)->type == 'console') 🕹️
                        @else 🎧
                        @endif
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{ optional($req->item)->name ?? 'Unknown Item' }}</div>
                        <div class="text-xs text-gray-400">
                            {{ ucfirst(optional($req->item)->type ?? 'N/A') }} · {{ optional($req->item)->platform ?? 'N/A' }}
                            @if(optional($req->item)->serial_number)
                                · <span class="font-mono">{{ $req->item->serial_number }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Dates --}}
                <div class="flex items-center gap-4 text-xs">
                    <div class="text-center">
                        <div class="text-gray-400">Requested</div>
                        <div class="font-medium">{{ $req->created_at ? $req->created_at->format('M d, h:i A') : 'N/A' }}</div>
                    </div>
                    @if($req->due_date)
                    <div class="text-center">
                        <div class="text-gray-400">Due</div>
                        <div class="font-medium {{ $req->due_date < now() && in_array($req->status, ['borrowed', 'overdue']) ? 'text-red-600 font-bold' : '' }}">
                            {{ $req->due_date->format('M d') }}
                        </div>
                    </div>
                    @endif
                    @if($req->returned_at)
                    <div class="text-center">
                        <div class="text-gray-400">Returned</div>
                        <div class="font-medium text-green-600">{{ $req->returned_at->format('M d') }}</div>
                    </div>
                    @endif
                </div>

                {{-- Status --}}
                @php
                    $badges = [
                        'pending' => 'bg-amber-100 text-amber-700',
                        'borrowed' => 'bg-blue-100 text-blue-700',
                        'overdue' => 'bg-red-100 text-red-700',
                        'returned' => 'bg-green-100 text-green-700',
                        'rejected' => 'bg-gray-100 text-gray-600',
                        'cancelled' => 'bg-gray-100 text-gray-500',
                    ];
                @endphp
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badges[$req->status] ?? 'bg-gray-100' }}">
                    {{ strtoupper($req->status) }}
                </span>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    @if($req->status === 'pending')
                        <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                            @csrf
                            <button class="px-3 py-1.5 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition">Approve</button>
                        </form>
                        <button onclick="openRejectModal({{ $req->id }})" class="px-3 py-1.5 bg-red-500 text-white text-xs font-semibold rounded-lg hover:bg-red-600 transition">Reject</button>
                    @endif
                    @if(in_array($req->status, ['borrowed', 'overdue']))
                        <button onclick="openReturnModal({{ $req->id }})" class="px-3 py-1.5 bg-blue-500 text-white text-xs font-semibold rounded-lg hover:bg-blue-600 transition">Return</button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
        <div class="text-5xl mb-4">
            @if($tab == 'pending') 📋
            @elseif($tab == 'active') 📤
            @elseif($tab == 'overdue') ⚠️
            @elseif($tab == 'returned') ✅
            @else 📋
            @endif
        </div>
        <p class="text-gray-500 text-lg">No {{ $tab }} requests found</p>
    </div>
    @endif

    @if($requests->hasPages())
    <div class="mt-6">{{ $requests->links() }}</div>
    @endif
</div>

{{-- REJECT MODAL --}}
<div id="rejectModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-bold">Reject Request</h3>
            <button onclick="closeModal('rejectModal')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="rejectForm" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                <select name="reason" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm mb-2">
                    <option value="">Select reason...</option>
                    <option value="Item already borrowed">Item already borrowed</option>
                    <option value="User has penalties">User has unpaid penalties</option>
                    <option value="Item under maintenance">Item under maintenance</option>
                    <option value="Other">Other</option>
                </select>
                <textarea name="reason" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm" placeholder="Or type custom reason..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('rejectModal')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600">Reject Request</button>
            </div>
        </form>
    </div>
</div>

{{-- RETURN MODAL --}}
<div id="returnModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-bold">Process Return</h3>
            <button onclick="closeModal('returnModal')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="returnForm" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Condition After Return</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="setCondition('good')" id="ret-good" class="py-3 border-2 border-green-500 bg-green-50 rounded-xl text-sm font-medium">✓ Good</button>
                    <button type="button" onclick="setCondition('fair')" id="ret-fair" class="py-3 border-2 border-gray-200 rounded-xl text-sm font-medium">⚠ Fair</button>
                    <button type="button" onclick="setCondition('damaged')" id="ret-damaged" class="py-3 border-2 border-gray-200 rounded-xl text-sm font-medium">✕ Damaged</button>
                </div>
                <input type="hidden" name="condition_after" id="returnCondition" value="good">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('returnModal')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700">Confirm Return</button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function openRejectModal(id) {
        document.getElementById('rejectForm').action = '/admin/requests/' + id + '/reject';
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function openReturnModal(id) {
        document.getElementById('returnForm').action = '/admin/requests/' + id + '/return';
        document.getElementById('returnModal').classList.remove('hidden');
    }
    function setCondition(cond) {
        document.getElementById('returnCondition').value = cond;
        ['good', 'fair', 'damaged'].forEach(c => {
            const btn = document.getElementById('ret-' + c);
            btn.classList.remove('border-green-500', 'bg-green-50', 'border-yellow-500', 'bg-yellow-50', 'border-red-500', 'bg-red-50');
            btn.classList.add('border-gray-200');
        });
        const colors = {good: ['border-green-500', 'bg-green-50'], fair: ['border-yellow-500', 'bg-yellow-50'], damaged: ['border-red-500', 'bg-red-50']};
        document.getElementById('ret-' + cond).classList.add(...colors[cond]);
    }
</script>
@endsection