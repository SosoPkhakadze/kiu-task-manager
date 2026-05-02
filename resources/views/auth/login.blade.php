@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')

<div class="auth-box-header">
    <h2 class="auth-box-title">Welcome back 👋</h2>
    <p class="auth-box-sub">Sign in to your KIU TaskFlow account</p>
</div>

<form method="POST" action="{{ route('login') }}" novalidate>
    @csrf

    {{-- Email --}}
    <div class="fg">
        <label for="email" class="flbl">
            <i class="bi bi-envelope-fill" style="color:#6366F1;"></i> Email Address
        </label>
        <input type="email" id="email" name="email"
               class="finput {{ $errors->has('email') ? 'err' : '' }}"
               value="{{ old('email') }}"
               placeholder="you@example.com"
               autofocus autocomplete="email" />
        @error('email')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="fg">
        <label for="password" class="flbl">
            <i class="bi bi-lock-fill" style="color:#6366F1;"></i> Password
        </label>
        <div class="pw-wrap">
            <input type="password" id="password" name="password"
                   class="finput {{ $errors->has('password') ? 'err' : '' }}"
                   placeholder="Enter your password"
                   autocomplete="current-password"
                   style="padding-right:44px;" />
            <button type="button" class="pw-toggle" onclick="togglePw('password', this)" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
    </div>

    {{-- Remember me --}}
    <div class="fg" style="margin-bottom:22px;">
        <label class="check-wrap">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            Keep me signed in for 30 days
        </label>
    </div>

    <button type="submit" class="btn-submit">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
    </button>
</form>

<div class="auth-divider">or</div>

{{-- Demo credentials hint --}}
<div style="background:rgba(99,102,241,.08);border:1.5px solid rgba(99,102,241,.2);border-radius:10px;padding:14px 16px;margin-bottom:4px;">
    <div style="font-size:12px;font-weight:700;color:#6366F1;margin-bottom:8px;">
        <i class="bi bi-info-circle me-1"></i>Demo Credentials
    </div>
    <div style="font-size:12px;color:var(--t2);line-height:1.8;">
        <strong>Email:</strong> soso@kiu.edu.ge<br>
        <strong>Password:</strong> password123
    </div>
    <button type="button" onclick="fillDemo()"
            style="margin-top:10px;background:var(--indigo,#6366F1);color:#fff;border:none;border-radius:7px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;width:100%;transition:opacity .15s;"
            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
        <i class="bi bi-magic me-1"></i>Fill demo credentials
    </button>
</div>

<div class="auth-switch">
    Don't have an account?
    <a href="{{ route('register') }}">Create one →</a>
</div>

@push('scripts')
<script>
    function fillDemo() {
        document.getElementById('email').value    = 'soso@kiu.edu.ge';
        document.getElementById('password').value = 'password123';
    }
</script>
@endpush

@endsection
