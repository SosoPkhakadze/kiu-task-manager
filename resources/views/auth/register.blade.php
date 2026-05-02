@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')

<div class="auth-box-header">
    <h2 class="auth-box-title">Create your account 🚀</h2>
    <p class="auth-box-sub">Start tracking your goals with KIU TaskFlow</p>
</div>

<form method="POST" action="{{ route('register') }}" novalidate>
    @csrf

    {{-- Full Name --}}
    <div class="fg">
        <label for="name" class="flbl">
            <i class="bi bi-person-fill" style="color:#6366F1;"></i> Full Name
        </label>
        <input type="text" id="name" name="name"
               class="finput {{ $errors->has('name') ? 'err' : '' }}"
               value="{{ old('name') }}"
               placeholder="e.g. Soso Pkhakadze"
               autofocus autocomplete="name" />
        @error('name')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="fg">
        <label for="email" class="flbl">
            <i class="bi bi-envelope-fill" style="color:#6366F1;"></i> Email Address
        </label>
        <input type="email" id="email" name="email"
               class="finput {{ $errors->has('email') ? 'err' : '' }}"
               value="{{ old('email') }}"
               placeholder="you@example.com"
               autocomplete="email" />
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
                   placeholder="Minimum 8 characters"
                   autocomplete="new-password"
                   style="padding-right:44px;"
                   oninput="checkStrength(this.value)" />
            <button type="button" class="pw-toggle" onclick="togglePw('password', this)" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="ferr"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
        @enderror
        {{-- Strength bar --}}
        <div class="pw-strength">
            <div class="pw-strength-bar"><div class="pw-strength-fill" id="pw-fill"></div></div>
            <span class="pw-strength-text" id="pw-text"></span>
        </div>
    </div>

    {{-- Confirm Password --}}
    <div class="fg" style="margin-bottom:22px;">
        <label for="password_confirmation" class="flbl">
            <i class="bi bi-shield-lock-fill" style="color:#6366F1;"></i> Confirm Password
        </label>
        <div class="pw-wrap">
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="finput"
                   placeholder="Repeat your password"
                   autocomplete="new-password"
                   style="padding-right:44px;" />
            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation', this)" tabindex="-1">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-submit">
        <i class="bi bi-person-plus-fill"></i> Create Account
    </button>
</form>

<div class="auth-switch" style="margin-top:22px;">
    Already have an account?
    <a href="{{ route('login') }}">Sign in →</a>
</div>

@endsection
