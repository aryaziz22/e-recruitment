<x-custom-card 
    :title="'Edit Informasi Dasar'"
    :collapsible="true"
    collapseId="collapseInformasiDasar"
    :collapsed="false"
>
    <form class="custom-card-body" action="{{ route('master.perusahaan.profil.update') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-2 d-flex flex-column align-items-center justify-content-start mb-3 mb-md-0">
                <div class="position-relative avatar-container mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center avatar-main">
                        <i class="bi bi-person" style="font-size: 48px;"></i>
                    </div>
                    <div class="position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center rounded-circle avatar-camera-icon" style="cursor:pointer;">
                        <i class="bi bi-camera" style="font-size: 18px; color: #48A7BA;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                    <label class="form-label required">Nama Perusahaan</label>
                    <input type="text" class="form-control" placeholder="Nama Perusahaan" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Industri</label>
                    <input type="text" class="form-control" placeholder="Contoh: Jasa Tenaga Alih Daya" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Provinsi</label>
                    <select class="form-select" required><option>Jawa Timur</option></select>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Kota</label>
                    <select class="form-select" required><option>Surabaya</option></select>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Alamat</label>
                    <input type="text" class="form-control" placeholder="Alamat lengkap perusahaan" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Jumlah Karyawan</label>
                    <input type="text" class="form-control" placeholder="Contoh: 500 - 1000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Email</label>
                    <input type="email" class="form-control" placeholder="email@perusahaan.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label required">No Handphone</label>
                    <input type="text" class="form-control" placeholder="081xxxxx" required>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <a href="{{ url()->current() }}" class="btn btn-outline-info px-4">Batal</a>
            <button type="submit" class="btn btn-info px-4 text-white">Simpan</button>
        </div>
    </form>
</x-custom-card>
