@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="fade-in">
                <div class="mb-4">
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem;">
                        <i class="bi bi-arrow-left me-2"></i>Back to Users
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-header" style="padding: 1.5rem;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-plus me-2" style="font-size: 1.5rem;"></i>
                            <h5 class="mb-0" style="font-weight: 700;">Create New User</h5>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 2rem;">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="name" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-person me-2" style="color: #6366f1;"></i>Full Name
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required style="padding: 0.75rem;">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-envelope me-2" style="color: #6366f1;"></i>Email Address
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required style="padding: 0.75rem;">
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-lock me-2" style="color: #6366f1;"></i>Password
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required style="padding: 0.75rem;">
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Minimum 8 characters required</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-lock-fill me-2" style="color: #6366f1;"></i>Confirm Password
                            </label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="padding: 0.75rem;">
                        </div>

                        <div class="mb-4">
                            <label for="role_id" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-shield-check me-2" style="color: #6366f1;"></i>User Role
                            </label>
                            <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required style="padding: 0.75rem;">
                                <option value="">Select a role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Select the appropriate role for this user</span>
                            </div>
                        </div>

                        <div class="alert alert-info" style="border-left: 4px solid #06b6d4;">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Note:</strong> Different roles have different permissions. Make sure to select the appropriate role for the user.
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-person-plus me-2"></i>Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
