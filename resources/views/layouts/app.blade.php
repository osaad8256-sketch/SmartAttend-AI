<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SmartAttend AI') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>

        <style>
            :root {
                --bg-main: #F7F8FC;
                --bg-white: #FFFFFF;
                --primary: #5267E8;
                --violet: #8B6CE8;
                --text-main: #202B45;
                --text-muted: #8490A5;
                --border-color: #E9ECF4;
            }
            body {
                background-color: var(--bg-main);
                color: var(--text-main);
                font-family: 'Cairo', 'Inter', sans-serif;
            }
            .glass-card {
                background: #FFFFFF;
                border: 1px solid var(--border-color);
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
                border-radius: 1rem;
            }
            .sidebar-gradient {
                background: linear-gradient(180deg, #FFFFFF 0%, #F9F9FF 100%);
            }
            /* ضبط النصوص البيضاء داخل الفيديو */
            .camera-overlay-text {
                color: #FFFFFF;
                text-shadow: 0 2px 4px rgba(0,0,0,0.8);
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex" x-data="{ sidebarOpen: true }">

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

                <!-- Top Navbar -->
                @include('layouts.navigation')

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Scripts -->
        @stack('scripts')
        <script>
            lucide.createIcons();
        </script>
    </body>
</html>
