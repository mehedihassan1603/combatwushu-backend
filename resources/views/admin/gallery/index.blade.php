@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-6">Gallery List</h2>

<a href="{{ route('admin.gallery.create') }}" class="bg-yellow-600 text-black px-4 py-2 rounded mb-4 inline-block">
    Upload New Image
</a>

<table class="w-full bg-slate-900 text-white rounded-lg overflow-hidden">
    <thead class="bg-yellow-600 text-black">
        <tr>
            <th class="p-3">#</th>
            <th class="p-3">Thumbnail</th>
            <th class="p-3">Title</th>
            <th class="p-3">Category</th>
            <th class="p-3">Created At</th>
            <th class="p-3">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr class="border-b border-slate-800">
            <td class="p-3">{{ $loop->iteration }}</td>
            <td class="p-3">
                <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}" class="w-24 h-24 object-cover rounded">
            </td>
            <td class="p-3 font-bold">{{ $item->title }}</td>
            <td class="p-3">{{ $item->category ?? '-' }}</td>
            <td class="p-3">{{ $item->created_at->format('d M Y') }}</td>
            <td class="p-3">
                <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-500">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection