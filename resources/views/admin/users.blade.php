@extends('layouts.admin.admin')

@section('title', 'Users')
@section('page-title', 'User Management')
@section('page-subtitle', 'Manage administrators and borrowers')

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
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-2xl font-extrabold text-gray-900">{{ $totalUsers }}</div>
            <div class="text-xs text-gray-500">Total Users</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-2xl font-extrabold text-purple-600">{{ $adminCount }}</div>
            <div class="text-xs text-gray-500">Admins</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-2xl font-extrabold text-blue-600">{{ $borrowerCount }}</div>
            <div class="text-xs text-gray-500">Borrowers</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
            <div class="text-2xl font-extrabold text-red-600">{{ $restrictedCount }}</div>
            <div class="text-xs text-gray-500">Restricted</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-6">
        <form action="{{ route('admin.users') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm w-56 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
            <select name="role" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="borrower" {{ request('role') == 'borrower' ? 'selected' : '' }}>Borrower</option>
            </select>
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="restricted" {{ request('status') == 'restricted' ? 'selected' : '' }}>Restricted</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition">Filter</button>
            @if(request()->anyFilled(['search', 'role', 'status']))
                <a href="{{ route('admin.users') }}" class="px-4 py-2.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Role</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Borrows</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Penalties</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Joined</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white {{ $user->role == 'admin' ? 'bg-purple-500' : ($user->status == 'restricted' ? 'bg-red-500' : 'bg-blue-500') }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $user->status == 'active' ? '✓ Active' : '⛔ Restricted' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm font-medium">{{ $user->borrow_requests_count }}</td>
                        <td class="px-6 py-4 text-center text-sm font-medium {{ $user->penalties_count > 0 ? 'text-red-600' : 'text-gray-500' }}">{{ $user->penalties_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openUserModal({{ $user->id }})" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition" title="View Details">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                
                                <form action="{{ route('admin.users.toggle-restriction', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center transition {{ $user->status == 'restricted' ? 'bg-green-100 hover:bg-green-200' : 'bg-red-100 hover:bg-red-200' }}" title="{{ $user->status == 'restricted' ? 'Unrestrict' : 'Restrict' }}">
                                        <svg class="w-4 h-4 {{ $user->status == 'restricted' ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </button>
                                </form>

                                @if($user->role != 'admin')
                                <form action="{{ route('admin.users.change-role', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="role" value="admin">
                                    <button type="submit" class="w-8 h-8 bg-purple-100 hover:bg-purple-200 rounded-lg flex items-center justify-center transition" title="Promote to Admin">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            <div class="text-4xl mb-3">👥</div>
                            <p class="text-lg">No users found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-6 py-4 border-t">{{ $users->links() }}</div>
        @endif
    </div>
</div>

{{-- USER DETAIL MODAL --}}
<div id="userModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-lg mx-4 shadow-2xl max-h-[85vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b sticky top-0 bg-white rounded-t-2xl">
            <h3 class="text-lg font-bold">User Details</h3>
            <button onclick="closeUserModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>
        <div id="userModalContent" class="p-6">
            <div class="text-center py-8 text-gray-400">Loading...</div>
        </div>
    </div>
</div>

<script>
    async function openUserModal(id) {
        document.getElementById('userModal').classList.remove('hidden');
        document.getElementById('userModalContent').innerHTML = '<div class="text-center py-8 text-gray-400">Loading...</div>';
        try {
            const res = await fetch('/admin/users/' + id + '/details');
            const data = await res.json();
            document.getElementById('userModalContent').innerHTML = `
                <div class="text-center mb-6">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center text-2xl font-bold text-white mx-auto mb-3 ${data.user.role == 'admin' ? 'bg-purple-500' : (data.user.status == 'restricted' ? 'bg-red-500' : 'bg-blue-500')}">
                        ${data.user.name.charAt(0).toUpperCase()}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">${data.user.name}</h3>
                    <p class="text-sm text-gray-400">${data.user.email}</p>
                    <span class="inline-block mt-2 text-xs font-semibold px-3 py-1 rounded-full ${data.user.role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'}">${data.user.role.toUpperCase()}</span>
                    <span class="inline-block mt-2 ml-2 text-xs font-semibold px-3 py-1 rounded-full ${data.user.status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">${data.user.status.toUpperCase()}</span>
                </div>
                <div class="grid grid-cols-3 gap-4 text-center mb-6">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-2xl font-extrabold text-gray-900">${data.user.borrow_requests_count || 0}</div>
                        <div class="text-xs text-gray-500">Total Borrows</div>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-4">
                        <div class="text-2xl font-extrabold text-blue-600">${data.active_borrows || 0}</div>
                        <div class="text-xs text-gray-500">Active</div>
                    </div>
                    <div class="bg-red-50 rounded-xl p-4">
                        <div class="text-2xl font-extrabold text-red-600">₱${(data.unpaid_penalties || 0).toLocaleString()}</div>
                        <div class="text-xs text-gray-500">Unpaid</div>
                    </div>
                </div>
                <div class="text-sm text-gray-500 space-y-2">
                    <div class="flex justify-between py-2 border-b"><span>Joined</span><span class="font-medium text-gray-900">${new Date(data.user.created_at).toLocaleDateString()}</span></div>
                    <div class="flex justify-between py-2 border-b"><span>Phone</span><span class="font-medium text-gray-900">${data.user.phone || 'Not provided'}</span></div>
                </div>
            `;
        } catch(e) {
            document.getElementById('userModalContent').innerHTML = '<div class="text-center py-8 text-red-500">Failed to load user details</div>';
        }
    }
    function closeUserModal() { document.getElementById('userModal').classList.add('hidden'); }
</script>
@endsection