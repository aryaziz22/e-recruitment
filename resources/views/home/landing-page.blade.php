<x-landing-layout>
    
    {{-- Hero Section --}}
    <section class="hero-bg rounded-2xl p-8 md:p-12 my-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight">
                    Langkah Cerdas Menuju Karir Impian
                </h1>
                <p class="text-gray-600 text-lg">
                    Cari Kerja Tanpa Batas, Temukan Kesempatan Tanpa Henti
                </p>
                
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-3">
                    <div class="w-full">
                        <label for="perusahaan" class="text-xs font-medium text-gray-500">Perusahaan</label>
                        <select id="perusahaan" class="w-full border-0 focus:ring-0 p-0 pt-1 font-semibold text-gray-800 bg-white">
                            <option>Semua Perusahaan</option>
                        </select>
                    </div>
                    <div class="w-full sm:w-px h-px sm:h-10 bg-gray-200"></div>
                    <div class="w-full">
                        <label for="pendidikan" class="text-xs font-medium text-gray-500">Pendidikan</label>
                        <select id="pendidikan" class="w-full border-0 focus:ring-0 p-0 pt-1 font-semibold text-gray-800 bg-white">
                            <option>Jenjang Pendidikan</option>
                        </select>
                    </div>

                    {{-- Pakai komponen button --}}
                    <x-components-landing.button id="btn-cari" 
                        class="w-full sm:w-[43px] h-[43px] flex items-center justify-center rounded-[12px] shadow transition-colors p-[10px] mt-2 sm:mt-0">
                        <i class="bi bi-search text-xl"></i>
                    </x-components-landing.button>
                </div>

                {{-- Logo partner --}}
                @php
                    // Hitung jumlah lowongan per perusahaan
                    $topCompanies = collect($jobs)
                        ->groupBy('company')
                        ->map(function($items) { return count($items); })
                        ->sortDesc()
                        ->take(4)
                        ->keys();
                    $companyLogoMap = [
                        'PT Pelindo Daya Sejahtera' => asset('assets/media/logo-partner/logopdsnew.png'),
                        'PT TEDS' => asset('assets/media/logo-partner/logoteds.png'),
                        'PT Pelindo' => asset('assets/media/logo-partner/logopelindo.png'),
                        'PT Intan Sejahtera Utama' => asset('assets/media/logo-partner/logoptisu.png'),
                    ];
                @endphp
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-3">Perusahaan tepercaya sedang merekrut</p>
                    <div class="flex flex-wrap items-center gap-6">
                        @foreach($topCompanies as $company)
                            <img src="{{ $companyLogoMap[$company] ?? '' }}" alt="{{ $company }}" class="object-contain" style="width:100px;height:90px;"/>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Hero image --}}
            <div class="hidden md:block">
                <img src="{{ asset('assets/media/images/600x400/bgimglanding.png') }}" 
                     alt="Tim pekerja konstruksi" 
                     class="rounded-2xl object-cover w-full h-full max-h-[400px]">
            </div>
        </div>

        {{-- Script push --}}
        @php
            $companyList = collect($jobs)->pluck('company')->unique()->values();
            $educationList = collect($jobs)->pluck('education')->unique()->values();
        @endphp

        @push('scripts')
        <script>
        window.jobsData = [
            @foreach ($jobs as $job)
                {
                    company: @json($job['company']),
                    education: @json($job['education']),
                    html: `{!! str_replace('`', '\`', view('components.components-landing.job', ['job' => $job])->render()) !!}`
                },
            @endforeach
        ];

        // Populate select options
        document.addEventListener('DOMContentLoaded', function() {
            let companyList = @json($companyList);
            let educationList = @json($educationList);
            let perusahaanSelect = document.getElementById('perusahaan');
            let pendidikanSelect = document.getElementById('pendidikan');

            if (perusahaanSelect && perusahaanSelect.options.length === 1) {
                companyList.forEach(nama => {
                    let opt = document.createElement('option');
                    opt.value = nama;
                    opt.textContent = nama;
                    perusahaanSelect.appendChild(opt);
                });
            }

            if (pendidikanSelect && pendidikanSelect.options.length === 1) {
                educationList.forEach(nama => {
                    let opt = document.createElement('option');
                    opt.value = nama;
                    opt.textContent = nama;
                    pendidikanSelect.appendChild(opt);
                });
            }
        });
        </script>
        @endpush
    </section>

    {{-- Lowongan Terbaru Section --}}
    <section class="my-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Lowongan Terbaru</h2>
        <p class="text-gray-600 mb-8">Daftar lowongan kerja yang tersedia</p>

        <div id="job-list" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 justify-center">
            {{-- Card akan di-render oleh JS --}}
        </div>
        <div id="pagination" class="flex justify-center items-center gap-2 mt-8"></div>
    </section>

</x-landing-layout>
