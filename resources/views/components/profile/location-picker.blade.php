<div x-data="locationData()" class="grid grid-cols-1 md:grid-cols-4 gap-x-6 gap-y-5 items-center">
    <!-- Negara -->
    <label class="md:col-span-1 text-sm font-medium text-gray-700">Negara<span class="text-red-500">*</span></label>
    <div class="md:col-span-3">
        <select name="country" x-model="selectedCountry" @change="selectedProvince = ''; selectedCity = ''"
            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]" required>
            <template x-for="country in Object.keys(countries)" :key="country">
                <option :value="country" x-text="country"></option>
            </template>
        </select>
    </div>

    <!-- Provinsi -->
    <label class="md:col-span-1 text-sm font-medium text-gray-700">Provinsi<span class="text-red-500">*</span></label>
    <div class="md:col-span-3">
        <select name="province" x-model="selectedProvince" @change="selectedCity = ''"
            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]" required>
            <option value="" disabled>Pilih Provinsi</option>
            <template x-for="province in provinces" :key="province">
                <option :value="province" x-text="province"></option>
            </template>
        </select>
    </div>

    <!-- Kota -->
    <label class="md:col-span-1 text-sm font-medium text-gray-700">Kota<span class="text-red-500">*</span></label>
    <div class="md:col-span-3">
        <select name="city" x-model="selectedCity"
            class="w-full border rounded-lg px-3 py-2 focus:ring-[#48A7BA] focus:border-[#48A7BA]" required>
            <option value="" disabled>Pilih Kota</option>
            <template x-for="city in cities" :key="city">
                <option :value="city" x-text="city"></option>
            </template>
        </select>
    </div>
</div>