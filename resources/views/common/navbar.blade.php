<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>{{ config('app.name', 'Laravel') }}</title>
      <link rel="icon" type="image/svg+xml" href="{{ asset(config('app.favicon')) }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">

     <style>
        :root {
            --color-primary: #1e3a8a;
            --color-accent: #3b82f6;
            --color-accent-light: #60a5fa;
            --color-white: #ffffff;
            --color-black: #000000;
            --color-brand: #036BB2;
            --color-card-glass: rgba(255, 255, 255, 0.9);
            --color-card-shadow: 0 6px 32px 0 rgba(0, 0, 0, 0.1);
            --color-card-shadow-hover: 0 16px 48px 0 rgba(59, 130, 246, 0.22);
            --color-btn-gradient: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
            --color-btn-gradient-hover: linear-gradient(90deg, #60a5fa 0%, #3b82f6 100%);
            --color-btn-shadow: 0 4px 24px 0 rgba(59, 130, 246, 0.18);
            --radius-lg: 20px;
            --radius-btn: 12px;
            --space-xs: 12px;
            --space-sm: 18px;
            --space-md: 24px;
            --space-lg: 32px;
            --space-xl: 48px;
            --space-xxl: 80px;
            --font-xl: 1.25rem;
            --font-md: 1.15rem;
            --font-normal: 400;
            --font-medium: 500;
            --font-semibold: 600;
            --container-max: 1400px;
        }

        /* Header Styles */
       header {
            position: fixed;
            top: 0;
            width: 100%;
            backdrop-filter: blur(15px);
            /* background: var(--color-card-glass); */
            background: rgba(59, 130, 246, 0.9) !important;
            color: var(--color-primary);
            padding: 0rem 5.8rem 0rem 4.5rem;
        }

        header nav>div:first-child input {
            background: transparent;
            border: 1px solid rgba(59, 130, 246, 0.5);
        }

        header nav div:first-child>a:nth-child(2),
        header nav div:first-child>a:nth-child(3), 
        header nav div:first-child>a:nth-child(4) {
            color: #ffffff;
            /* color: var(--color-black); */
            font-size: var(--font-md);
        }

        header nav div:first-child>a:nth-child(2):hover,
        header nav div:first-child>a:nth-child(3):hover,
        header nav div:first-child>a:nth-child(4):hover {
            color: #f59e42;
        }

        header nav>div:nth-child(2) a:first-child:hover {
            border: 1px solid rgba(59, 130, 246, 0.5);
        }

        header nav>div:nth-child(2) a:nth-child(2) {
            border: 1px solid rgba(59, 130, 246, 0.5);
        }

        @media screen and (max-width: 360px) {
            header {
                padding: 0rem 0rem 0rem 0rem;
            }
 
            header nav div:first-child>a:nth-child(2),
            header nav div:first-child>a:nth-child(3),
            header nav div:first-child>a:nth-child(4) {
                font-size: 14px;
                white-space: nowrap;
            }
        }
    </style>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>




<body class="bg-[#FDFDFC] text-[#1b1b18] min-h-screen overflow-x-hidden">
    <!-- Sticky Header -->

    <header class="sticky top-0 left-0 right-0 w-full text-sm z-50">
        <nav class="flex items-center justify-between px-6 py-2 mx-6 lg:mx-8 mt-0 rounded-md">
            <!-- Left nav -->
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="nav-logo">
                    <img style="height: 50px; width:50px;" src="{{ asset('assets/Images/logosentosa (2).svg') }}" alt="Logo">
                </a>
                <a href="{{ url('/') }}" class="text-sm hover:underline {{ request()->is('/') ? 'font-semibold underline' : '' }}">Home</a>
                <a href="{{ url('/aboutus') }}" class="text-sm hover:underline {{ request()->is('aboutus') ? 'font-semibold underline' : '' }}">About Us</a>
                <a href="{{ url('/search') }}" class="text-sm hover:underline {{ request()->is('search') ? 'font-semibold underline' : '' }}">Search</a>
            </div>
            <!-- Right nav -->
            <div class="flex items-center gap-4">
                @auth
                <a
                    href="{{ url('/dashboard') }}"
                    class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal">
                    Dashboard
                </a>
                @endauth
            </div>
        </nav>
    </header>