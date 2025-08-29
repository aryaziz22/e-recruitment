{{-- resources/views/profile/partials/update-profile-information-form.blade.php --}}
<div class="bg-white rounded-lg shadow">
    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-3 bg-teal-600 text-white rounded-t-lg">
        <h3 class="font-semibold text-base">Edit Informasi Dasar</h3>
    </div>

    {{-- Konten Form --}}
    <div class="p-6">
        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @csrf
            @method('patch')

            {{-- FOTO PROFIL --}}
            <div class="flex flex-col items-center col-span-1">
                <div class="relative">
                    {{-- Foto Profil --}}
                    <div class="w-28 h-28 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                        <img id="profile-preview"
                             src="{{ $user->photo ? asset('storage/'.$user->photo) : asset('img/icon/foto_profil.svg') }}"
                             alt="Foto Profil"
                             class="object-cover w-full h-full">
                    </div>

                    {{-- Tombol ganti foto (SVG, tidak butuh icon lib) --}}
                    <label for="upload-photo"
                           class="absolute bottom-0 right-0 w-9 h-9 flex items-center justify-center rounded-full bg-white shadow cursor-pointer ring-1 ring-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 8h3l2-3h8l2 3h3v11H3V8z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 17a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                    </label>
                    <input id="upload-photo" type="file" name="photo" accept="image/*" class="hidden"
                           onchange="previewProfilePhoto(this)">
                </div>
                <p class="mt-2 text-sm text-gray-500">Foto Profil</p>
                @error('photo')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- FORM --}}
            <div class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">

                {{-- Nama Depan & Belakang --}}
                <div class="md:col-span-2">
                    <label for="first_name" class="block text-sm font-medium text-gray-700">Nama Lengkap*</label>
                    <div class="grid grid-cols-2 gap-4 mt-1">
                        <input id="first_name" name="first_name" type="text"
                               value="{{ old('first_name', $user->first_name) }}" placeholder="Nama Depan" required
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        <input id="last_name" name="last_name" type="text"
                               value="{{ old('last_name', $user->last_name) }}" placeholder="Nama Belakang"
                               class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    </div>
                    @error('first_name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    @error('last_name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Negara --}}
                <div>
                    <label for="negara" class="block text-sm font-medium text-gray-700">Negara*</label>
                    <select id="negara" name="negara" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        <option value="">-- Pilih Negara --</option>
                        <option value="Indonesia" @selected(old('negara', $user->negara) === 'Indonesia')>Indonesia</option>
                    </select>
                    @error('negara')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Provinsi --}}
                <div>
                    <label for="provinsi" class="block text-sm font-medium text-gray-700">Provinsi*</label>
                    <select id="provinsi" name="provinsi" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        <option value="">-- Pilih Provinsi --</option>
                        <option value="Jawa Timur" @selected(old('provinsi', $user->provinsi) === 'Jawa Timur')>Jawa Timur</option>
                    </select>
                    @error('provinsi')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kota --}}
                <div>
                    <label for="kota" class="block text-sm font-medium text-gray-700">Kota*</label>
                    <select id="kota" name="kota" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        <option value="">-- Pilih Kota --</option>
                        <option value="Surabaya" @selected(old('kota', $user->kota) === 'Surabaya')>Surabaya</option>
                    </select>
                    @error('kota')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                    <input id="alamat" name="alamat" type="text"
                           value="{{ old('alamat', $user->alamat) }}" placeholder="Alamat lengkap"
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    @error('alamat')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kota Domisili --}}
                <div>
                    <label for="kota_domisili" class="block text-sm font-medium text-gray-700">Kota Domisili*</label>
                    <select id="kota_domisili" name="kota_domisili" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        <option value="">-- Pilih Kota --</option>
                        <option value="Surabaya" @selected(old('kota_domisili', $user->kota_domisili) === 'Surabaya')>Surabaya</option>
                    </select>
                    @error('kota_domisili')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat Domisili --}}
                <div>
                    <label for="alamat_domisili" class="block text-sm font-medium text-gray-700">Alamat Domisili</label>
                    <input id="alamat_domisili" name="alamat_domisili" type="text"
                           value="{{ old('alamat_domisili', $user->alamat_domisili) }}" placeholder="Alamat domisili"
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    @error('alamat_domisili')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label for="tgl" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <div class="flex gap-2 mt-1">
                        <select id="tgl" name="tgl"
                                class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                            <option value="">DD</option>
                            @for ($i = 1; $i <= 31; $i++)
                                <option value="{{ $i }}" @selected(old('tgl', $user->tgl) == $i)>{{ $i }}</option>
                            @endfor
                        </select>
                        <select id="bln" name="bln"
                                class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                            <option value="">MM</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" @selected(old('bln', $user->bln) == $i)>{{ $i }}</option>
                            @endfor
                        </select>
                        <select id="thn" name="thn"
                                class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                            <option value="">YYYY</option>
                            @for ($i = now()->year; $i >= 1950; $i--)
                                <option value="{{ $i }}" @selected(old('thn', $user->thn) == $i)>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    @error('tgl') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    @error('bln') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    @error('thn') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <div class="flex items-center gap-6 mt-1">
                        <label for="gender_l" class="inline-flex items-center">
                            <input id="gender_l" type="radio" name="gender" value="Laki-laki"
                                   @checked(old('gender', $user->gender) === 'Laki-laki')
                                   class="text-teal-600 focus:ring-teal-500">
                            <span class="ml-2">Laki-laki</span>
                        </label>
                        <label for="gender_p" class="inline-flex items-center">
                            <input id="gender_p" type="radio" name="gender" value="Perempuan"
                                   @checked(old('gender', $user->gender) === 'Perempuan')
                                   class="text-teal-600 focus:ring-teal-500">
                            <span class="ml-2">Perempuan</span>
                        </label>
                    </div>
                    @error('gender')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email*</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $user->email) }}" placeholder="emailmu@mail.com" required
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No KTP --}}
                <div>
                    <label for="no_ktp" class="block text-sm font-medium text-gray-700">No KTP</label>
                    <input id="no_ktp" name="no_ktp" type="text"
                           value="{{ old('no_ktp', $user->no_ktp) }}" placeholder="No KTP"
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    @error('no_ktp')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No Handphone --}}
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700">No Handphone*</label>
                    <input id="no_hp" name="no_hp" type="text"
                           value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxx" required
                           class="mt-1 block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                    @error('no_hp')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="md:col-span-2 flex justify-end items-center gap-3 pt-4 border-t mt-4">
                    <button type="button" onclick="window.location='{{ route('profile.show') }}'"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Script Preview Foto --}}
@push('scripts')
<script>
    function previewProfilePhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('profile-preview').src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
