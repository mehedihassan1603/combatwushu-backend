<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;

class HeroController extends Controller
{
    public function index()
    {
        $hero = Hero::first();
        return view('admin.hero', compact('hero'));
    }

    public function store(Request $request)
    {
        Hero::updateOrCreate(
            ['id' => 1],
            $request->only('title','subtitle','button_text','button_link')
        );

        return redirect()->back()->with('success', 'Hero updated successfully!');
    }
}