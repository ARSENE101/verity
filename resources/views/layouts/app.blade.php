<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Verity') }} - @yield('title', 'Truth Discovery Platform')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Updated Verity Design System */
            --bg-main: #0A0E14;
            --bg-card: #151921;
            --border-subtle: #1E2329;
            
            --text-primary: #E8EAED;
            --text-secondary: #9BA1A6;
            
            --accent-main: #3B82F6;
            
            /* Status Colors - Only in Cases */
            --status-verified: #10B981;
            --status-disputed: #EF4444;
            --status-pending: #F59E0B;
            --status-neutral: #64748B;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .card {
            background-color: var(--bg-card);
            border-radius: 12px;
        }

        .btn-primary {
            background-color: var(--accent-main);
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-subtle);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #2A3139;
        }

        /* Smooth transitions */
        a, button {
            transition: all 0.2s ease;
        }

        /* Nav hover states */
        nav a:hover {
            background-color: #1E2329 !important;
        }
    </style>
</head>

<body>
    <div id="app" class="flex h-screen overflow-hidden">
        
        <!-- LEFT SIDEBAR (Instagram-style) -->
        @auth
        <aside class="h-screen fixed left-0 top-0 flex flex-col p-6 overflow-y-auto" style="width: 280px; background-color: #0A0E14; border-right: 1px solid #1E2329;">
            <!-- Logo -->
            <div class="mb-8">
                <a href="{{ url('/') }}" class="text-2xl font-bold flex items-center space-x-2" style="color: #3B82F6;">
                    <span>⚖️</span>
                    <span>Verity</span>
                </a>
            </div>

            <!-- User Profile Card -->
            <div class="mb-8 p-4 rounded-lg" style="background-color: #151921; border: 1px solid #1E2329;">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg" style="background-color: #1E2329; color: #3B82F6;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate" style="color: #E8EAED;">{{ Auth::user()->name }}</p>
                        <p class="text-xs truncate" style="color: #9BA1A6;">{{ '@' . strtolower(str_replace(' ', '', Auth::user()->name)) }}</p>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div>
                        <div class="font-bold" style="color: #E8EAED;">{{ Auth::user()->cases_created ?? 0 }}</div>
                        <div style="color: #9BA1A6;">Posts</div>
                    </div>
                    <div>
                        <div class="font-bold" style="color: #E8EAED;">{{ Auth::user()->reputation_score ?? 0 }}</div>
                        <div style="color: #9BA1A6;">Rep</div>
                    </div>
                    <div>
                        <div class="font-bold" style="color: #10B981;">{{ Auth::user()->cases_won ?? 0 }}</div>
                        <div style="color: #9BA1A6;">Wins</div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-2">
                <a href="{{ route('posts.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('posts.index') ? 'bg-gray-800' : '' }}" style="color: {{ request()->routeIs('posts.index') ? '#E8EAED' : '#9BA1A6' }};">
                    <span class="text-xl">🏠</span>
                    <span class="font-medium">Feed</span>
                </a>
                <a href="{{ route('posts.trending') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('posts.trending') ? 'bg-gray-800' : '' }}" style="color: {{ request()->routeIs('posts.trending') ? '#E8EAED' : '#9BA1A6' }};">
                    <span class="text-xl">🔥</span>
                    <span class="font-medium">Explore</span>
                </a>
                <a href="{{ route('cases.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('cases.*') ? 'bg-gray-800' : '' }}" style="color: {{ request()->routeIs('cases.*') ? '#E8EAED' : '#9BA1A6' }};">
                    <span class="text-xl">⚖️</span>
                    <span class="font-medium">Cases</span>
                </a>
                <a href="{{ route('posts.create') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('posts.create') ? 'bg-gray-800' : '' }}" style="color: {{ request()->routeIs('posts.create') ? '#E8EAED' : '#9BA1A6' }};">
                    <span class="text-xl">➕</span>
                    <span class="font-medium">Create</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-gray-800' : '' }}" style="color: {{ request()->routeIs('profile.*') ? '#E8EAED' : '#9BA1A6' }};">
                    <span class="text-xl">👤</span>
                    <span class="font-medium">Profile</span>
                </a>
            </nav>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4" style="border-top: 1px solid #1E2329;">
                @csrf
                <button type="submit" class="flex items-center space-x-3 px-4 py-3 rounded-lg w-full" style="color: #9BA1A6;">
                    <span class="text-xl">🚪</span>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </aside>
        @endauth

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 overflow-y-auto" style="@auth margin-left: 280px; @endauth">
            <!-- Top Header (for guests) -->
            @guest
            <div class="sticky top-0 z-10 px-6 py-4 flex items-center justify-between" style="background-color: #0A0E14; border-bottom: 1px solid #1E2329;">
                <a href="{{ url('/') }}" class="text-2xl font-bold flex items-center space-x-2" style="color: #3B82F6;">
                    <span>⚖️</span>
                    <span>Verity</span>
                </a>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-sm hover:underline" style="color: #9BA1A6;">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-medium" style="background-color: #3B82F6; color: #fff;">Sign up</a>
                </div>
            </div>
            @endguest

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mx-6 mt-6 p-4 rounded-lg" style="background-color: #10B981; color: #fff;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mx-6 mt-6 p-4 rounded-lg" style="background-color: #EF4444; color: #fff;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </main>

    </div>

    <!-- Claim Reel Modal (Global) -->
    @include('components.claim-reel-modal')
</body>
</html>
