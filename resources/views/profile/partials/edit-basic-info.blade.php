<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header title="Edit Informasi Dasar" :collapsible="false" />
    </x-slot>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6"
        x-data="locationData()">
        @csrf
        @method('PUT')

        <div class="flex flex-col md:flex-row items-start gap-8">
            <!-- Foto Profil -->
            <div class="flex flex-col items-center w-full md:w-auto flex-shrink-0"
                x-data="{ photoName: null, photoPreview: null }">
                <div class="w-24 h-24 rounded-full bg-[#48A7BA] flex items-center justify-center relative">
                    <template x-if="!photoPreview">
                        <i class="fas fa-user text-5xl text-white"></i>
                    </template>
                    <template x-if="photoPreview">
                        <img :src="photoPreview" class="w-full h-full object-cover rounded-full">
                    </template>
                    <label for="avatar-input"
                        class="absolute -bottom-1 -right-1 bg-white w-8 h-8 flex items-center justify-center rounded-full cursor-pointer hover:bg-gray-100 transition shadow-md">
                        <i class="fas fa-camera text-[#48A7BA] text-sm"></i>
                        <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" @change="
                                   photoName = $event.target.files[0].name;
                                   const reader = new FileReader();
                                   reader.onload = (e) => {
                                       photoPreview = e.target.result;
                                   };
                                   reader.readAsDataURL($event.target.files[0]);
                               " />
                    </label>
                </div>
            </div>

            <!-- Form Input -->
            <div class="w-full">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-x-6 gap-y-5 items-center" x-data="{ sameAsKtp: false }">

                    <!-- Nama Lengkap -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Nama Lengkap<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3 flex gap-4">
                        <input type="text" name="first_name" placeholder="Nama Depan"
                            class="w-1/2 border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                        <input type="text" name="last_name" placeholder="Nama Belakang"
                            class="w-1/2 border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]">
                    </div>

                    <!-- Negara -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Negara<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <select name="country" x-model="selectedCountry"
                            @change="selectedProvince = ''; selectedCity = ''"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                            <template x-for="country in Object.keys(countries)" :key="country">
                                <option :value="country" x-text="country"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Provinsi -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Provinsi<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <select name="province" x-model="selectedProvince" @change="selectedCity = ''"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                            <option value="" disabled>Pilih Provinsi</option>
                            <template x-for="province in provinces" :key="province">
                                <option :value="province" x-text="province"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Kota -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Kota<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <select name="city" x-model="selectedCity"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                            <option value="" disabled>Pilih Kota</option>
                            <template x-for="city in cities" :key="city">
                                <option :value="city" x-text="city"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Alamat -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700 self-start pt-2">Alamat</label>
                    <div class="md:col-span-3">
                        <textarea name="address" placeholder="Alamat sesuai KTP" rows="3"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"></textarea>
                    </div>

                    <!-- Checkbox Alamat Domisili -->
                    <div class="md:col-start-2 md:col-span-3">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" x-model="sameAsKtp"
                                class="rounded text-[#48A7BA] focus:ring-[#48A7BA]">
                            Alamat domisili sama dengan alamat KTP
                        </label>
                    </div>

                    <!-- Kota Domisili -->
                    <template x-if="!sameAsKtp">
                        <label class="md:col-span-1 text-sm font-medium text-gray-700">Kota Domisili<span
                                class="text-red-500">*</span></label>
                    </template>
                    <template x-if="!sameAsKtp">
                        <div class="md:col-span-3">
                            <select name="domicile_city"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                                :required="!sameAsKtp">
                                <option value="" disabled>Pilih Kota Domisili</option>
                                <template x-for="city in allCities" :key="city">
                                    <option :value="city" x-text="city"></option>
                                </template>
                            </select>
                        </div>
                    </template>

                    <!-- Alamat Domisili -->
                    <template x-if="!sameAsKtp">
                        <label class="md:col-span-1 text-sm font-medium text-gray-700 self-start pt-2">Alamat
                            Domisili</label>
                    </template>
                    <template x-if="!sameAsKtp">
                        <div class="md:col-span-3">
                            <textarea name="domicile_address" placeholder="Alamat domisili saat ini" rows="3"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"></textarea>
                        </div>
                    </template>

                    <!-- Tanggal Lahir -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <div class="md:col-span-3 flex gap-2">
                        <select name="birth_day" class="border rounded-lg px-3 py-2 w-1/3">
                            <option value="">DD</option>@for ($d = 1; $d <= 31; $d++)
                            <option value="{{$d}}">{{str_pad($d, 2, '0', STR_PAD_LEFT)}}</option>@endfor
                        </select>
                        <select name="birth_month" class="border rounded-lg px-3 py-2 w-1/3">
                            <option value="">MM</option>@for ($m = 1; $m <= 12; $m++)
                            <option value="{{$m}}">{{str_pad($m, 2, '0', STR_PAD_LEFT)}}</option>@endfor
                        </select>
                        <select name="birth_year" class="border rounded-lg px-3 py-2 w-1/3">
                            <option value="">YYYY</option>@for ($y = date('Y'); $y >= 1950; $y--)
                            <option value="{{$y}}">{{$y}}</option>@endfor
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <div class="md:col-span-3 flex gap-6 pt-2">
                        <label class="flex items-center gap-2"><input type="radio" name="gender" value="male"
                                class="text-[#48A7BA] focus:ring-[#48A7BA]"><span>Laki-laki</span></label>
                        <label class="flex items-center gap-2"><input type="radio" name="gender" value="female"
                                class="text-[#48A7BA] focus:ring-[#48A7BA]"><span>Perempuan</span></label>
                    </div>

                    <!-- Email -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">Email<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <input type="email" name="email" placeholder="emailmu@mail.com"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                    </div>

                    <!-- No KTP -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">No KTP<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <input type="text" name="ktp" placeholder="3578xxxxxxxxxxxx"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                    </div>

                    <!-- No Handphone -->
                    <label class="md:col-span-1 text-sm font-medium text-gray-700">No Handphone<span
                            class="text-red-500">*</span></label>
                    <div class="md:col-span-3">
                        <input type="text" name="phone" placeholder="08xxxx"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]"
                            required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end gap-3 pt-4 mt-6 border-t">
            <x-profile.button variant="secondary" type="button" onclick="window.history.back()">Batal</x-profile.button>
            <x-profile.button variant="primary" type="submit">Simpan</x-profile.button>
        </div>
    </form>
