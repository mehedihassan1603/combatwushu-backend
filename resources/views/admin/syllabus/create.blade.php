@extends('layouts.admin')

@section('title', 'Upload Syllabus')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold text-yellow-500 mb-6">Upload New Syllabus</h1>

    @if(session('success'))
        <div class="bg-green-600 text-white px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-600 text-white px-4 py-2 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/admin/syllabus') }}" method="POST" enctype="multipart/form-data" class="bg-slate-900 p-6 rounded-xl shadow-lg space-y-4">
        @csrf

        <div>
            <label class="block text-yellow-400 font-semibold mb-1" for="name">Syllabus Name</label>
            <input type="text" name="name" id="name" placeholder="Enter syllabus name"
                class="w-full px-4 py-2 rounded bg-slate-800 text-white border border-yellow-700 focus:outline-none focus:border-yellow-500">
        </div>

        <div>
            <label class="block text-yellow-400 font-semibold mb-1" for="belt_level">Belt Level</label>
            <select name="belt_level" id="belt_level"
                class="w-full px-4 py-2 rounded bg-slate-800 text-white border border-yellow-700 focus:outline-none focus:border-yellow-500">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select>
        </div>

        <div>
            <label class="block text-yellow-400 font-semibold mb-1" for="thumbnail">Thumbnail Image</label>
            <input type="file" name="thumbnail" id="thumbnail"
                class="w-full text-white bg-slate-800 border border-yellow-700 rounded px-4 py-2 focus:outline-none">
        </div>

        <div>
            <label class="block text-yellow-400 font-semibold mb-1" for="short_pdf">Short PDF</label>
            <input type="file" name="short_pdf" id="short_pdf"
                class="w-full text-white bg-slate-800 border border-yellow-700 rounded px-4 py-2 focus:outline-none">
        </div>

        <div>
            <label class="block text-yellow-400 font-semibold mb-1" for="full_pdf">Full PDF</label>
            <input type="file" name="full_pdf" id="full_pdf"
                class="w-full text-white bg-slate-800 border border-yellow-700 rounded px-4 py-2 focus:outline-none">
        </div>

        <button type="submit"
            class="bg-yellow-600 hover:bg-yellow-500 text-black font-bold px-6 py-2 rounded transition-colors">
            Upload Syllabus
        </button>
    </form>
</div>
@endsection