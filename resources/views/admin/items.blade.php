@extends('layouts.admin.admin')

@section('title', 'Items')
@section('page-title', 'Inventory')
@section('page-subtitle', 'Manage games, consoles, and accessories')

@section('content')
<div class="p-6">

    {{-- Alert --}}
    @if(session('success'))
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl mb-6 text-sm flex justify-between shadow-sm">
            <div class="flex items-center gap-3"><span class="text-lg">✓</span><span>{{ session('success') }}</span></div>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-lg">&times;</button>
        </div>
    @endif

    {{-- Stats Bar --}}
    <div class="flex items-center gap-6 mb-6 text-sm">
        <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-gray-500"></div><span class="text-gray-500">Total:</span><strong>{{ $totalItems }}</strong></div>
        <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-green-500"></div><span class="text-gray-500">Available:</span><strong>{{ $availableItems }}</strong></div>
        <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div><span class="text-gray-500">Borrowed:</span><strong>{{ $borrowedItems }}</strong></div>
        <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-red-500"></div><span class="text-gray-500">Lost/Damaged:</span><strong>{{ $lostItems }}</strong></div>
    </div>

    {{-- Filters + Add Button --}}
    <div class="flex flex-wrap items-center gap-3 mb-6">
        <form action="{{ route('admin.items') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or serial..."
                class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm w-56 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
            <select name="type" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                <option value="all">All Types</option>
                <option value="game" {{ request('type') == 'game' ? 'selected' : '' }}>Games</option>
                <option value="console" {{ request('type') == 'console' ? 'selected' : '' }}>Consoles</option>
                <option value="accessory" {{ request('type') == 'accessory' ? 'selected' : '' }}>Accessories</option>
            </select>
            <select name="category" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm">
                <option value="all">All Status</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition">Filter</button>
            @if(request()->anyFilled(['search', 'type', 'category', 'status']))
                <a href="{{ route('admin.items') }}" class="px-4 py-2.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
        <button onclick="openAddModal()" class="px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm">
            + Add Item
        </button>
    </div>

    {{-- ITEMS CARD GRID --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @forelse($items as $item)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden group cursor-pointer" onclick="openEditModal({{ $item->id }})">
            
            {{-- Image Slot --}}
            <div class="relative h-36 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center">
                        @if($item->type == 'game')
                            <div class="text-4xl">🎮</div>
                        @elseif($item->type == 'console')
                            <div class="text-4xl">🕹️</div>
                        @else
                            <div class="text-4xl">🎧</div>
                        @endif
                        <div class="text-xs text-gray-400 mt-1">No image</div>
                    </div>
                @endif
                
                {{-- Status Badge --}}
                @php
                    $statusColors = [
                        'available' => 'bg-green-500',
                        'borrowed' => 'bg-blue-500',
                        'damaged' => 'bg-amber-500',
                        'lost' => 'bg-red-500',
                        'under_repair' => 'bg-purple-500',
                    ];
                @endphp
                <span class="absolute top-3 right-3 text-[10px] font-bold text-white px-2.5 py-1 rounded-full {{ $statusColors[$item->status] ?? 'bg-gray-500' }}">
                    {{ strtoupper($item->status) }}
                </span>
                
                {{-- Edit overlay on hover --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button onclick="event.stopPropagation(); openEditModal({{ $item->id }})" class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-sm hover:bg-gray-100 transition" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </button>
                    <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="event.stopPropagation(); return confirm('Delete {{ $item->name }}?')" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-sm hover:bg-red-50 transition" title="Delete">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Card Info --}}
            <div class="p-4">
                <h3 class="font-bold text-gray-900 text-sm truncate" title="{{ $item->name }}">{{ $item->name }}</h3>
                
                <div class="flex items-center gap-1.5 mt-2">
                    <span class="text-[10px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ ucfirst($item->type) }}</span>
                    @if($item->platform)
                        <span class="text-[10px] font-medium bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">{{ $item->platform }}</span>
                    @endif
                </div>

                <div class="mt-3 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-gray-400">Replacement</div>
                        <div class="text-sm font-bold text-gray-900">₱{{ number_format($item->replacement_cost, 0) }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-400">Condition</div>
                        <div class="text-sm font-medium {{ $item->condition == 'good' ? 'text-green-600' : ($item->condition == 'fair' ? 'text-amber-600' : 'text-red-600') }}">
                            {{ ucfirst($item->condition) }}
                        </div>
                    </div>
                </div>

                @if($item->serial_number)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <span class="text-[10px] text-gray-400 font-mono">{{ $item->serial_number }}</span>
                    </div>
                @endif
                
                <div class="mt-2 text-[10px] text-gray-400">
                    Borrowed {{ $item->borrow_count }}x
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <div class="text-5xl mb-4">📦</div>
            <p class="text-gray-500 text-lg">No items found</p>
            <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or add a new item</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($items->hasPages())
    <div class="mt-8">
        {{ $items->links() }}
    </div>
    @endif
</div>

{{-- ============================================ --}}
{{-- ADD/EDIT ITEM MODAL --}}
{{-- ============================================ --}}
<div id="itemModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl mx-4 my-8 shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b sticky top-0 bg-white rounded-t-2xl z-10">
            <h3 class="text-lg font-bold" id="modalTitle">Add New Item</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>
        <form id="itemForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            {{-- Image Upload --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Item Image</label>
                <div class="flex items-center gap-4">
                    <div id="imagePreview" class="w-24 h-24 bg-gray-100 rounded-xl flex items-center justify-center text-3xl overflow-hidden flex-shrink-0">
                        <span id="imagePlaceholder">📷</span>
                        <img id="imagePreviewImg" src="" class="hidden w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <label class="block w-full border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer hover:border-blue-400 transition">
                            <div class="text-sm text-gray-500">Click to upload image</div>
                            <div class="text-xs text-gray-400 mt-1">JPG, PNG, GIF, WebP (max 2MB)</div>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" onchange="previewImage(event)">
                        </label>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name *</label>
                    <input type="text" name="name" id="itemName" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category *</label>
                    <select name="category_id" id="itemCategory" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Type *</label>
                    <select name="type" id="itemType" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="game">🎮 Game</option>
                        <option value="console">🕹️ Console</option>
                        <option value="accessory">🎧 Accessory</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Platform</label>
                    <select name="platform" id="itemPlatform" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="">None</option>
                        <option value="PS5">PS5</option>
                        <option value="PS4">PS4</option>
                        <option value="Switch">Switch</option>
                        <option value="Xbox">Xbox</option>
                        <option value="PC">PC</option>
                        <option value="Multi">Multi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Serial Number</label>
                    <input type="text" name="serial_number" id="itemSerial" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Replacement Cost (₱) *</label>
                    <input type="number" name="replacement_cost" id="itemCost" required step="0.01" min="0" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Condition</label>
                    <select name="condition" id="itemCondition" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="good">✓ Good</option>
                        <option value="fair">⚠ Fair</option>
                        <option value="damaged">✕ Damaged</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" id="itemStatus" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="available">Available</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="damaged">Damaged</option>
                        <option value="lost">Lost</option>
                        <option value="under_repair">Under Repair</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" id="itemDescription" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm" placeholder="Brief description..."></textarea>
            </div>

            <div class="flex gap-3 pt-4 border-t">
                <button type="button" onclick="closeModal()" class="flex-1 py-3 border-2 border-gray-200 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" class="flex-1 py-3 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition shadow-sm" id="submitBtn">Add Item</button>
            </div>
        </form>
    </div>
</div>

<script>
    let isEdit = false;

    function openAddModal() {
        isEdit = false;
        document.getElementById('modalTitle').textContent = 'Add New Item';
        document.getElementById('itemForm').action = '{{ route("admin.items.store") }}';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('submitBtn').textContent = 'Add Item';
        
        // Clear form
        document.getElementById('itemName').value = '';
        document.getElementById('itemCost').value = '';
        document.getElementById('itemSerial').value = '';
        document.getElementById('itemDescription').value = '';
        document.getElementById('itemCondition').value = 'good';
        document.getElementById('itemStatus').value = 'available';
        document.getElementById('itemType').value = 'game';
        document.getElementById('itemPlatform').value = '';
        document.getElementById('imageInput').value = '';
        document.getElementById('imagePreviewImg').classList.add('hidden');
        document.getElementById('imagePlaceholder').classList.remove('hidden');
        
        document.getElementById('itemModal').classList.remove('hidden');
    }

    async function openEditModal(id) {
        isEdit = true;
        try {
            const res = await fetch('/admin/items/' + id + '/show');
            const item = await res.json();
            
            document.getElementById('modalTitle').textContent = 'Edit Item';
            document.getElementById('itemForm').action = '/admin/items/' + id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('submitBtn').textContent = 'Save Changes';
            
            document.getElementById('itemName').value = item.name;
            document.getElementById('itemCategory').value = item.category_id;
            document.getElementById('itemType').value = item.type;
            document.getElementById('itemPlatform').value = item.platform || '';
            document.getElementById('itemSerial').value = item.serial_number || '';
            document.getElementById('itemCost').value = item.replacement_cost;
            document.getElementById('itemCondition').value = item.condition;
            document.getElementById('itemStatus').value = item.status;
            document.getElementById('itemDescription').value = item.description || '';
            
            // Image preview
            if (item.image) {
                document.getElementById('imagePreviewImg').src = '/storage/' + item.image;
                document.getElementById('imagePreviewImg').classList.remove('hidden');
                document.getElementById('imagePlaceholder').classList.add('hidden');
            } else {
                document.getElementById('imagePreviewImg').classList.add('hidden');
                document.getElementById('imagePlaceholder').classList.remove('hidden');
            }
            
            document.getElementById('itemModal').classList.remove('hidden');
        } catch(e) {
            alert('Failed to load item');
        }
    }

    function closeModal() {
        document.getElementById('itemModal').classList.add('hidden');
    }

    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreviewImg').src = e.target.result;
                document.getElementById('imagePreviewImg').classList.remove('hidden');
                document.getElementById('imagePlaceholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Add show route for AJAX
    // This expects the ItemController@show method exists
</script>
@endsection