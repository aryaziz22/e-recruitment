<x-profile.card>
    <x-slot name="header">
        <div @click="openSection = (openSection === 'education' ? '' : 'education')" 
             class="flex justify-between items-center p-4 bg-gray-50 border-b border-gray-200 cursor-pointer">
            <div class="flex items-center gap-3">
                <i class="fas fa-graduation-cap text-teal-500 text-xl"></i>
                <h3 class="font-semibold text-base text-gray-800">Pendidikan</h3>
            </div>
            <i class="fas text-gray-500" :class="openSection === 'education' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
        </div>
    </x-slot>

    <div x-show="openSection === 'education'" x-transition class="p-6">
        <form method="POST" action="{{ route('profile.education.store') }}" class="space-y-4">
            @csrf

            {{-- Tingkat Pendidikan --}}
            <div>
                <x-input-label for="tingkat_pendidikan" :value="__('Tingkat Pendidikan*')" />
                <x-select-input id="tingkat_pendidikan" name="tingkat_pendidikan" class="mt-1 block w-full">
                    <option value="">{{ __('Pilih tingkat pendidikan') }}</option>
                    <option value="SD" @selected(old('tingkat_pendidikan')=='SD')>SD</option>
                    <option value="SMP" @selected(old('tingkat_pendidikan')=='SMP')>SMP</option>
                    <option value="SMA/SMK" @selected(old('tingkat_pendidikan')=='SMA/SMK')>SMA/SMK</option>
                    <option value="D3" @selected(old('tingkat_pendidikan')=='D3')>D3</option>
                    <option value="S1" @selected(old('tingkat_pendidikan')=='S1')>S1</option>
                    <option value="S2" @selected(old('tingkat_pendidikan')=='S2')>S2</option>
                    <option value="S3" @selected(old('tingkat_pendidikan')=='S3')>S3</option>
                </x-select-input>
                <x-input-error class="mt-2" :messages="$errors->get('tingkat_pendidikan')" />
            </div>

            {{-- Jurusan --}}
            <div>
                <x-input-label for="jurusan" :value="__('Jurusan / Program Studi*')" />
                <x-text-input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full"
                    :value="old('jurusan')" placeholder="Masukkan jurusan / program studi" />
                <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
            </div>

            {{-- Universitas --}}
            <div>
                <x-input-label for="universitas" :value="__('Sekolah / Universitas*')" />
                <x-text-input id="universitas" name="universitas" type="text" class="mt-1 block w-full"
                    :value="old('universitas')" placeholder="Masukkan nama sekolah / universitas" />
                <x-input-error class="mt-2" :messages="$errors->get('universitas')" />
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

            {{-- Tombol Aksi --}}
            <div class="flex justify-end items-center gap-4 pt-4 border-t mt-4">
                <x-secondary-button type="button" onclick="window.location='{{ route('profile.show') }}'">
                    {{ __('Batal') }}
                </x-secondary-button>
                <x-primary-button type="submit">{{ __('Simpan') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-profile.card>
