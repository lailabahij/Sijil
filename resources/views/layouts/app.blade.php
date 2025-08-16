<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            font-size: 16px;
            color: #333;
            line-height: 1.6;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .flex-grow-1 {
            flex: 1;
        }

        .container {
            padding-bottom: 30px;
        }

        .content-bg {
            background-color: #f9f9f9;
        }

        header.bg-white.shadow {
            position: sticky;
            top: 0;
            z-index: 999;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body class="font-sans antialiased d-flex flex-column min-vh-100">
    <div class="flex-grow-1">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <div class="container mt-4 content-bg">
            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <div>
        @include('layouts.footer')
    </div>
</body>
</html>
