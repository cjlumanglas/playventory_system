<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Playventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Inter', sans-serif; margin: 0; padding: 0; background: #F1F5F9; min-height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div style="display: flex; width: 1000px; min-height: 650px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 80px rgba(0,0,0,0.1);">
        
        {{-- LEFT - Branding --}}
        <div style="width: 45%; background: #0A0F1E; padding: 60px 48px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
            <div style="position: absolute; bottom: -80px; left: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(99,102,241,0.2), transparent); border-radius: 50%;"></div>
            
            <div style="position: relative; z-index: 1;">
                <a href="/" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <div style="width: 36px; height: 36px; background: #2563EB; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><rect x="3" y="6" width="18" height="12" rx="2"/></svg>
                    </div>
                    <span style="font-size: 20px; font-weight: 700; color: white;">Playventory</span>
                </a>

                <div style="margin-top: 80px;">
                    <h2 style="font-size: 32px; font-weight: 800; color: white; line-height: 1.2; margin-bottom: 16px;">Create Your Account</h2>
                    <p style="font-size: 15px; color: #94A3B8; line-height: 1.6;">Fill in the details below to get started with your account.</p>
                </div>
            </div>
        </div>

        {{-- RIGHT - Register Form --}}
        <div style="width: 55%; padding: 60px 64px; display: flex; align-items: center;">
            <div style="width: 100%; max-width: 400px; margin: 0 auto;">
                
                <h1 style="font-size: 28px; font-weight: 800; color: #0F172A; margin-bottom: 8px;">Create Account</h1>
                <p style="font-size: 14px; color: #64748B; margin-bottom: 36px;">Get started with your free account</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Full Name --}}
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="Alex Morgan">
                        @error('name')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="alex@gaminglounge.com">
                        @error('email')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Phone Number <span style="color: #94A3B8; font-weight: 400;">(optional)</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="+63 912 345 6789">
                        @error('phone')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Password</label>
                        <input type="password" name="password" required autocomplete="new-password"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="Minimum 8 characters">
                        @error('password')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div style="margin-bottom: 28px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Confirm Password</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password"
                            style="width: 100%; padding: 12px 16px; border: 1px solid #E2E8F0; border-radius: 10px; font-size: 14px; color: #0F172A; box-sizing: border-box; outline: none;"
                            onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'"
                            placeholder="Re-enter your password">
                        @error('password_confirmation')
                            <p style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit" style="width: 100%; padding: 14px; background: #2563EB; color: white; font-size: 15px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer;"
                        onmouseover="this.style.background='#1D4ED8'"
                        onmouseout="this.style.background='#2563EB'">
                        Create Account
                    </button>
                </form>

                <p style="text-align: center; margin-top: 28px; font-size: 14px; color: #64748B;">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color: #2563EB; text-decoration: none; font-weight: 600;">Sign in</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>