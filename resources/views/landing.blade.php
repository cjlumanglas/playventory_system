<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Playventory — Game & Console Borrowing Management for gaming centers, esports hubs, and entertainment venues.">
    <title>Playventory — Game & Console Borrowing System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">

    {{-- NAVIGATION --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between h-16 lg:h-20">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                </div>
                <span class="text-xl font-bold">Play<span class="text-blue-600">ventory</span></span>
            </a>
            <div class="hidden lg:flex items-center gap-8">
                <a href="#features" class="text-sm font-medium text-gray-600 hover:text-blue-600">Features</a>
                <a href="#who-uses" class="text-sm font-medium text-gray-600 hover:text-blue-600">Who Uses This</a>
                <a href="#cta" class="text-sm font-medium text-gray-600 hover:text-blue-600">Get Started</a>
            </div>
            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-blue-600 px-5 py-2.5 rounded-xl">Sign In</a>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 px-5 py-2.5 rounded-xl shadow-sm">Get Started</a>
            </div>
        </div>
    </nav>

    {{-- HERO SPLIT SCREEN --}}
    <section class="min-h-screen flex pt-16 lg:pt-20">
        {{-- LEFT --}}
        <div class="w-full lg:w-1/2 bg-[#0A0F1E] flex items-center justify-center px-8 py-20 lg:px-20 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-indigo-600/5 rounded-full blur-[100px]"></div>
            <div class="relative z-10 max-w-xl">
                <h1 class="text-5xl lg:text-6xl font-extrabold text-white leading-[1.08] mb-1">Join the gaming</h1>
                <h2 class="text-5xl lg:text-6xl font-extrabold text-blue-500 leading-[1.08] mb-6">Revolution</h2>
                <p class="text-lg text-gray-400 leading-relaxed mb-4 max-w-lg">The complete management platform for <strong class="text-gray-300">gaming lounges</strong>, </strong>, and <strong class="text-gray-300">entertainment centers</strong>.</p>
                <p class="text-lg text-gray-400 leading-relaxed mb-10 max-w-lg">Playventory is your stepping stone to gaming society.</p>
            </div>
        </div>
        {{-- RIGHT --}}
        <div class="hidden lg:flex w-1/2 bg-[#F1F5F9] items-center justify-center px-12">
            <div class="w-[440px] bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 flex items-center gap-2 border-b border-gray-200">
                    <div class="flex gap-1.5"><div class="w-3 h-3 rounded-full bg-red-400"></div><div class="w-3 h-3 rounded-full bg-yellow-400"></div><div class="w-3 h-3 rounded-full bg-green-400"></div></div>
                    <span class="ml-3 text-xs text-gray-400 font-mono">app.playventory.com</span>
                </div>
                <div class="p-6 space-y-5">
                    <div class="flex justify-between items-center">
                        <div><div class="text-xs text-gray-400">Welcome back,</div><div class="text-base font-bold">User</div><div class="text-xs text-gray-400">Level 7 Gaming Lounge</div></div>
                        <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-full flex items-center justify-center text-white text-sm font-bold">AM</div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-blue-50 rounded-xl p-4"><div class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Available</div><div class="text-3xl font-extrabold text-blue-700">36</div><div class="text-xs text-blue-400 mt-1">Ready to borrow</div></div>
                        <div class="bg-green-50 rounded-xl p-4"><div class="text-xs font-semibold text-green-600 uppercase tracking-wide">Checked Out</div><div class="text-3xl font-extrabold text-green-700">12</div><div class="text-xs text-green-400 mt-1">With customers</div></div>
                        <div class="bg-red-50 rounded-xl p-4"><div class="text-xs font-semibold text-red-600 uppercase tracking-wide">Overdue</div><div class="text-3xl font-extrabold text-red-700">3</div><div class="text-xs text-red-400 mt-1">Needs attention</div></div>
                        <div class="bg-amber-50 rounded-xl p-4"><div class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Pending</div><div class="text-3xl font-extrabold text-amber-700">5</div><div class="text-xs text-amber-400 mt-1">Awaiting approval</div></div>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Live Activity</div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm">🎮</div><div><div class="text-sm font-semibold">Elden Ring</div><div class="text-xs text-gray-400">Requested by Marcus</div></div></div><span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Pending</span></div>
                            <div class="flex items-center justify-between"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm">🕹️</div><div><div class="text-sm font-semibold">PS5 Console #2</div><div class="text-xs text-gray-400">Checked out by Sarah</div></div></div><span class="text-xs font-semibold text-green-600 bg-green-50 px-2.5 py-1 rounded-full">Active</span></div>
                            <div class="flex items-center justify-between"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm">🎯</div><div><div class="text-sm font-semibold">Zelda TOTK</div><div class="text-xs text-red-500">3 days overdue</div></div></div><span class="text-xs font-semibold text-red-600 bg-red-50 px-2.5 py-1 rounded-full">Overdue</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES SECTION --}}
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-sm font-bold text-blue-600 uppercase tracking-widest">Platform Features</span>
                <h2 class="text-4xl font-extrabold mt-4 mb-4">Built for Gaming Businesses</h2>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">Everything your gaming center needs to manage inventory, customers, and revenue — without the complexity.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div><h3 class="text-xl font-bold mb-2">Complete Inventory Control</h3><p class="text-gray-500 leading-relaxed">Track every game disc, console, controller, and accessory with serial numbers, condition status, and replacement costs.</p></div>
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div><h3 class="text-xl font-bold mb-2">Customer Management</h3><p class="text-gray-500 leading-relaxed">Register customers, track borrowing history, enforce membership tiers, and automatically restrict accounts with unpaid penalties.</p></div>
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><h3 class="text-xl font-bold mb-2">Real-Time Availability</h3><p class="text-gray-500 leading-relaxed">Staff always knows what's available, what's checked out, and what's overdue. No more double-booking or lost items.</p></div>
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div><h3 class="text-xl font-bold mb-2">Automated Penalties</h3><p class="text-gray-500 leading-relaxed">Lost a game? Damaged a controller? System auto-calculates charges based on replacement cost. Fair and transparent.</p></div>
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div><h3 class="text-xl font-bold mb-2">Revenue Dashboard</h3><p class="text-gray-500 leading-relaxed">Track daily revenue from borrow fees, late charges, and penalties. See which items and time slots generate the most income.</p></div>
                <div class="p-8 border border-gray-100 rounded-2xl hover:shadow-lg transition"><div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center mb-5"><svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div><h3 class="text-xl font-bold mb-2">Damage Protection</h3><p class="text-gray-500 leading-relaxed">Log item condition before and after each borrow. Photo documentation supported. Disputes resolved with clear evidence.</p></div>
            </div>
        </div>
    </section>

    {{-- WHO USES THIS --}}
    <section id="who-uses" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-sm font-bold text-blue-600 uppercase tracking-widest">Who Uses Playventory</span>
                <h2 class="text-4xl font-extrabold mt-4">Trusted by Gaming Businesses</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-2xl text-center border border-gray-100 hover:shadow-lg transition"><div class="text-5xl mb-4">🎮</div><h3 class="text-xl font-bold mb-3">Gaming Lounges</h3><p class="text-gray-500">Manage console stations, game libraries, and hourly rentals. Know exactly which equipment is in use.</p></div>
                <div class="bg-white p-10 rounded-2xl text-center border border-gray-100 hover:shadow-lg transition"><div class="text-5xl mb-4">🏆</div><h3 class="text-xl font-bold mb-3">Esports Facilities</h3><p class="text-gray-500">Track high-value gear, peripherals, and practice equipment. Keep your competitive setup organized.</p></div>
                <div class="bg-white p-10 rounded-2xl text-center border border-gray-100 hover:shadow-lg transition"><div class="text-5xl mb-4">🎯</div><h3 class="text-xl font-bold mb-3">Entertainment Centers</h3><p class="text-gray-500">Handle multiple zones, party packages, and walk-in customers. Streamline your front desk operations.</p></div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section id="cta" class="py-24 bg-white">
        <div class="max-w-2xl mx-auto text-center px-6">
            <h2 class="text-5xl font-extrabold mb-4">Ready to Level Up Your Operations?</h2>
            <p class="text-lg text-gray-500 mb-10">Join gaming centers already using Playventory to manage thousands of items and serve their customers better.</p>
            <div class="flex gap-4 justify-center">
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-[#0A0F1E] py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center"><svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="6" width="18" height="12" rx="2"/></svg></div>
                <span class="text-lg font-bold text-white">Playventory</span>
            </div>
            <p class="text-sm text-gray-500">&copy; 2026 Playventory. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>