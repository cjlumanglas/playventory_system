@extends('layouts.admin.admin')

@section('title', 'POS Counter')
@section('page-title', 'POS Counter')
@section('page-subtitle', now()->format('l, F d, Y • h:i A'))

@section('content')
<div class="p-4 h-full flex flex-col gap-4" style="height: calc(100vh - 130px);">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-white font-bold ml-4">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm flex justify-between items-center">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-white font-bold ml-4">&times;</button>
        </div>
    @endif

    {{-- Payment Success --}}
    @if(session('payment_success'))
        <div class="bg-emerald-500 text-white px-4 py-3 rounded-lg text-sm flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="font-bold">✅ PAID: ₱{{ number_format(session('amount_paid'), 2) }}</span>
                <span>Tendered: ₱{{ number_format(session('amount_tendered'), 2) }}</span>
                <span class="text-yellow-200 font-bold">Change: ₱{{ number_format(session('change'), 2) }}</span>
                <span class="text-emerald-100 text-xs">Ref: {{ session('reference') }}</span>
            </div>
            <button onclick="printPaymentReceipt('{{ session('penalty_id') }}')" class="px-3 py-1 bg-white text-emerald-700 rounded text-xs font-semibold hover:bg-emerald-50">🖨️ Print</button>
        </div>
    @endif

    {{-- Stats Bar --}}
    <div class="flex gap-4 text-xs">
        <div class="bg-white rounded-lg px-4 py-2 border border-gray-200 flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
            <span class="text-gray-500">Today Borrows:</span>
            <span class="font-bold text-gray-900">{{ $todayBorrows }}</span>
        </div>
        <div class="bg-white rounded-lg px-4 py-2 border border-gray-200 flex items-center gap-2">
            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
            <span class="text-gray-500">Returns:</span>
            <span class="font-bold text-gray-900">{{ $todayReturns }}</span>
        </div>
        <div class="bg-white rounded-lg px-4 py-2 border border-gray-200 flex items-center gap-2">
            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
            <span class="text-gray-500">Collections:</span>
            <span class="font-bold text-gray-900">₱{{ number_format($todayPayments, 2) }}</span>
        </div>
    </div>

    {{-- Main Grid: 4 Cards Side by Side --}}
    <div class="grid grid-cols-4 gap-4 flex-1">
        
        {{-- 1. QUICK BORROW --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col">
            <div class="px-4 py-3 border-b border-gray-100 bg-blue-50/50 rounded-t-xl">
                <h3 class="text-sm font-bold text-blue-700 flex items-center gap-2">📤 Quick Borrow</h3>
            </div>
            <form action="{{ route('admin.pos.quick-borrow') }}" method="POST" class="p-4 flex flex-col gap-3 flex-1">
                @csrf
                <select name="user_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs">
                    <option value="">Customer...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <select name="item_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs" onchange="updateItemCost(this)">
                    <option value="">Item...</option>
                    @foreach($availableItems as $item)
                        <option value="{{ $item->id }}" data-cost="{{ $item->replacement_cost }}" data-serial="{{ $item->serial_number }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <div id="selectedItemInfo" class="bg-gray-50 rounded-lg p-2 text-xs hidden">
                    <div class="flex justify-between"><span class="text-gray-500">Replacement:</span><span class="font-bold" id="itemCostDisplay">₱0</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Due:</span><span class="font-medium">{{ now()->addDays(3)->format('M d') }}</span></div>
                </div>
                <button type="submit" class="mt-auto w-full py-2.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition">Borrow Item</button>
            </form>
        </div>

        {{-- 2. QUICK RETURN --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col">
            <div class="px-4 py-3 border-b border-gray-100 bg-green-50/50 rounded-t-xl">
                <h3 class="text-sm font-bold text-green-700 flex items-center gap-2">📥 Quick Return</h3>
            </div>
            <form action="{{ route('admin.pos.quick-return') }}" method="POST" class="p-4 flex flex-col gap-3 flex-1">
                @csrf
                <select name="borrow_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs" onchange="updateReturnInfo(this)">
                    <option value="">Active borrow...</option>
                    @foreach($activeBorrows as $borrow)
                        @php $isOverdue = $borrow->due_date && Carbon\Carbon::parse($borrow->due_date)->lt(now()); @endphp
                        <option value="{{ $borrow->id }}" data-user="{{ $borrow->user->name }}" data-item="{{ $borrow->item->name }}" data-overdue="{{ $isOverdue }}">
                            {{ $borrow->user->name }} • {{ Str::limit($borrow->item->name, 15) }} {{ $isOverdue ? '⚠️' : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <label class="flex-1 border rounded-lg p-2 text-center cursor-pointer text-xs cond-btn" data-cond="good" onclick="selectCond('good')">✅ Good</label>
                    <label class="flex-1 border rounded-lg p-2 text-center cursor-pointer text-xs cond-btn" data-cond="fair" onclick="selectCond('fair')">⚠️ Fair</label>
                    <label class="flex-1 border rounded-lg p-2 text-center cursor-pointer text-xs cond-btn" data-cond="damaged" onclick="selectCond('damaged')">🔴 Damage</label>
                </div>
                <input type="hidden" name="condition_after" id="conditionAfter" value="good">
                <button type="submit" class="mt-auto w-full py-2.5 bg-green-600 text-white text-xs font-bold rounded-lg hover:bg-green-700 transition">Return Item</button>
            </form>
        </div>

        {{-- 3. PAY PENALTY --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col">
            <div class="px-4 py-3 border-b border-gray-100 bg-red-50/50 rounded-t-xl">
                <h3 class="text-sm font-bold text-red-700 flex items-center gap-2">💰 Pay Penalty</h3>
            </div>
            <form action="{{ route('admin.pos.pay-penalty') }}" method="POST" class="p-4 flex flex-col gap-3 flex-1">
                @csrf
                <select name="penalty_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs" onchange="updatePenaltyInfo(this)">
                    <option value="">Unpaid penalty...</option>
                    @foreach($unpaidPenalties as $penalty)
                        <option value="{{ $penalty->id }}" data-user="{{ $penalty->user->name }}" data-amount="{{ $penalty->amount }}" data-type="{{ $penalty->type }}">
                            {{ $penalty->user->name }} • ₱{{ number_format($penalty->amount, 0) }}
                        </option>
                    @endforeach
                </select>
                <div class="flex gap-1 pay-methods">
                    <label class="flex-1 border rounded p-1.5 text-center cursor-pointer text-xs pay-btn" data-method="cash" onclick="selectPay('cash')">💵</label>
                    <label class="flex-1 border rounded p-1.5 text-center cursor-pointer text-xs pay-btn" data-method="gcash" onclick="selectPay('gcash')">📱</label>
                    <label class="flex-1 border rounded p-1.5 text-center cursor-pointer text-xs pay-btn" data-method="bank_transfer" onclick="selectPay('bank')">🏦</label>
                </div>
                <input type="hidden" name="payment_method" id="payMethod" value="cash">
                <input type="number" name="amount_tendered" required step="0.01" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-bold" placeholder="Tendered amount" id="amountTendered" oninput="calcChange()">
                <div id="changeRow" class="text-xs hidden"><span id="changeText"></span></div>
                <button type="submit" class="mt-auto w-full py-2.5 bg-red-600 text-white text-xs font-bold rounded-lg hover:bg-red-700 transition">Pay Penalty</button>
            </form>
        </div>

        {{-- 4. REPORT LOST + RESOLVE --}}
        <div class="flex flex-col gap-4">
            
            {{-- Report Lost --}}
            <div class="bg-white rounded-xl border border-red-200 shadow-sm flex flex-col">
                <div class="px-4 py-3 border-b border-red-100 bg-red-50/30 rounded-t-xl">
                    <h3 class="text-sm font-bold text-red-700 flex items-center gap-2">🔴 Report Lost</h3>
                </div>
                <form action="{{ route('admin.pos.report-lost') }}" method="POST" class="p-4 flex flex-col gap-3">
                    @csrf
                    <select name="borrow_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs">
                        <option value="">Select borrow...</option>
                        @foreach($activeBorrows as $borrow)
                            <option value="{{ $borrow->id }}">{{ Str::limit($borrow->user->name, 12) }} • {{ Str::limit($borrow->item->name, 12) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full py-2 bg-red-600 text-white text-xs font-bold rounded-lg hover:bg-red-700 transition">Report Lost + Penalty</button>
                </form>
            </div>

            {{-- Resolve Replacement --}}
            <div class="bg-white rounded-xl border border-green-200 shadow-sm flex flex-col">
                <div class="px-4 py-3 border-b border-green-100 bg-green-50/30 rounded-t-xl">
                    <h3 class="text-sm font-bold text-green-700 flex items-center gap-2">🔄 Resolve</h3>
                </div>
                <form action="{{ route('admin.pos.mark-replaced') }}" method="POST" class="p-4 flex flex-col gap-3">
                    @csrf
                    <select name="item_id" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs">
                        <option value="">Lost/damaged item...</option>
                        @php $lostItems = \App\Models\Item::whereIn('status', ['lost', 'damaged'])->get(); @endphp
                        @foreach($lostItems as $li)
                            <option value="{{ $li->id }}">{{ Str::limit($li->name, 25) }}</option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <label class="flex-1 border rounded p-1.5 text-center cursor-pointer text-xs repl-btn" data-type="replaced" onclick="selectRepl('replaced')">🔄 Replaced</label>
                        <label class="flex-1 border rounded p-1.5 text-center cursor-pointer text-xs repl-btn" data-type="refund" onclick="selectRepl('refund')">💰 Refund</label>
                    </div>
                    <input type="hidden" name="replacement_type" id="replacementType" value="replaced">
                    <input type="text" name="new_serial" id="newSerialInput" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs font-mono" placeholder="New serial #">
                    <button type="submit" class="w-full py-2 bg-green-600 text-white text-xs font-bold rounded-lg hover:bg-green-700 transition">Resolve Item</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Active Borrows Compact Table --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-2 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
            <h3 class="text-xs font-bold text-gray-700">Active Borrows ({{ $activeBorrows->count() }})</h3>
        </div>
        <div class="overflow-x-auto max-h-40">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 sticky top-0">
                    <tr>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Customer</th>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Item</th>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Due</th>
                        <th class="text-center px-4 py-2 text-gray-500 font-medium">Status</th>
                        <th class="text-center px-4 py-2 text-gray-500 font-medium">Act</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($activeBorrows as $b)
                    @php $isOverdue = $b->due_date && Carbon\Carbon::parse($b->due_date)->lt(now()); @endphp
                    <tr class="hover:bg-gray-50 {{ $isOverdue ? 'bg-red-50/30' : '' }}">
                        <td class="px-4 py-2 font-medium">{{ $b->user->name }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ Str::limit($b->item->name, 25) }}</td>
                        <td class="px-4 py-2 {{ $isOverdue ? 'text-red-600 font-bold' : 'text-gray-500' }}">{{ $b->due_date->format('M d') }}</td>
                        <td class="px-4 py-2 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isOverdue ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">{{ $isOverdue ? 'OVERDUE' : 'Active' }}</span></td>
                        <td class="px-4 py-2 text-center">
                            <button onclick="quickReturnById({{ $b->id }})" class="text-green-600 hover:text-green-700 font-medium">Return</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="printArea" style="display:none;"></div>

<script>
    // Initialize defaults
    document.querySelector('[data-cond="good"]').classList.add('border-blue-500', 'bg-blue-50');
    document.querySelector('[data-method="cash"]').classList.add('border-blue-500', 'bg-blue-50');
    document.querySelector('[data-type="replaced"]').classList.add('border-green-500', 'bg-green-50');

    function selectCond(cond) {
        document.getElementById('conditionAfter').value = cond;
        document.querySelectorAll('.cond-btn').forEach(b => b.classList.remove('border-blue-500', 'bg-blue-50'));
        document.querySelector(`[data-cond="${cond}"]`).classList.add('border-blue-500', 'bg-blue-50');
    }

    function selectPay(method) {
        const map = {cash: 'cash', gcash: 'gcash', bank: 'bank_transfer'};
        document.getElementById('payMethod').value = map[method];
        document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('border-blue-500', 'bg-blue-50'));
        document.querySelector(`[data-method="${method}"]`).classList.add('border-blue-500', 'bg-blue-50');
    }

    function selectRepl(type) {
        document.getElementById('replacementType').value = type;
        document.querySelectorAll('.repl-btn').forEach(b => b.classList.remove('border-green-500', 'bg-green-50', 'border-blue-500', 'bg-blue-50'));
        document.querySelector(`[data-type="${type}"]`).classList.add(type === 'replaced' ? 'border-green-500 bg-green-50' : 'border-blue-500 bg-blue-50');
        document.getElementById('newSerialInput').style.display = type === 'replaced' ? 'block' : 'none';
    }

    function updateItemCost(sel) {
        const opt = sel.options[sel.selectedIndex];
        const info = document.getElementById('selectedItemInfo');
        if (opt.value && opt.dataset.cost) {
            info.classList.remove('hidden');
            document.getElementById('itemCostDisplay').textContent = '₱' + parseFloat(opt.dataset.cost).toFixed(0);
        } else {
            info.classList.add('hidden');
        }
    }

    function updateReturnInfo(sel) {
        // Visual feedback handled by CSS
    }

    function updatePenaltyInfo(sel) {
        const opt = sel.options[sel.selectedIndex];
        if (opt.value && opt.dataset.amount) {
            document.getElementById('amountTendered').value = opt.dataset.amount;
            document.getElementById('amountTendered').placeholder = '₱' + parseFloat(opt.dataset.amount).toFixed(2);
            calcChange();
        }
    }

    function calcChange() {
        const sel = document.getElementById('penalty_id')?.options?.[document.getElementById('penalty_id')?.selectedIndex];
        const tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
        const due = parseFloat(sel?.dataset?.amount) || 0;
        const change = tendered - due;
        const row = document.getElementById('changeRow');
        if (tendered > 0 && change >= 0) {
            row.classList.remove('hidden');
            document.getElementById('changeText').innerHTML = 'Change: <b>₱' + change.toFixed(2) + '</b>';
            row.className = 'text-xs text-green-600';
        } else if (tendered > 0 && change < 0) {
            row.classList.remove('hidden');
            document.getElementById('changeText').innerHTML = 'Short: <b>₱' + Math.abs(change).toFixed(2) + '</b>';
            row.className = 'text-xs text-red-600';
        } else {
            row.classList.add('hidden');
        }
    }

    function quickReturnById(id) {
        const sel = document.querySelector('select[name="borrow_id"]');
        sel.value = id;
        sel.dispatchEvent(new Event('change'));
    }

    async function printPaymentReceipt(id) {
        try {
            const res = await fetch('/admin/pos/receipt/penalty/' + id);
            const html = await res.text();
            document.getElementById('printArea').innerHTML = html;
            const win = window.open('', '_blank', 'width=400,height=600');
            win.document.write(html);
            win.document.close();
            setTimeout(() => win.print(), 300);
        } catch(e) {}
    }
</script>
@endsection