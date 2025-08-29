{{-- resources/views/profile/partials/show-filled.blade.php --}}
<x-profile-app :pageTitle="'Profil Saya'" :pageBreadcrumb="['Profil']" :leftMenuActive="'profil'">
    <div x-data="{ openForms: [] }" class="space-y-6">

        <!-- 1. Informasi Dasar -->
        <x-profile.card>
            <x-slot name="header">
                <x-profile.card-header icon="fa-user-circle" title="Informasi Dasar" button-text="EDIT"
                    @click="openForms.includes('info') ? openForms = openForms.filter(i => i !== 'info') : openForms.push('info')" />
            </x-slot>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-sm text-gray-700">
                <div class="flex items-center gap-3"><i class="fas fa-user w-5 text-center text-gray-400"></i>
                    {{ $user->name ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-venus-mars w-5 text-center text-gray-400"></i>
                    {{ $user->gender ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-map-marker-alt w-5 text-center text-gray-400"></i>
                    {{ $user->location ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-birthday-cake w-5 text-center text-gray-400"></i>
                    {{ $user->age ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-envelope w-5 text-center text-gray-400"></i>
                    {{ $user->email ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-graduation-cap w-5 text-center text-gray-400"></i>
                    {{ $user->education_level ?? '-' }}
                </div>
                <div class="flex items-center gap-3"><i class="fas fa-phone w-5 text-center text-gray-400"></i>
                    {{ $user->phone ?? '-' }}
                </div>
            </div>

            <!-- Form muncul kalau tombol diklik -->
            <div x-show="openForms.includes('info')" x-transition class="border-t p-6 bg-gray-50">
                @include('profile.partials.update-profile-information-form')
            </div>
        </x-profile.card>

        <!-- 2. Pengalaman Kerja -->
        <x-profile.card>
            <x-slot name="header">
                <x-profile.card-header icon="fa-briefcase" title="Pengalaman Kerja" button-text="TAMBAHKAN"
                    @click="openForms.includes('experience') ? openForms = openForms.filter(i => i !== 'experience') : openForms.push('experience')" />
            </x-slot>
            @if(!empty($experiences) && count($experiences) > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($experiences as $exp)
                        <div class="p-6 flex justify-between items-center">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-500">{{ $exp['period'] ?? '' }}</span>
                                <span class="font-semibold text-gray-800 mt-1">{{ $exp['title'] ?? '' }}</span>
                            </div>
                            <div class="flex space-x-4">
                                <button class="text-gray-400 hover:text-red-500"><i class="fas fa-trash"></i></button>
                                <button class="text-gray-400 hover:text-teal-500"><i class="fas fa-pen"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-gray-500 text-sm">Belum ada pengalaman kerja.</div>
            @endif

            <!-- Form muncul -->
            <div x-show="openForms.includes('experience')" x-transition class="border-t p-6 bg-gray-50">
                @include('profile.partials.update-experience-form')
            </div>
        </x-profile.card>

        <!-- 3. Pendidikan -->
        <x-profile.card>
            <x-slot name="header">
                <x-profile.card-header icon="fa-graduation-cap" title="Pendidikan" button-text="TAMBAHKAN"
                    @click="openForms.includes('education') ? openForms = openForms.filter(i => i !== 'education') : openForms.push('education')" />
            </x-slot>
            @if(!empty($educations) && count($educations) > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($educations as $edu)
                        <div class="p-6 flex justify-between items-center">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-500">{{ $edu['period'] ?? '' }}</span>
                                <span class="font-semibold text-gray-800 mt-1">{{ $edu['title'] ?? '' }}</span>
                                <span class="text-sm text-gray-600">{{ $edu['major'] ?? '' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-gray-500 text-sm">Belum ada riwayat pendidikan.</div>
            @endif

            <!-- Form muncul -->
            <div x-show="openForms.includes('education')" x-transition class="border-t p-6 bg-gray-50">
                @include('profile.partials.update-education-form')
            </div>
        </x-profile.card>

        <!-- 4. CV -->
        <x-profile.card>
            <x-slot name="header">
                <x-profile.card-header icon="fa-file-alt" title="Curriculum Vitae (CV)" button-text="UPLOAD"
                    @click="openForms.includes('cv') ? openForms = openForms.filter(i => i !== 'cv') : openForms.push('cv')" />
            </x-slot>
            <div class="p-6">
                @if(!empty($cvFile))
                    <a href="{{ asset('storage/cv/' . $cvFile) }}"
                        class="text-teal-600 hover:underline flex items-center gap-2">
                        <i class="fas fa-file-pdf text-red-500"></i> {{ $cvFile }}
                    </a>
                @else
                    <span class="text-gray-500 text-sm">Belum ada CV yang diunggah.</span>
                @endif
            </div>

            <!-- Form muncul -->
            <div x-show="openForms.includes('cv')" x-transition class="border-t p-6 bg-gray-50">
                @include('profile.partials.update-cv-form')
            </div>
        </x-profile.card>

        <!-- 5. Minat -->
        <x-profile.card>
            <x-slot name="header">
                <x-profile.card-header icon="fa-heart" title="Minat" button-text="EDIT"
                    @click="openForms.includes('interest') ? openForms = openForms.filter(i => i !== 'interest') : openForms.push('interest')" />
            </x-slot>
            <div class="p-6 flex flex-wrap gap-2">
                @if(!empty($interests))
                    @foreach($interests as $interest)
                        <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-full text-sm">{{ $interest }}</span>
                    @endforeach
                @else
                    <span class="text-gray-500 text-sm">Belum ada minat yang dipilih.</span>
                @endif
            </div>

            <!-- Form muncul -->
            <div x-show="openForms.includes('interest')" x-transition class="border-t p-6 bg-gray-50">
                @include('profile.partials.update-interest-form')
            </div>
        </x-profile.card>

    </div>
</x-profile-app>