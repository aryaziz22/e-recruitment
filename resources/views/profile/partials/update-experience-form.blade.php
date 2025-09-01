<x-profile.card>
    <x-slot name="header">
        <div @click="openSection = (openSection === 'experience' ? '' : 'experience')" 
             class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
            <div class="flex items-center gap-3">
                <i class="fas fa-briefcase text-teal-500 text-xl"></i>
                <h3 class="font-semibold text-base text-gray-800">Pengalaman Kerja</h3>
            </div>
            <i class="fas text-gray-500" :class="openSection === 'experience' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
        </div>
    </x-slot>

    <div x-show="openSection === 'experience'" x-transition class="p-6">
        <form method="POST" action="{{ route('profile.experience.store') }}" class="space-y-4">
            @csrf

            {{-- Jabatan --}}
            <div>
                <x-input-label for="jabatan" :value="__('Jabatan*')" />
                <x-text-input id="jabatan" name="jabatan" type="text" 
                    class="mt-1 block w-full" 
                    :value="old('jabatan')" 
                    placeholder="Masukkan nama pekerjaan Anda" />
                <x-input-error class="mt-2" :messages="$errors->get('jabatan')" />
            </div>

            {{-- Perusahaan --}}
            <div>
                <x-input-label for="perusahaan" :value="__('Nama Perusahaan*')" />
                <x-text-input id="perusahaan" name="perusahaan" type="text" 
                    class="mt-1 block w-full" 
                    :value="old('perusahaan')" 
                    placeholder="Masukkan nama perusahaan" />
                <x-input-error class="mt-2" :messages="$errors->get('perusahaan')" />
            </div>

            {{-- Dari --}}
            <div>
                <x-input-label :value="__('Dari*')" />
                <div class="grid grid-cols-2 gap-4 mt-1">
                    <x-select-input name="bulan_mulai">
                        <option value="">{{ __('Bulan') }}</option>
                        @foreach (range(1,12) as $bulan)
                            <option value="{{ $bulan }}" @selected(old('bulan_mulai') == $bulan)>
                                {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}
                            </option>
                        @endforeach
                    </x-select-input>
                    <x-select-input name="tahun_mulai">
                        <option value="">{{ __('Tahun') }}</option>
                        @foreach (range(date('Y'), 1970) as $tahun)
                            <option value="{{ $tahun }}" @selected(old('tahun_mulai') == $tahun)>{{ $tahun }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('bulan_mulai')" />
                <x-input-error class="mt-2" :messages="$errors->get('tahun_mulai')" />
            </div>

            {{-- Sampai --}}
            <div>
                <x-input-label :value="__('Sampai*')" />
                <div class="grid grid-cols-2 gap-4 mt-1">
                    <x-select-input name="bulan_selesai">
                        <option value="">{{ __('Bulan') }}</option>
                        @foreach (range(1,12) as $bulan)
                            <option value="{{ $bulan }}" @selected(old('bulan_selesai') == $bulan)>
                                {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}
                            </option>
                        @endforeach
                    </x-select-input>
                    <x-select-input name="tahun_selesai">
                        <option value="">{{ __('Tahun') }}</option>
                        @foreach (range(date('Y'), 1970) as $tahun)
                            <option value="{{ $tahun }}" @selected(old('tahun_selesai') == $tahun)>{{ $tahun }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('bulan_selesai')" />
                <x-input-error class="mt-2" :messages="$errors->get('tahun_selesai')" />
            </div>

            {{-- Masih bekerja --}}
            <div class="flex items-center">
                <input id="masih_bekerja" name="masih_bekerja" type="checkbox" 
                    value="1" @checked(old('masih_bekerja')) 
                    class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                <label for="masih_bekerja" class="ml-2 text-sm text-gray-600">
                    Saya masih bekerja disini
                </label>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end items-center gap-4 pt-4 border-t mt-4">
                <x-secondary-button type="button" onclick="window.location='{{ route('profile.show') }}'">
                    {{ __('Batal') }}
                </x-secondary-button>
                <x-primary-button type="submit">
                    {{ __('Simpan') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-profile.card>
