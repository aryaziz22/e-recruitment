<x-profile-layout>
    <div class="container mx-auto p-4 md:px-8 pt-0 pb-12">

        
        {{-- Komponen Form Filter --}}
        <x-lowongan.filter-form :filters="$filters" />

        <main class="flex flex-col lg:flex-row gap-8">
            
            {{-- Komponen Kolom Daftar Lowongan (Kiri) --}}
            <x-lowongan.job-list-column :jobs="$jobs" :activeJob="$activeJob" />

            {{-- Komponen Kolom Detail Lowongan (Kanan) --}}
            <x-lowongan.job-detail-column :activeJob="$activeJob" />

        </main>
    </div>
</x-profile-layout>
