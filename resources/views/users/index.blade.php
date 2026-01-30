@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                <div>
                    <h2 class="mb-1" style="font-weight: 800; color: #1a202c;">
                        <i class="bi bi-people me-2" style="color: #6366f1;"></i>User Management
                    </h2>
                    <p class="text-muted mb-0">Manage system users and permissions</p>
                </div>
                <a href="{{ route('users.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                    <i class="bi bi-person-plus me-2"></i>Add User
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card fade-in" style="animation-delay: 0.1s;">
                <div class="card-body" style="padding: 0;">
                    @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th style="width: 120px;">Role</th>
                                        <th style="width: 150px;">Created</th>
                                        <th style="width: 200px; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td style="font-weight: 600; color: #64748b;">
                                                #{{ $user->id }}
                                            </td>
                                            <td style="font-weight: 600; color: #1a202c;">
                                                <i class="bi bi-person-circle me-2" style="color: #6366f1;"></i>{{ $user->name }}
                                            </td>
                                            <td style="color: #64748b;">
                                                <i class="bi bi-envelope me-2" style="color: #6366f1;"></i>{{ $user->email }}
                                            </td>
                                            <td>
                                                <span class="badge" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                                                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                            <td style="color: #64748b;">
                                                <i class="bi bi-calendar3 me-2" style="color: #6366f1;"></i>{{ $user->created_at->format('d M Y') }}
                                            </td>
                                            <td style="text-align: center;">
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning" style="padding: 0.375rem 0.75rem;">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.375rem 0.75rem;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <h4>No users yet</h4>
                            <p>Create your first admin user!</p>
                            <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
