@php
    $user = auth()->user();
    $activeBorrows = \App\Models\BorrowRequest::with('item')
        ->where('user_id', $user->id)
        ->whereIn('status', ['borrowed', 'overdue'])
        ->get();
    
    $dueSoon = $activeBorrows->filter(function($b) {
        return $b->due_date && $b->due_date->diffInDays(now()) <= 1 && $b->status == 'borrowed';
    });
    
    $overdue = $activeBorrows->filter(function($b) {
        return $b->status == 'overdue' || ($b->due_date && $b->due_date < now());
    });
@endphp

@if($dueSoon->count() > 0 || $overdue->count() > 0)
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
    <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
        <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
        Reminders
    </h3>
    
    @if($overdue->count() > 0)
        <div class="mb-3">
            <p class="text-xs font-semibold text-red-600 uppercase tracking-wide mb-2">⚠️ Overdue Items</p>
            @foreach($overdue as $b)
                <div class="flex items-center justify-between bg-red-50 rounded-lg px-3 py-2 text-sm mb-1">
                    <div>
                        <span class="font-medium text-gray-900">{{ $b->item->name }}</span>
                        <span class="text-red-600 text-xs ml-2">
                            Due: {{ $b->due_date->format('M d') }} ({{ $b->due_date->diffInDays(now()) }} days late)
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    
    @if($dueSoon->count() > 0)
        <div>
            <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide mb-2">⏰ Due Soon</p>
            @foreach($dueSoon as $b)
                <div class="flex items-center justify-between bg-amber-50 rounded-lg px-3 py-2 text-sm mb-1">
                    <div>
                        <span class="font-medium text-gray-900">{{ $b->item->name }}</span>
                        <span class="text-amber-600 text-xs ml-2">
                            Due: {{ $b->due_date->format('M d') }} ({{ $b->due_date->diffInDays(now()) }} day{{ $b->due_date->diffInDays(now()) > 1 ? 's' : '' }} left)
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif