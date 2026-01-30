@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="fade-in">
                <div class="mb-4">
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem;">
                        <i class="bi bi-arrow-left me-2"></i>Back to Roles
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-header" style="padding: 1.5rem;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-pencil-square me-2" style="font-size: 1.5rem;"></i>
                            <h5 class="mb-0" style="font-weight: 700;">Edit Role</h5>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 2rem;">
                    <form action="{{ route('roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="name" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-shield-check me-2" style="color: #6366f1;"></i>Role Name
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required style="padding: 0.75rem;">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Enter a unique name for this role</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-text-paragraph me-2" style="color: #6366f1;"></i>Description
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" style="padding: 0.75rem;">{{ old('description', $role->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Optional description of this role's permissions and purpose</span>
                            </div>
                        </div>

                        @if($role->users()->count() > 0)
                            <div class="alert alert-warning" style="border-left: 4px solid #f59e0b;">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Warning:</strong> This role is currently assigned to {{ $role->users()->count() }} user(s).
                            </div>
                        @endif

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-check-circle me-2"></i>Update Role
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
