@props(['job'])

<div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col shadow-sm w-full min-w-[300px] max-w-[370px] h-[275px] justify-between" style="box-sizing:border-box;">
    <!-- Header: Logo, Judul, dan Perusahaan -->
    <div class="flex items-center space-x-4 mb-2 min-h-[56px]" style="min-height:56px;">
        @if(!empty($job['logo']))
            <img src="{{ $job['logo'] }}" alt="Logo {{ $job['company'] }}" class="w-16 h-8 object-contain"/>
        @else
            <div class="w-16 h-8 rounded bg-gray-100 flex items-center justify-center font-bold text-lg text-gray-600 flex-shrink-0">
                {{ substr($job['company'], 0, 1) }}
            </div>
        @endif
        <div class="flex flex-col min-h-[40px] justify-center">
            <h3 class="text-base font-semibold text-gray-900 leading-tight line-clamp-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;max-height:2.6em;">{{ $job['title'] }}</h3>
            <p class="text-xs text-gray-500">{{ $job['company'] }}</p>
        </div>
    </div>

    <!-- Detail Pekerjaan -->
    <div class="space-y-2 text-gray-700 text-sm mb-4">
        <div class="flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ $job['location'] }}</span>
        </div>
        <div class="flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.125-1.273-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.125-1.273.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="font-medium" style="color:#004F76">{{ $job['applicants'] }} Pelamar</span>
        </div>
        <div class="flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span>{{ $job['type'] }}</span>
        </div>
        <div class="flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-9.998 12.078 12.078 0 01.665-6.479L12 14z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-9.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222 4 2.222V20" />
            </svg>
            <span>{{ $job['education'] }}</span>
        </div>
    </div>

    <!-- Footer: Tanggal Penutupan dan Tombol Detail -->
    <div class="flex justify-between items-center mt-2">
        <p class="text-xs text-gray-500">Penutupan: {{ $job['deadline'] }}</p>
        <x-components-landing.button class="font-semibold px-6 py-2 rounded-full shadow text-sm whitespace-nowrap w-auto">Lihat Detail</x-components-landing.button>
    </div>
</div>
