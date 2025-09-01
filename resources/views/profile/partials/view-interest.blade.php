@php
    // DATA DUMMY: Hapus atau ganti bagian ini dengan data asli dari controller Anda.
    $interestedPositions = ['Teknologi Informasi', 'Kesehatan', 'Pendidikan'];
    $interestedLocations = ['Surabaya, Jawa Timur', 'Pamekasan, Jawa Timur'];
@endphp

<!-- Minat -->
<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header title="Minat" button-text="TAMBAHKAN"
            :button-link="route('profile.show', ['edit' => 'interest'])" />
    </x-slot>

    {{-- Cek apakah ada data minat (posisi atau lokasi) --}}
    @if((isset($interestedPositions) && !empty($interestedPositions)) || (isset($interestedLocations) && !empty($interestedLocations)))

        {{-- TAMPILAN JIKA ADA DATA --}}
        <div class="p-6 space-y-6">
            <!-- Posisi yang diminati -->
            @if(isset($interestedPositions) && !empty($interestedPositions))
                <div class="grid grid-cols-1 md:grid-cols-4 gap-x-6">
                    <div class="text-sm text-gray-500">Posisi yang diminati</div>
                    <div class="md:col-span-3 flex flex-wrap gap-2">
                        @foreach($interestedPositions as $position)
                            <div class="bg-gray-100 text-gray-800 border border-gray-300 px-3 py-1 rounded-md text-sm">
                                {{ $position }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Lokasi Pekerjaan -->
            @if(isset($interestedLocations) && !empty($interestedLocations))
                <div class="grid grid-cols-1 md:grid-cols-4 gap-x-6">
                    <div class="text-sm text-gray-500">Lokasi Pekerjaan</div>
                    <div class="md:col-span-3 flex flex-wrap gap-2">
                        @foreach($interestedLocations as $location)
                            <div class="bg-gray-100 text-gray-800 border border-gray-300 px-3 py-1 rounded-md text-sm">
                                {{ $location }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    @else

        {{-- TAMPILAN JIKA KOSONG --}}
        <x-profile.empty-state>
            Minat terhadap bidang pekerjaan dan domisili tempat kerja menentukan kesesuaian dengan lowongan kerja yang ada.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Minat.</strong>
        </x-profile.empty-state>

    @endif
</x-profile.card>