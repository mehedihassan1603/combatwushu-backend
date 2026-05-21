<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // List all gallery items
    public function index()
    {
        $items = Gallery::all();
        return view('admin.gallery.index', compact('items'));
    }

    // Show create form
    public function create()
    {
        return view('admin.gallery.create');
    }

    // Store new gallery item
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'title' => $request->title,
            'category' => $request->category,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item uploaded!');
    }

    // Delete gallery item
    public function destroy(Gallery $gallery)
    {
        // Delete image file from storage
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        // Delete record from DB
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted!');
    }
    public function api()
    {
        return response()->json(Gallery::all());
    }
}