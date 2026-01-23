<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Grocery Inventory System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfcfc;
            color: #111827;
        }

        .auth-card {
            background: white;
            border: 1px solid #f3f4f6;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border-radius: 1.5rem;
            width: 100%;
            max-width: 440px;
            padding: 3rem;
            transition: all 0.3s ease;
        }

        .auth-logo {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            display: inline-block;
        }

        .text-emerald {
            color: #10b981;
        }

        .input-elegant {
            border-radius: 0.75rem !important;
            border-color: #e5e7eb !important;
            padding: 0.75rem 1rem !important;
            transition: all 0.2s !important;
        }

        .input-elegant:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1) !important;
        }

        .btn-elegant {
            background: #111827;
            color: white;
            border-radius: 0.75rem;
            padding: 1rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-elegant:hover {
            background: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center p-6">
        <div class="text-center mb-8">
            <a href="/" class="no-underline">
                <span class="auth-logo">🏪</span>
                <h2 class="text-xl font-extrabold tracking-tight">{{ config('app.name') }}</h2>
            </a>
        </div>

        <div class="auth-card">
            <div class="mb-10 text-center">
                <h1 class="text-3xl font-black text-gray-900 mb-2">{{ $title ?? 'Welcome back' }}</h1>
                <p class="text-gray-500 font-medium">{{ $subtitle ?? 'Please enter your details to continue' }}</p>
            </div>

            {{ $slot }}
        </div>

        <div class="mt-8 text-sm text-gray-400 font-medium">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Pure Efficiency.
        </div>
    </div>
</body>

</html>