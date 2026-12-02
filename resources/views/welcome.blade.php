<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#017dbe">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-title" content="Matches">
        <meta name="description" content="Mobile-first precision rifle match designer for the Pretoria Precision Rifle Club.">

        <title>{{ config('app.name', 'Match Designer') }}</title>

        <link rel="manifest" href="/build/manifest.webmanifest">
        <link rel="icon" href="/icons/icon-192.png" sizes="192x192" type="image/png">
        <link rel="apple-touch-icon" href="/icons/icon-192.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-[#1b1b18] antialiased min-h-screen flex items-center justify-center p-6">
        <main class="w-full max-w-md text-center">
            <h1 class="text-2xl font-semibold mb-2">{{ config('app.name', 'Match Designer') }}</h1>
            <p class="text-sm text-gray-600 mb-6">
                Mobile-first precision rifle match designer for the Pretoria Precision Rifle Club.
            </p>
            <p class="text-xs text-gray-500">
                Scaffold ready. Catalog, match, stage and engagement editors arrive in later workers.
            </p>
        </main>
    </body>
</html>
