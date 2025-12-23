@extends('layouts.guest-auth')

@section('content')
    <style>
        body { background: linear-gradient(180deg,#f8fafc 0%, #eef2f6 100%); }
        .login-wrap{ display:flex; align-items:center; justify-content:center; min-height:75vh; padding:24px }
        .login-card{ width:420px; max-width:100%; background:#ffffff; border-radius:12px; box-shadow:0 12px 30px rgba(31,45,61,0.08); padding:28px }
        .brand{ text-align:center; margin-bottom:14px }
        .brand h2{ margin:0; font-size:22px; font-weight:600; color:#222 }
        .muted{ color:#6c757d; font-size:13px }
        .form-group{ margin-bottom:14px }
        .form-control{ height:44px; border-radius:8px; box-shadow:none }
        .form-control:focus{ box-shadow:0 0 0 0.15rem rgba(78,115,223,0.15); border-color:#4e73df }
        .btn-login{ width:140px }
        .small-link{ font-size:13px; color:#6c757d }
        @media (max-width:500px){ .login-card{ padding:18px } .btn-login{ width:100% } }
    </style>

    <div class="login-wrap">
        <div class="login-card">
            <div class="brand">
                <h2>MobilKredit</h2>
                <div class="muted">Masuk untuk melanjutkan</div>
            </div>

            <!-- Session Status -->
            @if(session('status'))
                <div class="alert alert-info">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control">
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control">
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <label class="mb-0" style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remember"> <span class="small-link">Remember me</span></label>
                    @if (Route::has('password.request'))
                        <a class="small-link" href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <div class="d-flex align-items-center" style="gap:12px">
                    <button class="btn btn-primary btn-login" type="submit">{{ __('Log in') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection
