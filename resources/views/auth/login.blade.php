@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="fade-in">
                <div class="text-center mb-4">
                    <div style="display: inline-block; padding: 1rem; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border-radius: 1rem; margin-bottom: 1rem;">
                        <i class="bi bi-box-arrow-in-right" style="font-size: 2.5rem; color: white;"></i>
                    </div>
                    <h2 style="font-weight: 800; color: #1a202c; margin-bottom: 0.5rem;">Welcome Back!</h2>
                    <p class="text-muted">Sign in to your account to continue</p>
                </div>
                
                <div class="card">
                    <div class="card-body" style="padding: 2.5rem;">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-envelope me-2" style="color: #6366f1;"></i>{{ __('Email Address') }}
                            </label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus style="padding: 0.875rem 1rem; font-size: 1rem;">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-lock me-2" style="color: #6366f1;"></i>{{ __('Password') }}
                            </label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" style="padding: 0.875rem 1rem; font-size: 1rem;">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="width: 1.125rem; height: 1.125rem; margin-top: 0.125rem;">
                                <label class="form-check-label" for="remember" style="margin-left: 0.5rem; color: #64748b;">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary" style="padding: 0.875rem; font-size: 1rem; font-weight: 600;">
                                <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Login') }}
                            </button>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center">
                                <a class="text-decoration-none" href="{{ route('password.request') }}" style="color: #6366f1; font-weight: 600;">
                                    <i class="bi bi-key me-1"></i>{{ __('Forgot Your Password?') }}
                                </a>
                            </div>
                        @endif
                        
                        @if (Route::has('register'))
                            <hr class="my-4">
                            <div class="text-center">
                                <span class="text-muted">Don't have an account?</span>
                                <a href="{{ route('register') }}" class="text-decoration-none ms-2" style="color: #6366f1; font-weight: 600;">
                                    Sign Up
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
