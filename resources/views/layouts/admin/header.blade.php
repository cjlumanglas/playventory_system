<header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between sticky top-0 z-10">
    <div>
        <h2 class="text-lg font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
        @hasSection('page-subtitle')
            <p class="text-sm text-gray-500">@yield('page-subtitle')</p>
        @endif
    </div>
    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-500">{{ now()->format('l, F d, Y') }}</span>
    </div>
</header>