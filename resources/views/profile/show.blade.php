{{-- resources/views/profile/show.blade.php --}}
<x-admin-layout :pageTitle="'Profil'" :pageBreadcrumb="['Profil']" :leftMenuActive="'profil'">

    {{-- Tampilkan berdasarkan kelengkapan profil --}}
    @isset($isProfileComplete)
        @if($isProfileComplete)
            {{-- Tampilan jika profil sudah terisi --}}
            @include('profile.partials.show-filled')
        @else
            {{-- Tampilan jika profil masih kosong --}}
            @include('profile.partials.show-empty')
        @endif
    @else
        {{-- Fallback kalau variabel tidak ada --}}
        <div class="p-6 text-gray-600">
            Data profil tidak tersedia.
        </div>
    @endisset

</x-admin-layout>