@php
    // DATA DUMMY: Hapus atau ganti bagian ini dengan data asli dari controller Anda.
    // Variabel ini akan berisi koleksi data pengalaman kerja dari database.
    $workExperiences = [
        (object) [
            'id' => 1,
            'start_date' => '2020-01-01',
            'end_date' => null, // null berarti "Sekarang"
            'position' => 'Product Designer',
            'company' => 'PT ABC Multi Media',
        ],
        (object) [
            'id' => 2,
            'start_date' => '2020-01-01',
            'end_date' => '2021-12-01',
            'position' => 'Product Designer',
            'company' => 'PT ABC Multi Media',
        ],
    ];

    // Fungsi helper untuk format tanggal
    if (!function_exists('formatDate')) {
        function formatDate($date)
        {
            if (!$date)
                return 'Sekarang';
            return \Carbon\Carbon::parse($date)->isoFormat('MMM YYYY');
        }
    }
@endphp

<!-- Pengalaman Kerja -->
<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header title="Pengalaman Kerja" button-text="TAMBAHKAN"
            :button-link="route('profile.show', ['edit' => 'experience'])" />
    </x-slot>

    {{-- Cek apakah ada data pengalaman kerja --}}
    @if(isset($workExperiences) && !empty($workExperiences))

        {{-- TAMPILAN JIKA ADA DATA --}}
        <div class="divide-y divide-gray-200">
            @foreach($workExperiences as $experience)
                <div class="p-6 flex justify-between items-center hover:bg-gray-50">
                    <!-- Informasi Pekerjaan -->
                    <div class="flex items-center gap-6">
                        <div class="w-40 text-sm text-gray-500 flex-shrink-0">
                            {{ formatDate($experience->start_date) }} - {{ formatDate($experience->end_date) }}
                        </div>
                        <div class="text-sm font-semibold text-gray-800">
                            {{ $experience->position }} di {{ $experience->company }}
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center gap-4">
                        <button type="button" class="text-gray-400 hover:text-red-600 transition">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <a href="#" class="text-[#48A7BA] hover:text-[#3f96a7] transition">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    @else

        {{-- TAMPILAN JIKA KOSONG --}}
        <x-profile.empty-state>
            Selain jabatan atau perusahaan terakhir Anda, rekruter juga ingin mengetahui apa saja yang telah Anda capai
            selama ini.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Riwayat Bekerja.</strong>
        </x-profile.empty-state>

    @endif
</x-profile.card>

<!-- Pastikan Font Awesome sudah dimuat untuk ikon edit dan hapus -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">