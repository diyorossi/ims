@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Image Gallery</h2>
                <a href="{{ route('images.create') }}" class="btn btn-primary">
                    <i class="bi bi-upload"></i> Upload New Image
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
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <img src="{{ $image->public_url }}" class="card-img-top" alt="{{ $image->original_name }}" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title text-truncate" title="{{ $image->original_name }}">{{ $image->original_name }}</h6>
                                    <p class="card-text small">
                                        <strong>Size:</strong> {{ $image->formatted_size }}<br>
                                        <strong>Uploaded by:</strong> {{ $image->user->name }}<br>
                                        <strong>Date:</strong> {{ $image->created_at->format('d M Y') }}
                                    </p>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control form-control-sm" value="{{ $image->public_url }}" id="url-{{ $image->id }}" readonly>
                                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="copyToClipboard('url-{{ $image->id }}')">
                                            Copy
                                        </button>
                                    </div>
                                    @if(Gate::allows('delete-any-image') || Gate::allows('delete-own-image', $image))
                                        <form action="{{ route('images.destroy', $image) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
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
