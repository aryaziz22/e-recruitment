<!-- Card Upload CV -->
<x-profile.card>
    <!-- Header -->
    <x-slot name="header">
        <x-profile.card-header title="CV" :collapsible="true" />
    </x-slot>

    <!-- Body -->
    <div class="p-6 space-y-4">
        <!-- Catatan -->
        <p class="text-gray-700 text-sm leading-relaxed">
            Catatan: Profil Anda adalah hal yang pertama kali dilihat rekruter, bukan CV yang anda unggah,
            jadi pastikan bahwa profil Load Anda sama lengkap dan detilnya dengan CV Anda.
        </p>

        <!-- Form Upload CV -->
        <form id="cv-form" method="POST" action="{{ route('profile.update.cv') }}" enctype="multipart/form-data"
            class="space-y-3">
            @csrf
            <div class="flex items-center gap-3">

                <!-- Input file yang sebenarnya, disembunyikan -->
                <input id="cv-file-input" name="cv" type="file" accept=".doc,.docx,.pdf,.rtf" class="hidden">

                <!-- Field input palsu yang dimodifikasi -->
                <div id="file-display-container" class="relative flex-grow">
                    <label for="cv-file-input" class="cursor-pointer">
                        <div id="file-display-area"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-500 pr-8">
                            Unggah CV Anda
                        </div>
                    </label>
                    <button type="button" id="cv-delete-button"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-red-500 hover:text-red-700 hidden">
                        <i class="fas fa-times"></i>
                    </button>
                </div>


                <!-- Tombol Unggah -->
                <x-profile.button type="button" id="cv-upload-button" variant="primary">
                    Unggah
                </x-profile.button>

            </div>

            <!-- Info Jenis File -->
            <p class="text-xs text-gray-500">
                Jenis file yang dapat diterima adalah
                <span class="font-semibold">DOC, DOCX, PDF, dan RTF</span>.
                <span class="font-semibold">Ukuran file maksimum adalah 10 MB.</span>
            </p>
        </form>
    </div>
</x-profile.card>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cvForm = document.getElementById('cv-form');
        const fileInput = document.getElementById('cv-file-input');
        const fileDisplayArea = document.getElementById('file-display-area');
        const uploadButton = document.getElementById('cv-upload-button');
        const deleteButton = document.getElementById('cv-delete-button');
        const defaultText = 'Unggah CV Anda';

        // Fungsi untuk mereset tampilan input file
        function resetFileInput() {
            fileInput.value = ''; // Mengosongkan file yang dipilih
            fileDisplayArea.textContent = defaultText;
            fileDisplayArea.classList.add('text-gray-500');
            fileDisplayArea.classList.remove('text-[#48A7BA]', 'font-semibold');
            deleteButton.classList.add('hidden');
        }

        // Event listener untuk tombol UNGGAH
        uploadButton.addEventListener('click', function () {
            if (!fileInput.files || fileInput.files.length === 0) {
                fileInput.click();
            } else {
                cvForm.submit();
            }
        });

        // Event listener untuk input file yang tersembunyi
        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                // Tampilkan nama file dengan gaya baru
                fileDisplayArea.textContent = this.files[0].name;
                fileDisplayArea.classList.remove('text-gray-500');
                fileDisplayArea.classList.add('text-[#48A7BA]', 'font-semibold');
                deleteButton.classList.remove('hidden');
            } else {
                resetFileInput();
            }
        });

        // Event listener untuk tombol HAPUS
        deleteButton.addEventListener('click', function () {
            resetFileInput();
        });
    });
</script>