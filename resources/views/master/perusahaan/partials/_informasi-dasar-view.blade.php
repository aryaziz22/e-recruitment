<x-custom-card 
    :title="'Informasi Dasar'"
    :action="'<a href=\'' . url()->current() . '?edit=informasi' . '\' class=\'fw-semibold card-action-link\'>EDIT</a>'"
    :collapsible="true"
    collapseId="collapseInformasiDasar"
    :collapsed="false"
>
    <div class="d-flex flex-column flex-md-row align-items-center">
        <div class="position-relative me-md-4 mb-4 mb-md-0 avatar-container">
            <div class="rounded-circle d-flex align-items-center justify-content-center avatar-main">
                <i class="bi bi-person" style="font-size: 48px;"></i>
            </div>
            <div class="position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center rounded-circle avatar-camera-icon">
                <i class="bi bi-camera" style="font-size: 18px; color: #48A7BA;"></i>
            </div>
        </div>
        <div class="flex-grow-1 w-100">
            <div class="row">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center mb-2 info-item"><i class="bi bi-buildings fs-4 me-3 info-icon"></i><span class="fw-bold fs-5 text-dark">PT Pelindo Daya Sejahtera</span></div>
                    <div class="d-flex align-items-center mb-2 info-item"><i class="bi bi-briefcase fs-4 me-3 info-icon"></i><span>Jasa Tenaga Alih Daya</span></div>
                    <div class="d-flex align-items-center mb-2 info-item"><i class="bi bi-geo-alt fs-4 me-3 info-icon"></i><span>Surabaya, Jawa Timur, Indonesia</span></div>
                    <div class="d-flex align-items-center info-item"><i class="bi bi-people fs-4 me-3 info-icon"></i><span>500 - 1000</span></div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center mb-2 info-item"><i class="bi bi-briefcase fs-4 me-3 info-icon"></i><span>2 Lowongan Kerja</span></div>
                    <div class="d-flex align-items-center info-item"><i class="bi bi-geo-alt fs-4 me-3 info-icon"></i><span>HK Tower Lantai 9 Jl. Biru Laut X Kav. 9 Cipinang Cempedak, Jatinegara</span></div>
                </div>
            </div>
        </div>
    </div>
</x-custom-card>
