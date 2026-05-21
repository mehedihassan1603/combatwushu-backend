@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Upload Gallery Image</h2>

<form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <input type="text" name="title" placeholder="Image Title" class="border p-2 w-full text-black">
    <input type="text" name="category" placeholder="Category" class="border p-2 w-full text-black">
    <input type="file" name="image" class="border p-2 w-full text-black">
    <button type="submit" class="bg-yellow-600 px-4 py-2 text-black font-bold rounded">Upload</button>
</form>
@endsection