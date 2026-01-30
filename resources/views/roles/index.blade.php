@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                <div>
                    <h2 class="mb-1" style="font-weight: 800; color: #1a202c;">
                        <i class="bi bi-shield-lock me-2" style="color: #6366f1;"></i>Role Management
                    </h2>
                    <p class="text-muted mb-0">Manage system roles and permissions</p>
                </div>
                <a href="{{ route('roles.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                    <i class="bi bi-plus-circle me-2"></i>Add Role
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
                    @if($roles->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Description</th>
                                        <th style="width: 120px;">Users</th>
                                        <th style="width: 200px; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td style="font-weight: 600; color: #64748b;">
                                                #{{ $role->id }}
                                            </td>
                                            <td style="font-weight: 600; color: #1a202c;">
                                                <i class="bi bi-shield-check me-2" style="color: #6366f1;"></i>{{ $role->name }}
                                                @if(in_array($role->slug, ['master', 'admin']))
                                                    <span class="badge bg-warning text-dark ms-2">System</span>
                                                @endif
                                            </td>
                                            <td style="color: #64748b;">
                                                <code>{{ $role->slug }}</code>
                                            </td>
                                            <td style="color: #64748b;">
                                                {{ Str::limit($role->description, 50) }}
                                            </td>
                                            <td style="text-align: center;">
                                                <span class="badge bg-info">{{ $role->users_count }} users</span>
                                            </td>
                                            <td style="text-align: center;">
                                                <div class="d-flex gap-2 justify-content-center">
                                                    @if(!in_array($role->slug, ['master']))
                                                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning" style="padding: 0.375rem 0.75rem;">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    @endif
                                                    @if(!in_array($role->slug, ['master', 'admin']))
                                                        <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.375rem 0.75rem;">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $roles->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <h4>No roles yet</h4>
                            <p>Create your first role!</p>
                            <a href="{{ route('roles.create') }}" class="btn btn-primary">Create Role</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
