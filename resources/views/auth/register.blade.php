@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="fade-in">
                <div class="text-center mb-4">
                    <div style="display: inline-block; padding: 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 1rem; margin-bottom: 1rem;">
                        <i class="bi bi-person-plus" style="font-size: 2.5rem; color: white;"></i>
                    </div>
                    <h2 style="font-weight: 800; color: #1a202c; margin-bottom: 0.5rem;">Create Account</h2>
                    <p class="text-muted">Join us and start managing your images</p>
                </div>
                
                <div class="card">
                    <div class="card-body" style="padding: 2.5rem;">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-person me-2" style="color: #6366f1;"></i>{{ __('Name') }}
                            </label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus style="padding: 0.875rem 1rem; font-size: 1rem;">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-envelope me-2" style="color: #6366f1;"></i>{{ __('Email Address') }}
                            </label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" style="padding: 0.875rem 1rem; font-size: 1rem;">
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
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" style="padding: 0.875rem 1rem; font-size: 1rem;">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <div class="form-text mt-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Minimum 8 characters required</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-lock-fill me-2" style="color: #6366f1;"></i>{{ __('Confirm Password') }}
                            </label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" style="padding: 0.875rem 1rem; font-size: 1rem;">
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success" style="padding: 0.875rem; font-size: 1rem; font-weight: 600;">
                                <i class="bi bi-person-check me-2"></i>{{ __('Register') }}
                            </button>
                        </div>
                        
                        <hr class="my-4">
                        <div class="text-center">
                            <span class="text-muted">Already have an account?</span>
                            <a href="{{ route('login') }}" class="text-decoration-none ms-2" style="color: #6366f1; font-weight: 600;">
                                Sign In
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
