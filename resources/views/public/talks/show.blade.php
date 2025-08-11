
{{-- resources/views/public/talks/show.blade.php --}}






<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $talk->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="max-w-2xl mx-auto mt-10 font-sans">
    <h1 class="text-3xl font-bold mb-4">{{ $talk->title }}</h1>
    <p class="mb-2"><strong>Speaker:</strong> {{ $talk->speaker->name ?? 'Unknown' }}</p>
    <p class="mb-4"><strong>Description:</strong> {{ $talk->description }}</p>
</body>
</html>
