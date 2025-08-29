<div class="space-y-8 bg-gray-50 min-h-screen pb-8">
    <!-- Informasi Dasar -->
    <x-profile.card>
        <x-slot name="header">
            <x-profile.card-header icon="fa-user-circle" title="Informasi Dasar" button-text="EDIT"
                :button-link="route('profile.edit')" />
        </x-slot>

        {{-- Padding konten card dan jarak antara foto & info diatur di sini (`p-6`, `gap-12`) --}}
        <div class="p-6 flex flex-col md:flex-row gap-12 items-start">
            <!-- Foto Profil + Upload (Direfaktor dengan Tailwind CSS) -->
            <div class="relative flex-shrink-0 w-28 h-28 mx-auto md:mx-0">
                <!-- Avatar Utama -->
                <div
                    class="w-full h-full rounded-full bg-gray-200 border-2 border-gray-300 flex items-center justify-center overflow-hidden">
                    <img id="profile-preview" class="w-full h-full object-cover"
                        src="{{ asset('img/icon/foto_profil.svg') }}" alt="Foto Profil">
                </div>

                <!-- Tombol Edit (Label) -->
                <label for="upload-photo"
                    class="absolute bottom-0 right-0 w-9 h-9 bg-white rounded-full flex items-center justify-center cursor-pointer shadow-md transform translate-x-1/4 translate-y-1/4 hover:bg-gray-100 transition-colors">
                    <i class="bi bi-camera text-lg text-[#48A7BA]"></i>
                </label>

                <!-- Input file yang disembunyikan -->
                <input id="upload-photo" type="file" accept="image/png, image/jpeg" class="hidden">
            </div>

            <!-- Informasi User -->
            {{-- Jarak vertikal (`gap-y-6`) dan horizontal (`gap-x-8`) antar item info diatur di sini --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8 text-sm text-gray-900 w-full">
                <!-- Nama -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_name.svg')) !!}
                    <span>Fufufafa</span>
                </div>

                <!-- Jenis Kelamin -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_gender.svg')) !!}
                    <span>Laki-laki</span>
                </div>

                <!-- Lokasi -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_location.svg')) !!}
                    <span>Surabaya, Jawa Timur</span>
                </div>

                <!-- Umur -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_age.svg')) !!}
                    <span>34 Tahun</span>
                </div>

                <!-- Email -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_email.svg')) !!}
                    <span>fufufafa@mail.com</span>
                </div>

                <!-- Telepon -->
                <div class="flex items-center gap-3">
                    {!! file_get_contents(public_path('img/icon/icon_phone.svg')) !!}
                    <span>0818181818</span>
                </div>

                <!-- Pendidikan -->
                <div class="flex items-center gap-3 sm:col-span-2">
                    {!! file_get_contents(public_path('img/icon/icon_education_level.svg')) !!}
                    <span>Strata 1</span>
                </div>
            </div>
        </div>
    </x-profile.card>

    <!-- Pengalaman Kerja -->
    <x-profile.card>
        <x-slot name="header">
            <x-profile.card-header icon="fa-briefcase" title="Pengalaman Kerja" button-text="TAMBAHKAN"
                :button-link="route('profile.edit') . '#experience'" />
        </x-slot>
        <x-profile.empty-state>
            Selain jabatan atau perusahaan terakhir Anda, rekruter juga ingin mengetahui apa saja yang telah Anda capai
            selama ini. Masukkan pencapaian dan kontribusi yang telah Anda berikan di sini.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Riwayat Bekerja.</strong>
        </x-profile.empty-state>
    </x-profile.card>

    <!-- Pendidikan -->
    <x-profile.card>
        <x-slot name="header">
            <x-profile.card-header icon="fa-graduation-cap" title="Pendidikan" button-text="TAMBAHKAN"
                :button-link="route('profile.edit') . '#education'" />
        </x-slot>
        <x-profile.empty-state>
            Tingkat pendidikan terakhir dan capaian selama masa pendidikan sangatlah penting. Jika Anda sudah
            menyelesaikan program doktor atau magister, Anda tidak perlu lagi memasukkan informasi pendidikan Anda di
            SMA.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Tingkat Pendidikan.</strong>
        </x-profile.empty-state>
    </x-profile.card>

    <!-- CV -->
    <x-profile.card>
        <x-slot name="header">
            <x-profile.card-header icon="fa-file-alt" title="Curriculum Vitae (CV)" />
        </x-slot>
        <div class="p-6">
            <p class="text-sm text-gray-900 leading-relaxed">
                Catatan: Profil Anda adalah hal yang pertama kali dilihat rekruter, bukan CV yang anda unggah,
                jadi pastikan bahwa profil Anda sama lengkap dan detilnya dengan CV Anda.
            </p>

            <div class="mt-4 flex justify-between items-center border border-gray-300 p-5 rounded-lg">
                <span class="text-gray-500">Unggah CV Anda</span>

                <!-- Tombol Upload + Preview -->
                <div class="flex items-center gap-3">
                    <!-- Hidden Input File -->
                    <input id="upload-cv" type="file" accept=".doc,.docx,.pdf,.rtf" class="hidden">

                    <!-- Preview Nama File -->
                    <span id="cv-file-name" class="text-xs text-gray-600"></span>

                    <!-- Tombol dari komponen Blade -->
                    <x-profile.button type="button" id="upload-cv-button" variant="primary">
                        UNGGAH
                    </x-profile.button>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Jenis file yang dapat diterima adalah DOC, DOCX, PDF, dan RTF.
                <strong>Ukuran file maksimum adalah 10 MB.</strong>
            </p>
        </div>
    </x-profile.card>

    <!-- Minat -->
    <x-profile.card>
        <x-slot name="header">
            <x-profile.card-header icon="fa-heart" title="Minat" button-text="TAMBAHKAN"
                :button-link="route('profile.edit') . '#interest'" />
        </x-slot>
        <x-profile.empty-state>
            Minat terhadap bidang pekerjaan dan domisili tempat kerja menentukan kesesuaian dengan lowongan kerja yang
            ada.
            <strong>Klik Tambahkan yang ada di pojok kanan atas untuk menambahkan Minat.</strong>
        </x-profile.empty-state>
    </x-profile.card>

</div>

@push('scripts')
<script>
    // Menunggu hingga seluruh konten halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {

        // --- Logika untuk Upload Foto Profil ---
        const uploadPhotoInput = document.getElementById('upload-photo');
        const profilePreview = document.getElementById('profile-preview');

        if (uploadPhotoInput) {
            uploadPhotoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    if (file.size > maxSize) {
                        alert('Ukuran file gambar terlalu besar! Maksimal 2MB.');
                        uploadPhotoInput.value = ''; // Reset input
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        profilePreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }


        // --- Logika untuk Validasi File CV ---
        const uploadCvInput = document.getElementById('upload-cv');
        const cvFileNamePreview = document.getElementById('cv-file-name');
        const uploadCvButton = document.getElementById('upload-cv-button');

        // 1. Tambahkan event listener ke tombol komponen
        if (uploadCvButton) {
            uploadCvButton.addEventListener('click', function () {
                // 2. Saat tombol diklik, picu klik pada input file yang tersembunyi
                uploadCvInput.click();
            });
        }

        // 3. Event listener ini tetap sama, akan berjalan setelah file dipilih
        if (uploadCvInput) {
            uploadCvInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const maxSize = 10 * 1024 * 1024; // 10 MB
                    const allowedExt = ['doc', 'docx', 'pdf', 'rtf'];
                    const fileExt = file.name.split('.').pop().toLowerCase();

                    if (!allowedExt.includes(fileExt)) {
                        alert("Jenis file tidak valid! Harap unggah DOC, DOCX, PDF, atau RTF.");
                        uploadCvInput.value = "";
                        cvFileNamePreview.textContent = "";
                        return;
                    }

                    if (file.size > maxSize) {
                        alert("Ukuran file melebihi 10 MB!");
                        uploadCvInput.value = "";
                        cvFileNamePreview.textContent = "";
                        return;
                    }

                    cvFileNamePreview.textContent = "✔ " + file.name;
                    cvFileNamePreview.classList.add('text-green-600');
                } else {
                    cvFileNamePreview.textContent = "";
                    cvFileNamePreview.classList.remove('text-green-600');
                }
            });
        }

    });
</script>