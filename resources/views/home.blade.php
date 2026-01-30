@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                <div>
                    <h2 class="mb-1" style="font-weight: 800; color: #1a202c;">
                        <i class="bi bi-speedometer2 me-2" style="color: #6366f1;"></i>Dashboard
                    </h2>
                    <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong>!</p>
                </div>
                <div class="badge" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); font-size: 0.9rem; padding: 0.5rem 1rem;">
                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst(Auth::user()->role) }}
                </div>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show fade-in" role="alert" style="border-left: 4px solid #10b981;">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stats-card fade-in" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border: none; color: white; animation-delay: 0.1s;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 opacity-75" style="font-size: 0.9rem; font-weight: 600;">Total Images</p>
                                    <h2 class="mb-0" style="font-weight: 800; font-size: 2.5rem;">{{ $totalImages }}</h2>
                                </div>
                                <div style="font-size: 2.5rem; opacity: 0.3;">
                                    <i class="bi bi-images"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stats-card fade-in" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; color: white; animation-delay: 0.2s;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 opacity-75" style="font-size: 0.9rem; font-weight: 600;">Your Images</p>
                                    <h2 class="mb-0" style="font-weight: 800; font-size: 2.5rem;">{{ $userImages }}</h2>
                                </div>
                                <div style="font-size: 2.5rem; opacity: 0.3;">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @can('manage-users')
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stats-card fade-in" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border: none; color: white; animation-delay: 0.3s;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 opacity-75" style="font-size: 0.9rem; font-weight: 600;">Total Users</p>
                                    <h2 class="mb-0" style="font-weight: 800; font-size: 2.5rem;">{{ $totalUsers }}</h2>
                                </div>
                                <div style="font-size: 2.5rem; opacity: 0.3;">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stats-card fade-in" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; color: white; animation-delay: 0.4s;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 opacity-75" style="font-size: 0.9rem; font-weight: 600;">Storage Used</p>
                                    <h2 class="mb-0" style="font-weight: 800; font-size: 1.75rem;">{{ number_format($storageUsed / 1024 / 1024, 2) }} MB</h2>
                                </div>
                                <div style="font-size: 2.5rem; opacity: 0.3;">
                                    <i class="bi bi-hdd-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card fade-in" style="animation-delay: 0.5s;">
                        <div class="card-body" style="padding: 2rem;">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-lightning-charge-fill me-2" style="font-size: 1.5rem; color: #6366f1;"></i>
                                <h5 class="mb-0" style="font-weight: 700;">Quick Actions</h5>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('images.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                                    <i class="bi bi-cloud-upload me-2"></i>Upload Image
                                </a>
                                <a href="{{ route('images.index') }}" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">
                                    <i class="bi bi-grid-3x3-gap me-2"></i>View Gallery
                                </a>
                                @can('manage-users')
                                    <a href="{{ route('users.index') }}" class="btn btn-info" style="padding: 0.75rem 1.5rem;">
                                        <i class="bi bi-people me-2"></i>Manage Users
                                    </a>
                                    <a href="{{ route('users.create') }}" class="btn btn-success" style="padding: 0.75rem 1.5rem;">
                                        <i class="bi bi-person-plus me-2"></i>Add User
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information Card -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card fade-in" style="animation-delay: 0.6s;">
                        <div class="card-body" style="padding: 2rem;">
                            <div class="d-flex align-items-center mb-4">
                                <i class="bi bi-person-badge-fill me-2" style="font-size: 1.5rem; color: #6366f1;"></i>
                                <h5 class="mb-0" style="font-weight: 700;">Profile Information</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 0.75rem;">
                                        <p class="mb-1 text-muted" style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Full Name</p>
                                        <p class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: #1a202c;">{{ Auth::user()->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 0.75rem;">
                                        <p class="mb-1 text-muted" style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Email Address</p>
                                        <p class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: #1a202c;">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="p-3" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 0.75rem;">
                                        <p class="mb-1 text-muted" style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">Account Role</p>
                                        <p class="mb-0">
                                            <span class="badge" style="background: linear-gradient(135deg, {{ Auth::user()->isMaster() ? '#ef4444' : '#6366f1' }} 0%, {{ Auth::user()->isMaster() ? '#dc2626' : '#4f46e5' }} 100%); font-size: 1rem; padding: 0.5rem 1rem;">
                                                <i class="bi bi-{{ Auth::user()->isMaster() ? 'star-fill' : 'shield-check' }} me-1"></i>{{ ucfirst(Auth::user()->role) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
