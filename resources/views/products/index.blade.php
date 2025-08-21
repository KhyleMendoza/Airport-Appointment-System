<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <h1 class="text-red-500">hello products</h1>
    <div>
        <a href="{{ route('products.create') }}" class="text-blue-500">create products</a>
    </div>
    <a href="{{ route('dashboard') }}" class="text-blue-500">dashboard</a>
</html>
