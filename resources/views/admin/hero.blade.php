<!DOCTYPE html>
<html>
<head>
    <title>Admin - Hero</title>
    <style>
        body { font-family: Arial; padding: 40px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; }
        button { padding: 10px 20px; background: black; color: white; border: none; }
        .success { color: green; }
    </style>
</head>
<body>

<h2>Hero Section</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('admin.hero.store') }}">
    @csrf

    <label>Title</label>
    <input type="text" name="title" value="{{ $hero->title ?? '' }}">

    <label>Subtitle</label>
    <textarea name="subtitle">{{ $hero->subtitle ?? '' }}</textarea>

    <label>Button Text</label>
    <input type="text" name="button_text" value="{{ $hero->button_text ?? '' }}">

    <label>Button Link</label>
    <input type="text" name="button_link" value="{{ $hero->button_link ?? '' }}">

    <button type="submit">Save</button>
</form>

</body>
</html>