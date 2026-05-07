<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Playventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="flex w-full max-w-5xl bg-white rounded-2xl overflow-hidden shadow-2xl" style="min-height: 600px;">
        
        {{-- LEFT - Branding Panel --}}
        <div class="hidden lg:flex w-1/2 bg-[#0A0F1E] p-16 flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-3 text-decoration-none">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                    </div>
                    <span class="text-xl font-bold text-white">Play<span class="text-blue-400">ventory</span></span>
                </a>

                <div class="mt-24">
                    <h2 class="text-4xl font-extrabold text-white leading-tight mb-4">Welcome Back</h2>
                    <p class="text-gray-400 text-lg leading-relaxed">Sign in to manage your gaming inventory, track borrowing, and monitor your business.</p>
                </div>
            </div>
        </div>

        {{-- RIGHT - Login Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-16">
            <div class="w-full max-w-sm">
                
                {{-- Logo for mobile --}}
                <div class="lg:hidden text-center mb-8">
                    <a href="/" class="inline-flex items-center gap-3 text-decoration-none">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Play<span class="text-blue-600">ventory</span></span>
                    </a>
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Sign In</h1>
                <p class="text-sm text-gray-500 mb-8">Enter your credentials to access your account</p>

                {{-- Session Status (from password reset success) --}}
                @if(session('status'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none transition"
                            placeholder="you@example.com">
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-semibold text-gray-700">Password</label>
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium no-underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <input type="password" name="password" required autocomplete="current-password"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400 outline-none transition"
                            placeholder="Enter your password">
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember_me" class="w-4 h-4 rounded accent-blue-600">
                        <label for="remember_me" class="text-sm text-gray-600 cursor-pointer">Remember me</label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm">
                        Sign In
                    </button>
                </form>

                {{-- Register Link --}}
                <p class="text-center mt-8 text-sm text-gray-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold no-underline">Create one</a>
                </p>

                {{-- Back to Home --}}
                <p class="text-center mt-4">
                    <a href="/" class="text-xs text-gray-400 hover:text-gray-600 no-underline">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>