@extends('layouts.borrower.borrower')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your account')

@section('content')
<div class="p-4">

    @if(session('status') === 'profile-updated')
        <div class="bg-emerald-500 text-white px-4 py-2 rounded-lg mb-4 text-xs flex justify-between">
            <span>✓ Profile updated!</span>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        
        {{-- PROFILE INFO --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Profile Information</h3>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-2.5">
                @csrf @method('PATCH')
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none">
                        @error('name')<p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none">
                        @error('email')<p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none"
                        placeholder="+63 912 345 6789">
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition">
                    Save
                </button>
            </form>
        </div>

        {{-- CHANGE PASSWORD --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Change Password</h3>
            <form action="{{ route('password.update') }}" method="POST" class="space-y-2.5">
                @csrf @method('PUT')
                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Current</label>
                        <input type="password" name="current_password" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none">
                        @error('current_password', 'updatePassword')<p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">New</label>
                        <input type="password" name="password" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none"
                            placeholder="8+ chars">
                        @error('password', 'updatePassword')<p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Confirm</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:ring-1 focus:ring-blue-200 focus:border-blue-400 outline-none">
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-xs font-semibold rounded-lg hover:bg-gray-800 transition">
                    Update Password
                </button>
            </form>
        </div>

        {{-- ACCOUNT SUMMARY --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Summary</h3>
            @php
                $totalBorrows = \App\Models\BorrowRequest::where('user_id', auth()->id())->count();
                $activeBorrows = \App\Models\BorrowRequest::where('user_id', auth()->id())->whereIn('status', ['borrowed', 'overdue'])->count();
                $returnedBorrows = \App\Models\BorrowRequest::where('user_id', auth()->id())->where('status', 'returned')->count();
                $unpaidPenalties = \App\Models\Penalty::where('user_id', auth()->id())->where('status', 'unpaid')->sum('amount');
                $restricted = auth()->user()->status === 'restricted';
            @endphp
            <div class="grid grid-cols-4 gap-2.5 mb-3">
                <div class="bg-gray-50 rounded-lg p-2.5 text-center">
                    <div class="text-lg font-extrabold text-gray-900">{{ $totalBorrows }}</div>
                    <div class="text-[10px] text-gray-500">Borrows</div>
                </div>
                <div class="bg-blue-50 rounded-lg p-2.5 text-center">
                    <div class="text-lg font-extrabold text-blue-600">{{ $activeBorrows }}</div>
                    <div class="text-[10px] text-gray-500">Active</div>
                </div>
                <div class="bg-green-50 rounded-lg p-2.5 text-center">
                    <div class="text-lg font-extrabold text-green-600">{{ $returnedBorrows }}</div>
                    <div class="text-[10px] text-gray-500">Returned</div>
                </div>
                <div class="bg-red-50 rounded-lg p-2.5 text-center">
                    <div class="text-xs font-extrabold {{ $unpaidPenalties > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $unpaidPenalties > 0 ? '₱' . number_format($unpaidPenalties, 0) : '₱0' }}
                    </div>
                    <div class="text-[10px] text-gray-500">Unpaid</div>
                </div>
            </div>
            <div class="text-center">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold {{ $restricted ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                    {{ $restricted ? '⛔ Restricted' : '✅ Active' }}
                </span>
            </div>
        </div>

        {{-- QUICK LINKS --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Quick Links</h3>
            <div class="grid grid-cols-2 gap-1.5">
                <a href="{{ route('borrower.catalog') }}" class="flex items-center gap-2 p-2 rounded-lg text-xs text-gray-600 hover:bg-gray-50 transition">
                    <span>🎮</span> Browse Catalog
                </a>
                <a href="{{ route('borrower.my-requests') }}" class="flex items-center gap-2 p-2 rounded-lg text-xs text-gray-600 hover:bg-gray-50 transition">
                    <span>📋</span> My Requests
                </a>
                <a href="{{ route('borrower.export.history') }}" class="flex items-center gap-2 p-2 rounded-lg text-xs text-gray-600 hover:bg-gray-50 transition">
                    <span>📥</span> Export CSV
                </a>
                <a href="{{ route('borrower.export.pdf') }}" class="flex items-center gap-2 p-2 rounded-lg text-xs text-gray-600 hover:bg-gray-50 transition">
                    <span>📄</span> Printable
                </a>
            </div>
        </div>
    </div>
</div>
@endsection