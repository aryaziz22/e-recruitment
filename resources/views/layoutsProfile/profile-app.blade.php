<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $pageTitle ?? config('app.name', 'Laravel') }}</title>

    {{-- AlpineJS untuk interaktivitas --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F6F8FA] font-sans antialiased">

    <div x-data="{ sidebarOpen: window.innerWidth >= 1024 }" class="min-h-screen flex">

        {{-- Komponen navigasi/sidebar Anda --}}
        <x-profile-navigation :active="$leftMenuActive ?? ''" />

        <div class="flex-1 flex flex-col transition-all duration-300 ease-in-out"
            :class="{ 'lg:ml-64': sidebarOpen, 'lg:ml-20': !sidebarOpen }">

            {{-- Header --}}
            <header class="bg-white shadow-sm px-4 sm:px-6 py-4 sticky top-0 z-20 border-b border-gray-200">
                <div class="flex items-center justify-between">

                    {{-- Grup Kiri: Tombol Burger & Breadcrumb --}}
                    <div class="flex items-center gap-2">

                        <button @click="sidebarOpen = true"
                            class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 lg:hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        {{-- Breadcrumb --}}
                        <nav class="hidden sm:flex items-center space-x-2 text-sm text-gray-600">
                            <a href="{{ route('dashboard') }}" class="hover:text-primary">Home</a>
                            @if(!empty($pageBreadcrumb) && is_array($pageBreadcrumb))
                                @foreach ($pageBreadcrumb as $i => $bc)
                                    <span class="text-gray-400">›</span>
                                    @if (is_array($bc))
                                        <a href="{{ url($bc[1]) }}"
                                            class="hover:text-primary {{ $i + 1 == count($pageBreadcrumb) ? 'font-semibold text-gray-900' : '' }}">
                                            {{ $bc[0] }}
                                        </a>
                                    @else
                                        <span class="{{ $i + 1 == count($pageBreadcrumb) ? 'font-semibold text-gray-900' : '' }}">
                                            {{ $bc }}
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </nav>
                    </div>

                    {{-- Grup Kanan: User + Notifikasi (tidak ada perubahan) --}}
                    <div class="flex items-center gap-4">
                        {{-- Icon Notifikasi --}}
                        <div class="relative">
                            <button class="focus:outline-none relative">
                                <img src="{{ asset('img/icon/icon_notifikasi.png') }}" alt="Notifikasi" class="w-6 h-6">
                                @if(!empty($unreadNotifications) && $unreadNotifications > 0)
                                    <span
                                        class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-semibold rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ $unreadNotifications }}
                                    </span>
                                @endif
                            </button>
                        </div>

                        {{-- User Menu --}}
                        <div class="relative group">
                            <button
                                class="flex items-center gap-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                                <span class="font-semibold">{{ Auth::user()->name ?? 'Pelamar' }}</span>
                                <svg class="w-4 h-4 text-gray-500 transition-transform duration-200 group-hover:rotate-180"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            {{-- Dropdown menu --}}
                            <div
                                class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg border hidden group-hover:block">
                                <a href="{{ route('profile.show') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Title -->
            <div class="px-6 pt-6 pb-4">
                <h1 class="text-lg font-bold text-gray-800 tracking-wide uppercase">
                    {{ $pageTitle ?? ucfirst(str_replace('-', ' ', $leftMenuActive ?? 'Halaman')) }}
                </h1>
                <!-- Underline -->
                <div class="w-full border-b border-gray-200 mt-2"></div>
            </div>

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>