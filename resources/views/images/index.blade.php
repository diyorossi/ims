@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                <div>
                    <h2 class="mb-1" style="font-weight: 800; color: #1a202c;">
                        <i class="bi bi-images me-2" style="color: #6366f1;"></i>Image Gallery
                    </h2>
                    <p class="text-muted mb-0">Manage and organize your images</p>
                </div>
                <a href="{{ route('images.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                    <i class="bi bi-cloud-upload me-2"></i>Upload Image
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

            @if($images->count() > 0)
                <div class="row">
                    @foreach($images as $image)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card image-card h-100 fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s;">
                                <div style="position: relative; overflow: hidden; height: 220px; background: #f8fafc;">
                                    <img src="{{ $image->public_url }}" class="card-img-top" alt="{{ $image->original_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    <div style="position: absolute; top: 10px; right: 10px;">
                                        <span class="badge" style="background: rgba(99, 102, 241, 0.95); backdrop-filter: blur(10px);">
                                            {{ $image->formatted_size }}
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body" style="padding: 1.25rem;">
                                    <h6 class="card-title text-truncate mb-2" title="{{ $image->original_name }}" style="font-weight: 700; color: #1a202c;">
                                        {{ $image->original_name }}
                                    </h6>
                                    <div class="mb-3" style="font-size: 0.85rem; color: #64748b;">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="bi bi-person me-2" style="color: #6366f1;"></i>
                                            <span>{{ $image->user->name }}</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar3 me-2" style="color: #6366f1;"></i>
                                            <span>{{ $image->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" class="form-control" value="{{ $image->public_url }}" id="url-{{ $image->id }}" readonly style="font-size: 0.75rem;">
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('url-{{ $image->id }}')" style="border-color: #e2e8f0;">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                    @if(Gate::allows('delete-any-image') || Gate::allows('delete-own-image', $image))
                                        <form action="{{ route('images.destroy', $image) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100" style="padding: 0.5rem;">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $images->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <h4>No images yet</h4>
                    <p>Start by uploading your first image!</p>
                    <a href="{{ route('images.create') }}" class="btn btn-primary">Upload Image</a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function copyToClipboard(elementId) {
    var copyText = document.getElementById(elementId);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    
    // Visual feedback
    var button = event.target;
    var originalText = button.textContent;
    button.textContent = 'Copied!';
    setTimeout(function() {
        button.textContent = originalText;
    }, 2000);
}
</script>
@endsection
