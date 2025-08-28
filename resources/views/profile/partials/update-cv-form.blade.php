<x-profile.card>
    <x-slot name="header">
        <div @click="openSection = (openSection === 'cv' ? '' : 'cv')" 
             class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
            <div class="flex items-center gap-3">
                <i class="fas fa-file-invoice text-teal-500 text-xl"></i>
                <h3 class="font-semibold text-base text-gray-800">CV</h3>
            </div>
            <i class="fas text-gray-500" :class="openSection === 'cv' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
        </div>
    </x-slot>

    <div x-show="openSection === 'cv'" x-transition class="p-6">
        <p class="text-sm text-gray-500 leading-relaxed">
            Catatan: Profil Anda adalah hal yang pertama kali dilihat rekruiter, bukan CV yang anda unggah. 
            Pastikan profil Load Anda sama lengkap dan detilnya dengan CV Anda.
        </p>

        <form method="POST" action="{{ route('profile.cv.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
            @csrf

            {{-- Upload Area --}}
            <div class="flex justify-between items-center border-2 border-dashed border-gray-300 p-5 rounded-lg">
                <span class="text-gray-500">Unggah CV Anda</span>
                <label for="cv-upload" class="cursor-pointer">
                    <span class="inline-block px-5 py-2 text-sm font-semibold rounded-md shadow-sm bg-teal-500 text-white hover:bg-teal-600">
                        Unggah
                    </span>
                </label>
                <input id="cv-upload" name="cv" type="file" accept=".doc,.docx,.pdf,.rtf" class="hidden">
            </div>

            {{-- Info File --}}
            <p class="text-xs text-gray-400">Jenis file yang dapat diterima: DOC, DOCX, PDF, RTF. Maksimal 10 MB.</p>

            {{-- Error --}}
            <x-input-error class="mt-2" :messages="$errors->get('cv')" />

            {{-- Tombol Simpan --}}
            <div class="flex justify-end items-center gap-4 pt-4 border-t mt-4">
                <x-secondary-button type="button" onclick="window.location='{{ route('profile.show') }}'">
                    Batal
                </x-secondary-button>
                <x-primary-button type="submit">Simpan</x-primary-button>
            </div>
        </form>
    </div>
</x-profile.card>
