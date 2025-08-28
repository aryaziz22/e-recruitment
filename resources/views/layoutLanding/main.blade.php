{{-- File: resources/views/layoutLanding/main.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Lamar | Cari Lowongan Kerja' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; }
        .hero-bg { background-color: #f0fafa; }
    </style>
</head>
<body class="text-gray-800">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- HEADER --}}
        <header class="py-6">
            <div class="flex justify-between items-center">
                
                {{-- Logo --}}
                <div class="text-2xl font-bold text-sky-600">Lamar</div>
                
                {{-- Navigation --}}
                    @php
                        $navbarMenu = require resource_path('views/layoutLanding/navbar-menu-list.php');
                    @endphp
                    <nav class="hidden md:flex items-center space-x-8">
                        @include('layoutLanding.navbar-menu-recursive', ['menu' => $navbarMenu])
                    </nav>

                {{-- Buttons --}}
                <div class="hidden md:flex items-center space-x-3">
                    <a href="#" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">Masuk</a>
                    <a href="#" class="flex items-center px-4 py-2 rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                        <span>Daftar</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="ml-2" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 
                            .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 
                            8.5H1.5A.5.5 0 0 1 1 8z"/>
                        </svg>
                    </a>
                </div>

                {{-- Mobile menu button --}}
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </header>
        {{-- END HEADER --}}

        {{-- MAIN CONTENT --}}
        <main>
            {{ $slot }}
        </main>
        {{-- END MAIN --}}

        {{-- FOOTER --}}
        <footer class="border-t border-gray-200 mt-16 py-8">
            <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500 space-y-4 sm:space-y-0">
                <p>&copy; {{ date('Y') }} Lamar. All Rights Reserved.</p>
                <div class="flex items-center space-x-6">
                    <a href="#" class="hover:text-gray-800">Tentang Kami</a>
                    <a href="#" class="hover:text-gray-800">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-800">Disclaimer</a>
                    <a href="#" class="hover:text-gray-800">Terms & Conditions</a>
                </div>
            </div>
        </footer>
        {{-- END FOOTER --}}

    </div>

    @stack('scripts')
</body>
</html>
