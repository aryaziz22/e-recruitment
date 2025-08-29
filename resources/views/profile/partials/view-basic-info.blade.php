<!-- Informasi Dasar -->
<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header title="Informasi Dasar" button-text="EDIT"
            :button-link="route('profile.show', ['edit' => 'basic-info'])" />
    </x-slot>

    <div class="p-6 flex flex-col md:flex-row gap-12 items-start">
        <!-- Foto Profil (disamakan dengan desain edit) -->
        <div class="relative flex-shrink-0 w-24 h-24 mx-auto md:mx-0">
            <div
                class="w-full h-full rounded-full bg-[#48A7BA] flex items-center justify-center relative overflow-hidden">
                @if(Auth::user()->avatar_url)
                    <img id="profile-preview" class="w-full h-full object-cover" src="{{ Auth::user()->avatar_url }}"
                        alt="Foto Profil">
                @else
                    <i class="fas fa-user text-5xl text-white"></i>
                @endif
            </div>
            {{-- Ikon kamera ini hanya untuk visual, tidak fungsional di view mode --}}
            <div
                class="absolute -bottom-1 -right-1 bg-white w-8 h-8 flex items-center justify-center rounded-full shadow-md">
                <i class="fas fa-camera text-[#48A7BA] text-sm"></i>
            </div>
        </div>


        <!-- Informasi User -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8 text-sm text-gray-900 w-full">
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_name.svg')) !!}
                <span>Fufufafa</span>
            </div>
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_gender.svg')) !!}
                <span>Laki-laki</span>
            </div>
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_location.svg')) !!}
                <span>Surabaya, Jawa Timur</span>
            </div>
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_age.svg')) !!}
                <span>34 Tahun</span>
            </div>
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_email.svg')) !!}
                <span>fufufafa@mail.com</span>
            </div>
            <div class="flex items-center gap-3">
                {!! file_get_contents(public_path('img/icon/icon_phone.svg')) !!}
                <span>0818181818</span>
            </div>
            <div class="flex items-center gap-3 sm:col-span-2">
                {!! file_get_contents(public_path('img/icon/icon_education_level.svg')) !!}
                <span>Strata 1</span>
            </div>
        </div>
    </div>
</x-profile.card>

<!-- Pastikan Font Awesome sudah dimuat untuk ikon kamera -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">