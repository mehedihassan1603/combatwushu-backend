{{-- resources/views/admin/syllabus/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Syllabus List')

@section('content')
<div class="container mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-yellow-500">Syllabus List</h1>
        <a href="{{ route('admin.syllabus.create') }}" class="bg-yellow-600 px-4 py-2 rounded text-black font-bold hover:bg-yellow-500 transition">
            Upload New Syllabus
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($syllabi as $item)
            <div class="bg-slate-900 rounded-xl overflow-hidden border border-yellow-900 hover:scale-105 transition shadow-lg">
                {{-- Thumbnail --}}
                <img src="{{ asset('storage/'.$item->thumbnail) }}" class="w-full h-48 object-cover">

                <div class="p-5 text-center">
                    <h2 class="text-xl text-yellow-500 font-bold mb-1">{{ $item->name }}</h2>
                    <p class="text-sm text-gray-400 mb-2">{{ $item->belt_level }}</p>

                    <div class="flex justify-center space-x-2 mb-3">
                        @if($item->short_pdf)
                            <a href="{{ asset('storage/'.$item->short_pdf) }}" target="_blank" class="bg-yellow-600 px-3 py-1 rounded text-black font-bold text-xs hover:bg-yellow-500 transition">
                                Short PDF
                            </a>
                        @endif
                        @if($item->full_pdf)
                            <a href="{{ asset('storage/'.$item->full_pdf) }}" target="_blank" class="bg-yellow-600 px-3 py-1 rounded text-black font-bold text-xs hover:bg-yellow-500 transition">
                                Full PDF
                            </a>
                        @endif
                    </div>

                    <div class="flex justify-center space-x-2">
                        {{-- Edit / Delete buttons --}}
                        <a href="#" class="bg-blue-600 px-3 py-1 rounded text-black font-bold text-xs hover:bg-blue-500 transition">
                            Edit
                        </a>
                        <form action="#" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 px-3 py-1 rounded text-black font-bold text-xs hover:bg-red-500 transition">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection