<x-profile.card>
    <x-slot name="header">
        <div @click="openSection = (openSection === 'interest' ? '' : 'interest')"
            class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
            <div class="flex items-center gap-3">
                <i class="fas fa-star text-teal-500 text-xl"></i>
                <h3 class="font-semibold text-base text-gray-800">Minat</h3>
            </div>
            <i class="fas text-gray-500" :class="openSection === 'interest' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
        </div>
    </x-slot>

    <div x-show="openSection === 'interest'" x-transition class="p-6">
        <form method="POST" action="{{ route('profile.interest.store') }}" class="space-y-6">
            @csrf

            {{-- Posisi Diminati --}}
            <div>
                <x-input-label for="posisi_diminati" :value="__('Posisi yang diminati*')" />
                <x-select-input id="posisi_diminati" name="posisi_diminati[]" class="mt-1 block w-full" multiple>
                    <option value="it">Teknologi Informasi</option>
                    <option value="health">Kesehatan</option>
                    <option value="education">Pendidikan</option>
                </x-select-input>
                <x-input-error :messages="$errors->get('posisi_diminati')" class="mt-2" />

                {{-- Dynamic Tags (contoh statis dulu) --}}
                <div class="mt-2 flex flex-wrap gap-2">
                    <span
                        class="bg-teal-50 text-teal-600 text-xs font-medium px-3 py-1 rounded-full flex items-center gap-1">
                        Teknologi Informasi
                        <button type="button">&times;</button>
                    </span>
                </div>
            </div>

            {{-- Lokasi Pekerjaan --}}
            <div>
                <x-input-label for="lokasi_pekerjaan" :value="__('Lokasi Pekerjaan*')" />
                <x-select-input id="lokasi_pekerjaan" name="lokasi_pekerjaan[]" class="mt-1 block w-full" multiple>
                    <option value="surabaya">Surabaya, Jawa Timur</option>
                    <option value="pamekasan">Pamekasan, Jawa Timur</option>
                </x-select-input>
                <x-input-error :messages="$errors->get('lokasi_pekerjaan')" class="mt-2" />

                {{-- Dynamic Tags (contoh statis dulu) --}}
                <div class="mt-2 flex flex-wrap gap-2">
                    <span
                        class="bg-gray-100 text-gray-600 text-xs font-medium px-3 py-1 rounded-full flex items-center gap-1">
                        Surabaya, Jawa Timur
                        <button type="button">&times;</button>
                    </span>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end items-center gap-4 pt-4 border-t mt-4">
                <x-secondary-button type="button">Batal</x-secondary-button>
                <x-primary-button type="submit">Simpan</x-primary-button>
            </div>
        </form>
    </div>
</x-profile.card>