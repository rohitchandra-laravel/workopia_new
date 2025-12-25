<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <title>{{ $title ?? 'Workopia | Find and List Your Jobs' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>

    </style>

</head>

<body class="min-h-screen flex flex-col">

<div class="flex-1 flex flex-col">
    <x-header></x-header>
    @if (request()->routeIs('home'))
        <x-hero></x-hero>
        <x-top-banner></x-top-banner>
    @endif

    <main class="xl:container mx-auto p-4 mt-4 flex-1">
        {{ $slot }}
    </main>
</div>

<x-footer></x-footer>


<script src="{{ asset('js/script.js') }}"></script>


</body>

</html>
