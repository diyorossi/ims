@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h2 class="mb-4">Dashboards</h2>
            
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Total Images</h5>
                            <h2 class="card-text">{{ $totalImages }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Your Images</h5>
                            <h2 class="card-text">{{ $userImages }}</h2>
                        </div>
                    </div>
                </div>
                @can('manage-users')
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <h2 class="card-text">{{ $totalUsers }}</h2>
                        </div>
                    </div>
                </div>
                @endcan
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Storage Used</h5>
                            <h2 class="card-text">{{ number_format($storageUsed / 1024 / 1024, 2) }} MB</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('images.create') }}" class="btn btn-primary me-2">
                                <i class="bi bi-upload"></i> Upload Image
                            </a>
                            <a href="{{ route('images.index') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-images"></i> View All Images
                            </a>
                            @can('manage-users')
                                <a href="{{ route('users.create') }}" class="btn btn-info">
                                    <i class="bi bi-person-plus"></i> Create User
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">User Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                            <p><strong>Role:</strong> <span class="badge bg-{{ Auth::user()->isMaster() ? 'danger' : 'primary' }}">{{ ucfirst(Auth::user()->role) }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
