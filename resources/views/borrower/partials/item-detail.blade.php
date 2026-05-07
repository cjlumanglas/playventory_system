<div>
    <div class="flex items-center justify-between p-6 border-b">
        <h3 class="text-lg font-bold text-gray-900">{{ $item->name }}</h3>
        <button onclick="closePreview()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
    </div>

    {{-- Item Image --}}
    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
        @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
        @else
            <span class="text-6xl">
                @if($item->type == 'game') 🎮
                @elseif($item->type == 'console') 🕹️
                @else 🎧
                @endif
            </span>
        @endif
    </div>

    <div class="p-6 space-y-5">
        {{-- Basic Info --}}
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-medium bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">{{ ucfirst($item->type) }}</span>
                @if($item->platform)
                    <span class="text-xs font-medium bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ $item->platform }}</span>
                @endif
                <span class="text-xs font-medium bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Available</span>
            </div>
            <p class="text-sm text-gray-500">{{ $item->category->name ?? '' }}</p>
        </div>

        {{-- Details Grid --}}
        <div class="grid grid-cols-2 gap-4 bg-gray-50 rounded-xl p-4">
            <div>
                <div class="text-xs text-gray-400">Condition</div>
                <div class="font-semibold {{ $item->condition == 'good' ? 'text-green-600' : 'text-amber-600' }}">
                    {{ ucfirst($item->condition) }}
                </div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Replacement Cost</div>
                <div class="font-bold text-lg text-gray-900">₱{{ number_format($item->replacement_cost, 2) }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Times Borrowed</div>
                <div class="font-semibold">{{ $item->borrow_count }}x</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Serial Number</div>
                <div class="font-mono text-sm">{{ $item->serial_number ?? 'N/A' }}</div>
            </div>
        </div>

        {{-- Description --}}
        @if($item->description)
            <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600">
                {{ $item->description }}
            </div>
        @endif

        {{-- Borrowing Terms --}}
        <div class="bg-blue-50 rounded-xl p-4 text-sm">
            <h4 class="font-semibold text-blue-800 mb-2">📋 Borrowing Terms</h4>
            <ul class="space-y-1 text-blue-700 text-xs">
                <li>• 3-day borrowing period</li>
                <li>• ₱50/day late return fee</li>
                <li>• Full replacement cost for lost items</li>
                <li>• Damage assessed case-by-case</li>
            </ul>
        </div>

        {{-- Action Button --}}
        @php $user = auth()->user(); @endphp
        @if($user->status !== 'restricted')
            <form action="{{ route('borrower.borrow', $item->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                    Borrow This Item
                </button>
            </form>
        @else
            <div class="bg-red-50 text-red-700 text-sm text-center py-3 rounded-xl font-semibold">
                ⛔ Account Restricted — Cannot Borrow
            </div>
        @endif
    </div>
</div>