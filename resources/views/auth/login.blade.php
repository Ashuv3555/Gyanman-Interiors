<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — Gyanman Interiors</title>
    <link rel="icon" type="image/svg+xml" href="{{ $faviconPath ? asset('storage/' . $faviconPath) : asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">

<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">
            @php
                $logoLight = \App\Models\SiteSetting::get('brand', 'logo_light', '');
            @endphp
            @if($logoLight)
                <img src="{{ asset('storage/' . $logoLight) }}" alt="Gyanman Interiors logo" width="56" height="56">
            @else
                <svg width="56" height="56" viewBox="0 0 64 64" fill="none" style="color:#1D4ED8">
                    <circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1.2" opacity="0.4" fill="none"/>
                    <path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" rx="2"/>
                </svg>
            @endif
        </div>
        <h1 style="text-align:center;font-size:1.4rem;font-weight:700;margin-bottom:0.25rem">Admin Panel</h1>
        <p style="text-align:center;color:var(--admin-ink-2);font-size:0.9rem;margin-bottom:2rem">Gyanman Interiors</p>

        @if($errors->any())
            <div class="alert-admin alert-error" style="margin-bottom:1.25rem">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="form-field" style="margin-bottom:1rem">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-field" style="margin-bottom:1.5rem">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="checkbox-field" style="margin-bottom:1.5rem">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember" style="font-size:0.85rem;text-transform:none;letter-spacing:0;margin:0">Remember me</label>
            </div>
            <button type="submit" class="btn-admin btn-primary-admin" style="width:100%;justify-content:center;padding:0.8rem">
                Sign In
            </button>
        </form>
    </div>
</div>

</body>
</html>
