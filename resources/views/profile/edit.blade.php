{{-- resources/views/profile/edit.blade.php --}}
@extends('layoutsProfile.profile-app')

@section('content')
    {{-- Alpine.js untuk fungsionalitas accordion --}}
    <div x-data="{ openSection: 'info' }" class="space-y-6">

        {{-- Form Informasi Profil (Gabungan Desain E-Recruitment & Breeze) --}}
        @include('profile.partials.update-profile-information-form')

        {{-- Form Tambahan dari Desain E-Recruitment --}}
        @include('profile.partials.update-experience-form')
        @include('profile.partials.update-education-form')
        @include('profile.partials.update-cv-form')
        @include('profile.partials.update-interest-form')

        {{-- Form Bawaan Breeze (Update Password & Delete Account) dijadikan Accordion --}}

        <!-- Update Password Section -->
        <x-profile.edit-card>
            <x-slot name="header">
                <div @click="openSection = (openSection === 'password' ? '' : 'password')"
                    class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-lock text-teal-500 text-xl"></i>
                        <h3 class="font-semibold text-base text-gray-800">Ubah Password</h3>
                    </div>
                    <i class="fas" :class="openSection === 'password' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </div>
            </x-slot>
            <div x-show="openSection === 'password'" x-transition class="p-6">
                <div class="max-w-xl">
                    {{-- File bawaan Breeze --}}
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </x-profile.edit-card>

        <!-- Delete Account Section -->
        <x-profile.edit-card>
            <x-slot name="header">
                <div @click="openSection = (openSection === 'delete' ? '' : 'delete')"
                    class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-trash-alt text-red-500 text-xl"></i>
                        <h3 class="font-semibold text-base text-gray-800">Hapus Akun</h3>
                    </div>
                    <i class="fas" :class="openSection === 'delete' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </div>
            </x-slot>
            <div x-show="openSection === 'delete'" x-transition class="p-6">
                <div class="max-w-xl">
                    {{-- File bawaan Breeze --}}
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </x-profile.edit-card>
    </div>
@endsection
