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
    <input type="text" name="name" placeholder="name">
    <input type="text" name="code" placeholder="code">
    <input type="text" name="quantity" placeholder="quantity">
    <input type="text" name="price" placeholder="price">
    <input type="text" name="description" placeholder="description">
    <button type="submit">create</button>
    <div>
        <a href="{{ route('products.index')}}">Back to products</a>
    </div>
    <a href="{{ route('dashboard') }}" class="text-blue-500">dashboard</a>
</html>
