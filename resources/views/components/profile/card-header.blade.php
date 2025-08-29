@props([
    'title', 
    'buttonText' => null, 
    'buttonLink' => null, 
    'collapsible' => true
])

<div x-data="{ open: true }" class="border-b border-gray-200 rounded-t-lg overflow-hidden">
    <div class="flex justify-between items-center bg-[#48A7BA]">
        
        <!-- Kiri: Panah + Judul -->
        <div class="flex items-center gap-3 px-4 md:px-5 py-3 cursor-pointer select-none" 
             @if($collapsible) @click="open = !open" @endif>
            
            <!-- Ikon Panah (hanya tampil jika collapsible) -->
            @if($collapsible)
                <svg class="w-4 h-4 text-white transform transition-transform duration-300"
                     :class="open ? 'rotate-0' : '-rotate-90'" 
                     fill="none" 
                     stroke="currentColor" 
                     viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            @endif

            <h3 class="font-semibold text-white text-sm md:text-base">{{ $title }}</h3>
        </div>

        <!-- Tombol Aksi (EDIT / TAMBAHKAN) -->
        @if($buttonText && $buttonLink)
            <a href="{{ $buttonLink }}" 
               class="px-3 md:px-6 py-2 md:py-3 text-xs md:text-sm font-semibold text-white border-l border-white hover:bg-[#3f96a7] transition text-center">
                {{ $buttonText }}
            </a>
        @endif
    </div>

    <!-- Konten Card (hanya tampil jika collapsible) -->
    @if($collapsible)
        <div x-show="open" x-collapse>
            {{ $slot }}
        </div>
    @else
        <div>
            {{ $slot }}
        </div>
    @endif
</div>
