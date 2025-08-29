<x-profile.card>
    <x-slot name="header">
        <x-profile.card-header icon="" title="Pendidikan" :collapsible="true" />
    </x-slot>

    <!-- Form Pendidikan -->
    <form method="POST" action="{{ route('profile.update.education') }}" class="space-y-4">
        @csrf

        <!-- Wrapper untuk layout grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-y-4 gap-x-6 items-center">

            <!-- Tingkat Pendidikan -->
            <label for="tingkat_pendidikan" class="text-sm font-medium text-gray-700">
                Tingkat Pendidikan <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <select id="tingkat_pendidikan" name="tingkat_pendidikan"
                    class="w-full rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA]"
                    required>
                    <option value="" disabled selected>Pilih tingkat pendidikan</option>
                    @foreach(['SD', 'SMP', 'SMA/SMK', 'Diploma', 'Sarjana (S1)', 'Magister (S2)', 'Doktor (S3)'] as $item)
                        <option value="{{ $item }}" {{ old('tingkat_pendidikan') == $item ? 'selected' : '' }}>{{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Jurusan / Program Studi -->
            <label for="jurusan" class="text-sm font-medium text-gray-700">
                Jurusan / Program Studi <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3 relative" x-data="jurusanSearch()">
                <div class="relative">
                    <input type="text" id="jurusan" name="jurusan" placeholder="Pilih jurusan / program studi"
                        x-model="search" @input.debounce.300ms="filterJurusan" @focus="isOpen = true"
                        value="{{ old('jurusan') }}"
                        class="w-full rounded-lg border border-gray-300 pl-4 pr-10 focus:border-[#48A7BA] focus:ring-[#48A7BA]"
                        required autocomplete="off">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 pointer-events-none">
                        <i class="fas fa-search"></i>
                    </span>
                </div>
                <!-- Dropdown Hasil Pencarian -->
                <div x-show="isOpen" @click.away="isOpen = false"
                    class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                    <template x-for="jurusan in filteredJurusan" :key="jurusan">
                        <div @click="selectJurusan(jurusan)"
                            class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer" x-text="jurusan">
                        </div>
                    </template>
                    <div x-show="filteredJurusan.length === 0 && search.length > 0"
                        class="px-4 py-2 text-sm text-gray-500">
                        Tidak ada hasil ditemukan.
                    </div>
                </div>
            </div>


            <!-- Sekolah / Universitas -->
            <label for="sekolah" class="text-sm font-medium text-gray-700">
                Sekolah / Universitas <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <input type="text" id="sekolah" name="sekolah" placeholder="Masukkan nama sekolah / universitas"
                    value="{{ old('sekolah') }}"
                    class="w-full rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA]"
                    required>
            </div>

            <!-- Dari & Sampai -->
            <label class="text-sm font-medium text-gray-700 self-start pt-2">
                Dari <span class="text-red-500">*</span>
            </label>
            <div class="md:col-span-3">
                <div class="flex items-center flex-wrap gap-3">
                    <!-- Dropdown Bulan Dari -->
                    <select name="dari_bulan" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Bulan</option>
                        @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $bln)
                            <option value="{{ $num }}" {{ old('dari_bulan') == $num ? 'selected' : '' }}>{{ $bln }}</option>
                        @endforeach
                    </select>

                    <!-- Dropdown Tahun Dari -->
                    <select name="dari_tahun" required
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Tahun</option>
                        @for ($tahun = date('Y'); $tahun >= 1980; $tahun--)
                            <option value="{{ $tahun }}" {{ old('dari_tahun') == $tahun ? 'selected' : '' }}>{{ $tahun }}
                            </option>
                        @endfor
                    </select>

                    <span class="text-sm font-medium text-gray-700">Sampai</span>

                    <!-- Dropdown Bulan Sampai -->
                    <select id="sampai_bulan" name="sampai_bulan"
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Bulan</option>
                        @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $bln)
                            <option value="{{ $num }}" {{ old('sampai_bulan') == $num ? 'selected' : '' }}>{{ $bln }}</option>
                        @endforeach
                    </select>

                    <!-- Dropdown Tahun Sampai -->
                    <select id="sampai_tahun" name="sampai_tahun"
                        class="flex-1 rounded-lg border border-gray-300 focus:border-[#48A7BA] focus:ring-[#48A7BA] text-gray-700">
                        <option value="" disabled selected>Tahun</option>
                        @for ($tahun = date('Y'); $tahun >= 1980; $tahun--)
                            <option value="{{ $tahun }}" {{ old('sampai_tahun') == $tahun ? 'selected' : '' }}>{{ $tahun }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-4 pt-4 border-t border-gray-200 mt-4">
            <x-profile.button variant="secondary" type="button" onclick="window.history.back()">Batal</x-profile.button>
            <x-profile.button variant="primary" type="submit">Simpan</x-profile.button>
        </div>
    </form>
</x-profile.card>

<!-- Font Awesome untuk ikon search -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- AlpineJS untuk fungsionalitas search -->
<script src="//unpkg.com/alpinejs" defer></script>

<script>
    function jurusanSearch() {
        return {
            search: '{{ old('jurusan', '') }}',
            isOpen: false,
            // PENTING: Ganti daftar ini dengan data dari database Anda melalui AJAX/Fetch
            allJurusan: [
                'Teknik Informatika', 'Sistem Informasi', 'Manajemen', 'Akuntansi', 'Ilmu Komunikasi',
                'Desain Komunikasi Visual', 'Psikologi', 'Hukum', 'Kedokteran', 'Farmasi',
                'Teknik Sipil', 'Teknik Mesin', 'Teknik Elektro', 'Arsitektur'
            ],
            filteredJurusan: [],

            init() {
                this.filteredJurusan = this.allJurusan;
                // Tambahkan event listener untuk menutup dropdown saat klik di luar
                document.addEventListener('click', (e) => {
                    if (!this.$el.contains(e.target)) {
                        this.isOpen = false;
                    }
                });
            },

            filterJurusan() {
                if (this.search === '') {
                    this.filteredJurusan = this.allJurusan;
                    return;
                }
                this.filteredJurusan = this.allJurusan.filter(
                    jurusan => jurusan.toLowerCase().includes(this.search.toLowerCase())
                );
            },

            selectJurusan(jurusan) {
                this.search = jurusan;
                this.isOpen = false;
            }
        }
    }
</script>