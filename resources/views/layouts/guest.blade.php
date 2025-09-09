<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>
        
        <!-- Favicon -->
        <link href="{{asset('favicon.png')}}" rel="shortcut icon" type="image/png">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">

        <div class="min-h-screen flex items-center justify-center">
            <div class="w-full max-w-md px-8 py-6 bg-white shadow-xl rounded-2xl border-t-4 border-orange-500">
                <div class="flex justify-center mb-6">
                    <img src="{{ asset('images/logoColored.png') }}" alt="Logo" class="h-16">
                </div>
                {{ $slot }}
            </div>
        </div>

    </body>
</html>
