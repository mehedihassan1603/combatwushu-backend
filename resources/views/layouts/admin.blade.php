{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-950 border-r border-yellow-900/20 flex-shrink-0">
        <div class="p-6 text-center border-b border-yellow-900/20">
            <h1 class="text-2xl font-bold text-yellow-500">Admin Panel</h1>
        </div>
        <nav class="p-4 space-y-2">
            <a href="{{ url('/admin/dashboard') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Dashboard</a>
            <a href="{{ url('/admin/syllabus') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Syllabus</a>
            <a href="{{ url('/admin/gallery') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Gallery</a>
            <a href="{{ url('/admin/hero') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Hero Section</a>
            <a href="{{ url('/admin/classes') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Classes</a>
            <a href="{{ url('/admin/instructors') }}" class="block px-4 py-2 rounded hover:bg-yellow-600 hover:text-black transition">Instructors</a>
        </nav>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-6">
        {{-- Header --}}
        <header class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-yellow-500">@yield('title', 'Dashboard')</h2>
            {{-- Optional top-right content --}}
        </header>

        {{-- Content Section --}}
        <div>
            @yield('content')
        </div>
    </main>

</body>
</html>