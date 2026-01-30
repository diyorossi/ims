@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="fade-in">
                <div class="mb-4">
                    <a href="{{ route('images.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem;">
                        <i class="bi bi-arrow-left me-2"></i>Back to Gallery
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-header" style="padding: 1.5rem;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-cloud-upload me-2" style="font-size: 1.5rem;"></i>
                            <h5 class="mb-0" style="font-weight: 700;">Upload New Image</h5>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 2rem;">
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="image" class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-file-image me-2" style="color: #6366f1;"></i>Select Image File
                            </label>
                            <div class="position-relative">
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" required onchange="previewImage(event)" style="padding: 0.75rem;">
                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text mt-2" style="display: flex; align-items-center; gap: 0.5rem;">
                                <i class="bi bi-info-circle" style="color: #6366f1;"></i>
                                <span>Supported formats: JPG, PNG, GIF, WebP • Max size: 10MB</span>
                            </div>
                        </div>

                        <div class="mb-4" id="preview-container" style="display: none;">
                            <label class="form-label" style="font-weight: 600; color: #1a202c;">
                                <i class="bi bi-eye me-2" style="color: #6366f1;"></i>Preview
                            </label>
                            <div class="text-center p-3" style="background: #f8fafc; border-radius: 0.75rem; border: 2px dashed #e2e8f0;">
                                <img id="preview" src="" alt="Preview" style="max-width: 100%; max-height: 400px; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('images.index') }}" class="btn btn-secondary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">
                                <i class="bi bi-cloud-upload me-2"></i>Upload Image
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var preview = document.getElementById('preview');
        var container = document.getElementById('preview-container');
        preview.src = reader.result;
        container.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
