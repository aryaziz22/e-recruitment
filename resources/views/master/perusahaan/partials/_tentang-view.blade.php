<x-custom-card
    :title="'Tentang Perusahaan'"
    :action="'<a href=\'' . url()->current() . '?edit=tentang' . '\' class=\'fw-semibold card-action-link\'>TAMBAHKAN</a>'"
    :collapsible="true"
    collapseId="collapseTentang"
    :collapsed="true"
>
    <div class="company-about-content">
        <div class="mb-2">
            <span class="fw-bold">Tentang Perusahaan:</span>
            <div class="mt-1">
                PT Pelindo Daya Sejahtera adalah perusahaan yang bergerak di bidang jasa tenaga alih daya dan telah berpengalaman dalam menyediakan tenaga kerja profesional di berbagai bidang industri.
            </div>
        </div>
    </div>
</x-custom-card>
