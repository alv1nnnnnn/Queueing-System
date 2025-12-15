<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <title>Queueing System</title>
    @include('partials.head')
    @livewireStyles
</head>
<body class="min-h-screen bg-white text-black">
    {{ $slot }}

    @livewireScripts
    @fluxScripts
</body>
</html>
