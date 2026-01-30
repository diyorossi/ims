<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class ImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of images.
     */
    public function index()
    {
        $images = Image::with('user')->latest()->paginate(12);
        return view('images.index', compact('images'));
    }

    /**
     * Show the form for uploading a new image.
     */
    public function create()
    {
        return view('images.create');
    }

    /**
     * Store a newly uploaded image.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB max
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            
            // Store in storage/app/public/images
            $path = $file->storeAs('images', $filename, 'public');
            
            // Create public URL
            $publicUrl = url('cdn/' . $filename);

            $image = Image::create([
                'user_id' => auth()->id(),
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'public_url' => $publicUrl,
            ]);

            return redirect()->route('images.index')
                ->with('success', 'Image uploaded successfully!');
        }

        return back()->with('error', 'Failed to upload image.');
    }

    /**
     * Remove the specified image.
     */
    public function destroy(Image $image)
    {
        // Check if user can delete this image
        if (Gate::allows('delete-any-image') || Gate::allows('delete-own-image', $image)) {
            // Delete the file from storage
            Storage::disk('public')->delete($image->path);
            
            // Delete the database record
            $image->delete();

            return redirect()->route('images.index')
                ->with('success', 'Image deleted successfully!');
        }

        return back()->with('error', 'You are not authorized to delete this image.');
    }

    /**
     * Serve image publicly (CDN-style).
     */
    public function serve($filename)
    {
        $image = Image::where('filename', $filename)->firstOrFail();
        $path = storage_path('app/public/' . $image->path);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }
}
