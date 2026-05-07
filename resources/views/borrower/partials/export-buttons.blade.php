<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
    <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
        <span>📥</span> Export History
    </h3>
    <p class="text-xs text-gray-400 mb-4">Download your complete borrow and penalty history.</p>
    <div class="flex gap-3">
        <a href="{{ route('borrower.export.history') }}" 
           class="flex-1 py-2.5 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition text-center">
            📊 Export CSV
        </a>
        <a href="{{ route('borrower.export.pdf') }}" 
           class="flex-1 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition text-center">
            📄 View Printable
        </a>
    </div>
</div>