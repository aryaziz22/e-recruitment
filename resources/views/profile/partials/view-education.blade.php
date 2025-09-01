@php
    // Fungsi helper untuk format tanggal (jika belum ada)
    if (!function_exists('formatDate')) {
        function formatDate($date)
        {
            if (!$date)
                return 'Sekarang';
            return \Carbon\Carbon::parse($date)->isoFormat('MMM YYYY');
        }
    }
@endphp

<!-- Pendidikan -->
<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header title="Pendidikan" button-text="TAMBAHKAN"
            :button-link="route('profile.show', ['edit' => 'education'])" />
    </x-slot>

    {{-- Cek apakah ada data pendidikan --}}
    @if(isset($educations) && !empty($educations))

        {{-- TAMPILAN JIKA ADA DATA --}}
        <div class="divide-y divide-gray-200">
            @foreach($educations as $education)
                <div class="p-6 flex justify-between items-center hover:bg-gray-50">
                    <!-- Informasi Pendidikan -->
                    <div class="flex items-center gap-6">
                        <div class="w-40 text-sm text-gray-500 flex-shrink-0">
                            {{ formatDate($education->start_date) }} - {{ formatDate($education->end_date) }}
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800 text-sm">
                                {{ $education->institution }}
                            </div>
                            <div class="text-gray-500 text-sm mt-1">
                                {{ $education->major }}
                            </div>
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
            Tingkat pendidikan terakhir dan capaian selama masa pendidikan sangatlah penting.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Tingkat Pendidikan.</strong>
        </x-profile.empty-state>

    @endif
</x-profile.card>

<!-- Pastikan Font Awesome sudah dimuat untuk ikon edit dan hapus -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">