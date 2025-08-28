<x-custom-card
    :title="'Visi & Misi'"
    :action="'<a href=\'' . url()->current() . '?edit=visimisi' . '\' class=\'fw-semibold card-action-link\'>TAMBAHKAN</a>'"
    :collapsible="true"
    collapseId="collapseVisiMisi"
    :collapsed="true"
>
    <div class="company-visimisi-content">
        <div class="mb-2">
            <span class="fw-bold">Visi:</span>
            <div class="mt-1">
                Menjadi perusahaan alih daya terkemuka yang memberikan solusi tenaga kerja terbaik di Indonesia.
            </div>
        </div>
        <div class="mb-2">
            <span class="fw-bold">Misi:</span>
            <ul class="mt-1 mb-0 ps-3">
                <li>Menyediakan tenaga kerja profesional dan berkualitas.</li>
                <li>Meningkatkan kepuasan pelanggan melalui layanan terbaik.</li>
                <li>Mendukung pengembangan SDM di Indonesia.</li>
            </ul>
        </div>
    </div>
</x-custom-card>
