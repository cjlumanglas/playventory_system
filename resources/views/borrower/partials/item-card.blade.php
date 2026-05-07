<div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden group cursor-pointer" onclick="openPreview({{ $item->id }})">
    
    {{-- Image Area --}}
    <div class="h-32 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
        @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
        @else
            <span class="text-4xl">
                @if($item->type == 'game') 🎮
                @elseif($item->type == 'console') 🕹️
                @else 🎧
                @endif
            </span>
        @endif
        
        {{-- Available Badge --}}
        <span class="absolute top-2 right-2 text-[10px] font-bold bg-green-500 text-white px-2 py-0.5 rounded-full">
            AVAILABLE
        </span>
        
        {{-- Platform Badge --}}
        @if($item->platform)
        <span class="absolute top-2 left-2 text-[10px] font-medium bg-black/40 text-white px-2 py-0.5 rounded-full">
            {{ $item->platform }}
        </span>
        @endif
    </div>

    {{-- Info --}}
    <div class="p-4">
        <h3 class="font-bold text-gray-900 text-sm truncate mb-2" title="{{ $item->name }}">
            {{ $item->name }}
        </h3>
        
        <div class="flex items-center gap-1.5 mb-3">
            <span class="text-[10px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">
                {{ ucfirst($item->type) }}
            </span>
            <span class="text-[10px] font-medium text-gray-400">
                {{ $item->category->name ?? '' }}
            </span>
        </div>

        <div class="flex items-center justify-between text-xs">
            <span class="text-gray-500">
                <span class="{{ $item->condition == 'good' ? 'text-green-600' : 'text-amber-600' }} font-medium">
                    {{ ucfirst($item->condition) }}
                </span>
            </span>
            <span class="font-bold text-gray-900">₱{{ number_format($item->replacement_cost, 0) }}</span>
        </div>

        {{-- Borrow Button --}}
        <div class="mt-3 flex gap-2">
            <button onclick="event.stopPropagation(); openPreview({{ $item->id }})" 
                class="flex-1 py-2 border border-gray-200 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-50 transition">
                Details
            </button>
            @if(!$isRestricted)
                <form action="{{ route('borrower.borrow', $item->id) }}" method="POST" class="flex-1" onclick="event.stopPropagation()">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition">
                        Borrow
                    </button>
                </form>
            @else
                <button disabled class="flex-1 py-2 bg-gray-300 text-gray-500 text-xs font-semibold rounded-lg cursor-not-allowed">
                    Restricted
                </button>
            @endif
        </div>
    </div>
</div>