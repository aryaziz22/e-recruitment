@props(['active' => ''])

{{-- State sidebar dikelola oleh parent komponen melalui Alpine.js --}}
<div>
    {{-- Overlay untuk layar mobile/tablet, tidak ada perubahan di sini --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-opacity-50 z-30 lg:hidden bg-black"
        x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>
    </div>

    <aside class="fixed inset-y-0 left-0 z-40 transform bg-white border-r transition-all duration-300 ease-in-out"
        :class="{
            'w-64': sidebarOpen,
            '-translate-x-full lg:translate-x-0 lg:w-20': !sidebarOpen
        }" x-cloak>

        {{-- Header Sidebar --}}
        <div class="flex items-center h-16 border-b px-4"
            :class="{'justify-between': sidebarOpen, 'justify-center': !sidebarOpen}">

            {{-- Logo hanya tampil saat sidebar terbuka penuh --}}
            <img x-show="sidebarOpen" src="{{ asset('img/logo/logo_e-rekrut.png') }}" alt="Logo" class="h-8">

            {{-- Tombol burger sekarang berfungsi sebagai toggle (buka/tutup) --}}
            <button @click="sidebarOpen = !sidebarOpen"
                class="p-2 text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Menu navigasi --}}
        <nav class="mt-4 px-2 space-y-2">
            @php
                $menuItems = [
                    'beranda' => ['route' => 'dashboard', 'label' => 'Beranda', 'icon' => 'img/icon/icon_beranda.png'],
                    'profil' => ['route' => 'profile.show', 'label' => 'Profil', 'icon' => 'img/icon/icon_profil.png'],
                    'lamaran' => ['route' => 'applications.index', 'label' => 'Lamaran', 'icon' => 'img/icon/icon_lamaran.png'],
                ];
            @endphp

            @foreach ($menuItems as $key => $item)

                <a href="{{ route($item['route']) }}"
                    class="flex items-center py-2.5 rounded-lg transition-colors duration-200" :class="{
                           'px-4 {{ $active === $key ? 'bg-primary/10 font-semibold text-primary' : 'text-gray-700 hover:bg-gray-100' }}': sidebarOpen,
                           'justify-center px-2 {{ $active === $key ? 'bg-primary/10' : 'text-gray-700 hover:bg-gray-100' }}': !sidebarOpen
                       }">

                    <img src="{{ asset($item['icon']) }}" alt="{{ $item['label'] }}" class="w-5 h-5 flex-shrink-0">

                    <span class="ml-3" x-show="sidebarOpen" x-transition>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>
</div>