@extends('layouts.admin.admin')

@section('title', 'Penalties')
@section('page-title', 'Penalty Management')
@section('page-subtitle', 'Issue, track, and resolve penalties')

@section('content')
<div class="p-6">

    @if(session('success'))
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <span>✓ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm text-center">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Total</div>
            <div class="text-3xl font-extrabold text-gray-900">{{ $totalPenalties }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-red-100 shadow-sm text-center">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Unpaid</div>
            <div class="text-3xl font-extrabold text-red-600">{{ $unpaidCount }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-orange-100 shadow-sm text-center">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Outstanding</div>
            <div class="text-3xl font-extrabold text-orange-600">₱{{ number_format($unpaidTotal, 0) }}</div>
        </div>
        <div class="bg-white rounded-xl p-5 border border-green-100 shadow-sm text-center">
            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Collected</div>
            <div class="text-3xl font-extrabold text-green-600">₱{{ number_format($paidTotal, 0) }}</div>
        </div>
    </div>

    {{-- Tabs Row --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.penalties', ['tab' => 'unpaid']) }}" 
               class="px-5 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'unpaid' ? 'bg-red-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                🔴 Unpaid
                @if($unpaidCount > 0)
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $tab == 'unpaid' ? 'bg-red-400 text-red-900' : 'bg-red-100 text-red-700' }}">{{ $unpaidCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.penalties', ['tab' => 'paid']) }}" 
               class="px-5 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'paid' ? 'bg-green-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                ✅ Paid
            </a>
            <a href="{{ route('admin.penalties', ['tab' => 'waived']) }}" 
               class="px-5 py-2.5 rounded-xl text-sm font-semibold transition {{ $tab == 'waived' ? 'bg-gray-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Waived
            </a>
        </div>

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.penalties') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user..."
                    class="border border-gray-200 rounded-xl px-3 py-2 text-sm w-40 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
                <select name="type" class="border border-gray-200 rounded-xl px-3 py-2 text-sm">
                    <option value="">All Types</option>
                    <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Lost</option>
                    <option value="damaged" {{ request('type') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="overdue" {{ request('type') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-200">🔍</button>
            </form>
            <button onclick="openIssueModal()" class="px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition shadow-sm whitespace-nowrap">
                + Issue Penalty
            </button>
        </div>
    </div>

    {{-- Penalties List --}}
    @if($penalties->count() > 0)
    <div class="space-y-4">
        @foreach($penalties as $p)
        <div class="bg-white rounded-2xl border {{ $p->status == 'unpaid' ? 'border-red-200' : 'border-gray-100' }} shadow-sm overflow-hidden">
            <div class="p-5">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    
                    {{-- User + Restricted Badge --}}
                    <div class="flex items-center gap-3 sm:min-w-[180px]">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0 {{ optional($p->user)->status == 'restricted' ? 'bg-red-500' : 'bg-blue-500' }}">
                            {{ strtoupper(substr(optional($p->user)->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-gray-900 text-sm truncate">{{ optional($p->user)->name ?? 'Unknown' }}</div>
                            <div class="text-xs {{ optional($p->user)->status == 'restricted' ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                                {{ optional($p->user)->status == 'restricted' ? '⛔ Restricted' : '✓ Active' }}
                            </div>
                        </div>
                    </div>

                    {{-- Type + Reason --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            @php
                                $typeConfig = [
                                    'lost' => ['icon' => '🔴', 'class' => 'bg-red-100 text-red-700 border-red-200'],
                                    'damaged' => ['icon' => '🟠', 'class' => 'bg-orange-100 text-orange-700 border-orange-200'],
                                    'overdue' => ['icon' => '🟡', 'class' => 'bg-amber-100 text-amber-700 border-amber-200'],
                                ];
                                $tc = $typeConfig[$p->type] ?? ['icon' => '', 'class' => 'bg-gray-100 text-gray-600 border-gray-200'];
                            @endphp
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full border {{ $tc['class'] }} whitespace-nowrap">
                                {{ $tc['icon'] }} {{ strtoupper($p->type) }}
                            </span>
                            @php
                                $statusClass = [
                                    'unpaid' => 'bg-red-100 text-red-700',
                                    'paid' => 'bg-green-100 text-green-700',
                                    'waived' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $statusClass[$p->status] ?? 'bg-gray-100' }} whitespace-nowrap">
                                {{ strtoupper($p->status) }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-700">{{ $p->reason }}</div>
                        @if($p->borrowRequest && $p->borrowRequest->item)
                            <div class="text-xs text-gray-400 mt-0.5">Item: {{ $p->borrowRequest->item->name }}</div>
                        @endif
                        <div class="text-xs text-gray-400 mt-0.5">Issued: {{ $p->created_at ? $p->created_at->format('M d, Y') : 'N/A' }}</div>
                    </div>

                    {{-- Amount --}}
                    <div class="text-right sm:min-w-[120px]">
                        <div class="text-2xl font-extrabold {{ $p->status == 'unpaid' ? 'text-red-600' : 'text-green-600' }}">
                            ₱{{ number_format($p->amount, 2) }}
                        </div>
                        @if($p->status == 'paid')
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $p->paid_at ? $p->paid_at->format('M d') : '' }} · {{ strtoupper($p->payment_method ?? '') }}
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 sm:min-w-[140px] sm:justify-end">
                        @if($p->status === 'unpaid')
                            <button onclick="openPayModal({{ $p->id }})" 
                                class="px-4 py-2 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition whitespace-nowrap">
                                💵 Pay
                            </button>
                            <form action="{{ route('admin.penalties.waive', $p->id) }}" method="POST" onsubmit="return confirm('Waive this penalty?')">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-gray-400 text-white text-xs font-semibold rounded-lg hover:bg-gray-500 transition whitespace-nowrap">
                                    Waive
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
        <div class="text-5xl mb-4">✅</div>
        <p class="text-gray-500 text-lg">No penalties found</p>
    </div>
    @endif

    @if($penalties->hasPages())
    <div class="mt-6">{{ $penalties->links() }}</div>
    @endif
</div>

{{-- ISSUE PENALTY MODAL --}}
<div id="issueModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-lg mx-4 my-8 shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-bold">Issue New Penalty</h3>
            <button onclick="closeModal('issueModal')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form action="{{ route('admin.penalties.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select User</label>
                <select name="user_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                    <option value="">Choose user...</option>
                    @foreach(\App\Models\User::where('role', 'borrower')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="overdue">🟡 Overdue</option>
                        <option value="damaged">🟠 Damaged</option>
                        <option value="lost">🔴 Lost</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₱)</label>
                    <input type="number" name="amount" required step="0.01" min="0" 
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold" placeholder="0.00">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                <textarea name="reason" required rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm" placeholder="Describe the reason..."></textarea>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-sm text-red-700">
                ⚠️ This will restrict the user from borrowing until paid.
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('issueModal')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700">Issue Penalty & Restrict</button>
            </div>
        </form>
    </div>
</div>

{{-- PAY MODAL --}}
<div id="payModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-bold">Record Payment</h3>
            <button onclick="closeModal('payModal')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="payForm" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Method</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="setPayMethod('cash')" id="pay-cash" 
                        class="py-2.5 border-2 border-blue-500 bg-blue-50 rounded-xl text-sm font-medium">💵 Cash</button>
                    <button type="button" onclick="setPayMethod('gcash')" id="pay-gcash" 
                        class="py-2.5 border-2 border-gray-200 rounded-xl text-sm font-medium">📱 GCash</button>
                    <button type="button" onclick="setPayMethod('bank_transfer')" id="pay-bank" 
                        class="py-2.5 border-2 border-gray-200 rounded-xl text-sm font-medium">🏦 Bank</button>
                </div>
                <input type="hidden" name="payment_method" id="payMethod" value="cash">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reference</label>
                <input type="text" name="payment_reference" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono" placeholder="e.g. OR-001">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('payModal')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700">Confirm Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function openIssueModal() { document.getElementById('issueModal').classList.remove('hidden'); }
    function openPayModal(id) {
        document.getElementById('payForm').action = '/admin/penalties/' + id + '/pay';
        document.getElementById('payModal').classList.remove('hidden');
    }
    function setPayMethod(method) {
        document.getElementById('payMethod').value = method;
        ['cash', 'gcash', 'bank_transfer'].forEach(m => {
            document.getElementById('pay-' + m).classList.remove('border-blue-500', 'bg-blue-50');
            document.getElementById('pay-' + m).classList.add('border-gray-200');
        });
        document.getElementById('pay-' + method).classList.add('border-blue-500', 'bg-blue-50');
    }
</script>
@endsection