</x-profile.card>

<!-- Font Awesome & AlpineJS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="//unpkg.com/alpinejs" defer></script>

<script>
    function locationData() {
        return {
            selectedCountry: 'Indonesia',
            selectedProvince: '',
            selectedCity: '',
            countries: {
                'Indonesia': {
                    'Jawa Timur': ['Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Pamekasan'],
                    'Jawa Barat': ['Bandung', 'Bekasi', 'Bogor', 'Depok'],
                    'Jawa Tengah': ['Semarang', 'Surakarta', 'Salatiga'],
                    'DKI Jakarta': ['Jakarta Pusat', 'Jakarta Barat', 'Jakarta Selatan', 'Jakarta Timur', 'Jakarta Utara'],
                    'DI Yogyakarta': ['Yogyakarta', 'Sleman', 'Bantul']
                },
                'Malaysia': {
                    'Kuala Lumpur': ['Kuala Lumpur'],
                    'Selangor': ['Shah Alam', 'Petaling Jaya'],
                }
            },
            get provinces() {
                return this.countries[this.selectedCountry] ? Object.keys(this.countries[this.selectedCountry]) : [];
            },
            get cities() {
                return this.countries[this.selectedCountry] && this.countries[this.selectedCountry][this.selectedProvince] ? this.countries[this.selectedCountry][this.selectedProvince] : [];
            },
            get allCities() {
                let cities = [];
                for (const country in this.countries) {
                    for (const province in this.countries[country]) {
                        cities = cities.concat(this.countries[country][province]);
                    }
                }
                return [...new Set(cities)].sort();
            }
        }
    }
</script>