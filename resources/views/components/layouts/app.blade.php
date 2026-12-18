
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 flex flex-col text-gray-800">

    <x-navbar />

    <main class="flex-grow w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <x-alert />

        {{ $slot }}
    </main>

    <x-footer />

    @stack('scripts')

</body>

</html>
