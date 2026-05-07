@extends('layouts.borrower.borrower')

@section('title', 'Browse Catalog')
@section('page-title', 'Browse Catalog')
@section('page-subtitle', 'Find games and consoles available for borrowing')

@section('content')
<div class="p-6">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <div class="flex items-center gap-2"><span>✓</span><span>{{ session('success') }}</span></div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <div class="flex items-center gap-2"><span>✕</span><span>{{ session('error') }}</span></div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif

    {{-- Restriction Warning --}}
    @if($isRestricted)
        <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-r-xl mb-6">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⛔</span>
                <div>
                    <h3 class="font-bold text-red-800">Account Restricted</h3>
                    <p class="text-sm text-red-600 mt-1">You have <strong>₱{{ number_format($unpaidPenalties, 2) }}</strong> in unpaid penalties.</p>
                    <p class="text-sm text-red-600">Borrowing is disabled until all penalties are settled.</p>
                    <a href="{{ route('borrower.my-requests') }}" class="inline-block mt-3 text-sm font-semibold text-red-700 hover:text-red-800 underline">
                        View My Penalties →
                    </a>
                </div>
            </div>
        </div>
    @endif

    @include('borrower.partials.reminders')

    {{-- Quick Stats --}}
    <div class="flex items-center gap-6 mb-8 text-sm">
        <div class="flex items-center gap-2">
            <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
            <span class="text-gray-500">Available Items:</span>
            <strong class="text-gray-900">{{ $games->count() + $consoles->count() + $accessories->count() }}</strong>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div>
            <span class="text-gray-500">Your Active Borrows:</span>
            <strong class="text-gray-900">{{ $activeBorrows }}/3</strong>
        </div>
        <a href="{{ route('borrower.my-requests') }}" class="ml-auto text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center gap-1">
            My Requests →
        </a>
    </div>

    {{-- GAMES SECTION --}}
    @if($games->count() > 0)
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-5">
            <span class="text-2xl">🎮</span>
            <h2 class="text-xl font-extrabold text-gray-900">Games</h2>
            <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full">{{ $games->count() }}</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($games as $item)
                @include('borrower.partials.item-card', ['item' => $item, 'isRestricted' => $isRestricted])
            @endforeach
        </div>
    </div>
    @endif

    {{-- CONSOLES SECTION --}}
    @if($consoles->count() > 0)
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-5">
            <span class="text-2xl">🕹️</span>
            <h2 class="text-xl font-extrabold text-gray-900">Consoles</h2>
            <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full">{{ $consoles->count() }}</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($consoles as $item)
                @include('borrower.partials.item-card', ['item' => $item, 'isRestricted' => $isRestricted])
            @endforeach
        </div>
    </div>
    @endif

    {{-- ACCESSORIES SECTION --}}
    @if($accessories->count() > 0)
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-5">
            <span class="text-2xl">🎧</span>
            <h2 class="text-xl font-extrabold text-gray-900">Accessories</h2>
            <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full">{{ $accessories->count() }}</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($accessories as $item)
                @include('borrower.partials.item-card', ['item' => $item, 'isRestricted' => $isRestricted])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Empty State --}}
    @if($games->count() == 0 && $consoles->count() == 0 && $accessories->count() == 0)
    <div class="text-center py-20">
        <div class="text-6xl mb-4">📦</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No Items Available</h3>
        <p class="text-gray-500">Check back later for new items to borrow.</p>
    </div>
    @endif
</div>

{{-- ITEM PREVIEW MODAL --}}
<div id="previewModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4" onclick="closePreview()">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden" onclick="event.stopPropagation()">
        <div id="previewContent" class="max-h-[80vh] overflow-y-auto">
            <div class="text-center py-12 text-gray-400">Loading...</div>
        </div>
    </div>
</div>

<script>
    async function openPreview(id) {
        document.getElementById('previewModal').classList.remove('hidden');
        document.getElementById('previewContent').innerHTML = '<div class="text-center py-12 text-gray-400">Loading...</div>';
        try {
            const res = await fetch('/borrower/item/' + id);
            const html = await res.text();
            document.getElementById('previewContent').innerHTML = html;
        } catch(e) {
            document.getElementById('previewContent').innerHTML = '<div class="text-center py-12 text-red-500">Failed to load item details</div>';
        }
    }
    function closePreview() {
        document.getElementById('previewModal').classList.add('hidden');
    }
</script>
@endsection