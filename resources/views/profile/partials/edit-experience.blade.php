<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header 
            icon="fa-briefcase" 
            title="Pengalaman Kerja"
            :collapsible="true"
        />
    </x-slot>

    <!-- Form Pengalaman Kerja -->
    <form method="POST" action="{{ route('profile.update.experience') }}" class="space-y-4">
        @csrf

        <!-- Wrapper untuk layout grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-y-4 gap-x-6 items-center">

            <!-- Jabatan -->
            <label for="jabatan" class="text-sm font-medium text-gray-700">
                Jabatan <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <input type="text" id="jabatan" name="jabatan" placeholder="Masukkan nama pekerjaan Anda"
                    value="{{ old('jabatan') }}"
                    class="w-full rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA]" required>
            </div>

            <!-- Perusahaan -->
            <label for="perusahaan" class="text-sm font-medium text-gray-700">
                Perusahaan <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <input type="text" id="perusahaan" name="perusahaan" placeholder="Masukkan nama perusahaan"
                    value="{{ old('perusahaan') }}"
                    class="w-full rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA]" required>
            </div>

            <!-- Dari & Sampai -->
            <label for="dari_bulan" class="text-sm font-medium text-gray-700 self-start pt-2">
                Dari <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <div class="flex items-center flex-wrap gap-3">
                    <!-- Dropdown Bulan Dari -->
                    <select name="dari_bulan" id="dari_bulan" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Bulan</option>
                        @foreach (['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num => $bln)
                            <option value="{{ $num }}" {{ old('dari_bulan')==$num ? 'selected' : '' }}>{{ $bln }}</option>
                        @endforeach
                    </select>

                    <!-- Dropdown Tahun Dari -->
                    <select name="dari_tahun" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Tahun</option>
                        @for ($tahun = date('Y'); $tahun >= 1980; $tahun--)
                            <option value="{{ $tahun }}" {{ old('dari_tahun')==$tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endfor
                    </select>

                    <span class="text-sm font-medium text-gray-700">Sampai <span class="text-red-500">*</span></span>

                    <!-- Dropdown Bulan Sampai -->
                    <select id="sampai_bulan" name="sampai_bulan" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Bulan</option>
                        @foreach (['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num => $bln)
                            <option value="{{ $num }}" {{ old('sampai_bulan')==$num ? 'selected' : '' }}>{{ $bln }}</option>
                        @endforeach
                    </select>

                    <!-- Dropdown Tahun Sampai -->
                    <select id="sampai_tahun" name="sampai_tahun" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Tahun</option>
                        @for ($tahun = date('Y'); $tahun >= 1980; $tahun--)
                            <option value="{{ $tahun }}" {{ old('sampai_tahun')==$tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endfor
                    </select>
                </div>
                <!-- Checkbox Masih Bekerja -->
                <div class="mt-4 flex items-center space-x-2">
                    <input type="checkbox" id="masih_bekerja" name="masih_bekerja"
                        class="h-4 w-4 text-[#48A7BA] border-gray-300 rounded focus:ring-[#48A7BA]"
                        {{ old('masih_bekerja') ? 'checked' : '' }}>
                    <label for="masih_bekerja" class="text-sm text-gray-700">Saya masih bekerja di sini</label>
                </div>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-4 pt-4">
            <x-profile.button variant="secondary" type="button" onclick="window.history.back()">Batal</x-profile.button>
            <x-profile.button variant="primary" type="submit">Simpan</x-profile.button>
        </div>
    </form>
</x-profile.card>

<!-- SCRIPT UNTUK DISABLE DROPDOWN SAMPAI -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const checkbox = document.getElementById("masih_bekerja");
        const sampaiBulan = document.getElementById("sampai_bulan");
        const sampaiTahun = document.getElementById("sampai_tahun");

        function toggleSampai() {
            const isChecked = checkbox.checked;
            sampaiBulan.disabled = isChecked;
            sampaiTahun.disabled = isChecked;
            
            // Juga atur properti 'required'
            sampaiBulan.required = !isChecked;
            sampaiTahun.required = !isChecked;

            // Jika dicentang, kosongkan dan reset dropdown "Sampai"
            if (isChecked) {
                sampaiBulan.value = "";
                sampaiTahun.value = "";
            }
        }

        // Jalankan saat halaman pertama kali dimuat
        toggleSampai();

        // Jalankan saat checkbox diubah
        checkbox.addEventListener("change", toggleSampai);
    });
</script>
