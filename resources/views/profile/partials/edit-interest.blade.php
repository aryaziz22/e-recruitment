<x-profile.card>
    <!-- Header -->
    <x-slot name="header">
        <x-profile.card-header title="Minat" :collapsible="true" />
    </x-slot>

    <!-- Body -->
    <form method="POST" action="{{ route('profile.update.interest') }}" class="p-6">
        @csrf
        <div class="space-y-6">

            <!-- Posisi yang diminati -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-x-6" x-data="customSelect({
                options: ['Teknologi Informasi', 'Kesehatan', 'Pendidikan', 'Desain Grafis', 'Marketing', 'Akuntansi'],
                selected: @json(old('positions', $selectedPositions ?? []))
            })">
                <label class="text-sm font-medium text-gray-700 self-start pt-2">
                    Posisi yang diminati <span class="text-red-500">*</span>
                </label>
                <div class="md:col-span-3">
                    <!-- Custom Dropdown -->
                    <div class="relative">
                        <div @click="open = !open"
                            class="w-full flex justify-between items-center bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm cursor-pointer">
                            <span class="text-gray-500">Pilih bidang pekerjaan yang diminati</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform"
                                :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                            <template x-for="option in options" :key="option">
                                <div @click="select(option)"
                                    class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer"
                                    x-text="option"></div>
                            </template>
                        </div>
                    </div>

                    <!-- Hidden Inputs for Form Submission -->
                    <template x-for="item in selected" :key="item">
                        <input type="hidden" name="positions[]" :value="item">
                    </template>

                    <!-- Chip Display -->
                    <div class="flex flex-wrap gap-2 mt-3">
                        <template x-for="(item, index) in selected" :key="index">
                            <div
                                class="bg-gray-100 text-gray-800 border border-gray-300 px-3 py-1 rounded-md text-sm flex items-center gap-2">
                                <span x-text="item"></span>
                                <button type="button" @click="remove(index)" class="text-gray-400 hover:text-red-500">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Lokasi Pekerjaan -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-x-6" x-data="customSelect({
                options: ['Surabaya, Jawa Timur', 'Pamekasan, Jawa Timur', 'Jakarta, DKI Jakarta', 'Bandung, Jawa Barat'],
                selected: @json(old('locations', $selectedLocations ?? []))
            })">
                <label class="text-sm font-medium text-gray-700 self-start pt-2">
                    Lokasi Pekerjaan <span class="text-red-500">*</span>
                </label>
                <div class="md:col-span-3">
                    <!-- Custom Dropdown -->
                    <div class="relative">
                        <div @click="open = !open"
                            class="w-full flex justify-between items-center bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm cursor-pointer">
                            <span class="text-gray-500">Pilih penempatan lokasi kerja yang diinginkan</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform"
                                :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                            <template x-for="option in options" :key="option">
                                <div @click="select(option)"
                                    class="px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer"
                                    x-text="option"></div>
                            </template>
                        </div>
                    </div>

                    <!-- Hidden Inputs for Form Submission -->
                    <template x-for="item in selected" :key="item">
                        <input type="hidden" name="locations[]" :value="item">
                    </template>

                    <!-- Chip Display -->
                    <div class="flex flex-wrap gap-2 mt-3">
                        <template x-for="(item, index) in selected" :key="index">
                            <div
                                class="bg-gray-100 text-gray-800 border border-gray-300 px-3 py-1 rounded-md text-sm flex items-center gap-2">
                                <span x-text="item"></span>
                                <button type="button" @click="remove(index)" class="text-gray-400 hover:text-red-500">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end items-center gap-3 pt-4 mt-6 border-t border-gray-200">
            <x-profile.button type="button" variant="secondary" onclick="window.history.back()">
                Batal
            </x-profile.button>
            <x-profile.button type="submit" variant="primary">
                Simpan
            </x-profile.button>
        </div>
    </form>
</x-profile.card>

<!-- Font Awesome untuk ikon 'x' -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

<script>
    // Fungsi Alpine.js yang dapat digunakan kembali untuk kedua dropdown
    function customSelect(config) {
        return {
            open: false,
            options: config.options || [],
            selected: config.selected || [],

            select(option) {
                if (!this.selected.includes(option)) {
                    this.selected.push(option);
                }
                this.open = false;
            },

            remove(index) {
                this.selected.splice(index, 1);
            }
        }
    }
</script>