<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Syllabus;

class SyllabusController extends Controller
{
    // List all syllabus
    public function index()
    {
        $syllabi = Syllabus::all();
        return view('admin.syllabus.index', compact('syllabi'));
    }

    // Show create form
    public function create()
    {
        return view('admin.syllabus.create');
    }

    // Store uploaded syllabus
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'belt_level' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'short_pdf' => 'required|mimes:pdf|max:10240',
            'full_pdf' => 'required|mimes:pdf|max:20480',
        ]);

        $thumb = $request->file('thumbnail')->store('syllabus', 'public');
        $shortPdf = $request->file('short_pdf')->store('syllabus', 'public');
        $fullPdf = $request->file('full_pdf')->store('syllabus', 'public');

        Syllabus::create([
            'name' => $request->name,
            'belt_level' => $request->belt_level,
            'thumbnail' => $thumb,
            'short_pdf' => $shortPdf,
            'full_pdf' => $fullPdf,
        ]);

        return back()->with('success','Syllabus uploaded!');
    }

    // API endpoint
    public function api()
    {
        return response()->json(Syllabus::all());
    }
}