<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>smPOS</title>
    <script>document.documentElement.setAttribute('data-theme', localStorage.getItem('smpos-theme') || 'light')</script>
    @routes
    @vite(['resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased bg-base-100 text-base-content">
    @inertia
</body>
</html>
