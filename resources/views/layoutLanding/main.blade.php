{{-- File: resources/views/layoutLanding/main.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Lamar | Cari Lowongan Kerja' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
        }

        .hero-bg {
            background-color: #DCF2F2;
        }
    </style>
</head>

<body class="text-gray-800">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <header class="py-6">
            <div class="flex items-center justify-between">
                {{-- Logo kiri --}}
                <div class="flex items-center">
                    <a href="{{ url('/landing') }}">
                        <img src="{{ asset('assets/media/icon/2.png') }}" alt="Logo"
                            class="w-14 h-14 object-contain mr-8" />
                    </a>
                </div>
                {{-- Menu center kiri --}}
                @php
                    $navbarMenu = require resource_path('views/layoutLanding/navbar-menu-list.php');
                @endphp
                <nav class="hidden md:flex items-center space-x-12 flex-1 justify-start">
                    @include('layoutLanding.navbar-menu-recursive', ['menu' => $navbarMenu])
                </nav>
                <!-- Mobile menu (hidden by default) -->
                <div id="mobile-menu" class="fixed inset-0 z-40 bg-black bg-opacity-40 hidden">
                    <div class="absolute top-0 right-0 w-64 h-full bg-white shadow-lg p-6 flex flex-col">
                        <button id="mobile-menu-close"
                            class="self-end mb-6 text-gray-700 text-2xl focus:outline-none">&times;</button>
                        <nav class="flex flex-col gap-4">
                            @include('layoutLanding.navbar-menu-recursive', ['menu' => $navbarMenu])
                            <x-components-landing.button href="{{ route('login') }}" variant="outline"
                                class="text-base">Masuk</x-components-landing.button>
                            <x-components-landing.button href="{{ route('register') }}"
                                class="flex items-center text-base">
                                <span>Daftar</span>
                                <i class="bi bi-arrow-right ms-2 text-lg"></i>
                            </x-components-landing.button>
                        </nav>
                    </div>
                </div>
                {{-- Buttons kanan --}}
                <div class="hidden md:flex items-center space-x-4 ml-auto">
                    <x-components-landing.button href="{{ route('login') }}" variant="outline"
                        class="text-sm px-4 py-2 h-10">Masuk</x-components-landing.button>
                    <x-components-landing.button href="{{ route('register') }}"
                        class="flex items-center text-sm px-4 py-2 h-10">
                        <span>Daftar</span>
                        <i class="bi bi-arrow-right ms-2 text-base"></i>
                    </x-components-landing.button>
                </div>
                {{-- Mobile menu button --}}
                <div class="md:hidden ml-2">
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
            <div
                class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500 space-y-4 sm:space-y-0">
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
    <script>
        // JS Pagination & Filter for jobs
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile menu toggle
            var mobileMenuBtn = document.getElementById('mobile-menu-button');
            var mobileMenu = document.getElementById('mobile-menu');
            var mobileMenuClose = document.getElementById('mobile-menu-close');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function () {
                    mobileMenu.classList.remove('hidden');
                });
            }
            if (mobileMenuClose && mobileMenu) {
                mobileMenuClose.addEventListener('click', function () {
                    mobileMenu.classList.add('hidden');
                });
            }

            // Job grid logic
            if (typeof window.jobsData !== 'undefined') {
                let jobs = window.jobsData;
                const perPage = 6;
                let currentPage = 1;
                let filteredJobs = jobs;
                const jobList = document.getElementById('job-list');
                const pagination = document.getElementById('pagination');
                const perusahaanSelect = document.getElementById('perusahaan');
                const pendidikanSelect = document.getElementById('pendidikan');
                const btnCari = document.getElementById('btn-cari');

                function renderJobs(page) {
                    jobList.innerHTML = '';
                    const start = (page - 1) * perPage;
                    const end = start + perPage;
                    filteredJobs.slice(start, end).forEach(job => {
                        const wrapper = document.createElement('div');
                        wrapper.innerHTML = job.html;
                        jobList.appendChild(wrapper.firstElementChild);
                    });
                }

                function renderPagination() {
                    pagination.innerHTML = '';
                    const total = Math.ceil(filteredJobs.length / perPage);
                    if (total <= 1) return;
                    let pages = [];
                    pages.push('<button class="rounded-full w-10 h-10 flex items-center justify-center text-xl text-gray-700 hover:bg-gray-100" data-page="1">&laquo;</button>');
                    pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-xl text-gray-700 hover:bg-gray-100" data-page="${currentPage - 1}" ${currentPage == 1 ? 'disabled' : ''}>&lt;</button>`);
                    let start = Math.max(1, currentPage - 1);
                    let end = Math.min(total, currentPage + 2);
                    if (start > 1) pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-base font-semibold text-gray-700 hover:bg-gray-100" data-page="1">1</button>`);
                    if (start > 2) pages.push('<span class="w-10 h-10 flex items-center justify-center">...</span>');
                    for (let i = start; i <= end; i++) {
                        pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-base font-semibold ${i == currentPage ? 'text-white' : 'text-gray-700 hover:bg-gray-100'}" style="${i == currentPage ? 'background-color:#48A7BA;' : ''}" data-page="${i}">${i}</button>`);
                    }
                    if (end < total - 1) pages.push('<span class="w-10 h-10 flex items-center justify-center">...</span>');
                    if (end < total) pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-base font-semibold text-gray-700 hover:bg-gray-100" data-page="${total}">${total}</button>`);
                    pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-xl text-gray-700 hover:bg-gray-100" data-page="${currentPage + 1}" ${currentPage == total ? 'disabled' : ''}>&gt;</button>`);
                    pages.push(`<button class="rounded-full w-10 h-10 flex items-center justify-center text-xl text-gray-700 hover:bg-gray-100" data-page="${total}">&raquo;</button>`);
                    pagination.innerHTML = pages.join('');
                    pagination.querySelectorAll('button[data-page]').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const page = parseInt(this.getAttribute('data-page'));
                            if (page >= 1 && page <= total && page !== currentPage) {
                                currentPage = page;
                                renderJobs(currentPage);
                                renderPagination();
                            }
                        });
                    });
                }

                function doFilter() {
                    const perusahaan = perusahaanSelect.value;
                    const pendidikan = pendidikanSelect.value;
                    filteredJobs = jobs.filter(job => {
                        let match = true;
                        if (perusahaan && perusahaan !== 'Semua Perusahaan') {
                            match = match && job.company === perusahaan;
                        }
                        if (pendidikan && pendidikan !== 'Jenjang Pendidikan') {
                            match = match && job.education === pendidikan;
                        }
                        return match;
                    });
                    currentPage = 1;
                    renderJobs(currentPage);
                    renderPagination();
                }

                if (btnCari) {
                    btnCari.addEventListener('click', doFilter);
                }
                // Enter key support
                [perusahaanSelect, pendidikanSelect].forEach(el => {
                    if (el) el.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter') doFilter();
                    });
                });

                renderJobs(currentPage);
                renderPagination();
            }
        });
    </script>
</body>

</html>