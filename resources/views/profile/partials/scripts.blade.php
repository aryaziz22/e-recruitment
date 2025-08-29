<script>
document.addEventListener('DOMContentLoaded', function () {
    // Upload Foto Profil
    const uploadPhotoInput = document.getElementById('upload-photo');
    const profilePreview = document.getElementById('profile-preview');
    if (uploadPhotoInput) {
        uploadPhotoInput.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const maxSize = 2 * 1024 * 1024; // 2MB
                if (file.size > maxSize) {
                    alert('Ukuran file gambar terlalu besar! Maksimal 2MB.');
                    uploadPhotoInput.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = e => profilePreview.src = e.target.result;
                reader.readAsDataURL(file);
            }
        });
    }

    // Upload CV
    const uploadCvInput = document.getElementById('upload-cv');
    const cvFileNamePreview = document.getElementById('cv-file-name');
    const uploadCvButton = document.getElementById('upload-cv-button');
    if (uploadCvButton) {
        uploadCvButton.addEventListener('click', () => uploadCvInput.click());
    }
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
