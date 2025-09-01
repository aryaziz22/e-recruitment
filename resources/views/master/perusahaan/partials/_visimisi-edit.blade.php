<x-custom-card 
    :title="'Edit Visi & Misi'"
    :collapsible="true"
    collapseId="collapseVisiMisi"
    :collapsed="false"
>
    <form class="custom-card-body" method="POST" action="{{ route('master.perusahaan.profil.update') }}">
        @csrf
        <div class="mb-3">
            <label for="summernote-visi" class="form-label">Visi</label>
            <textarea id="summernote-visi" name="visi" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="summernote-misi" class="form-label">Misi</label>
            <textarea id="summernote-misi" name="misi" class="form-control" rows="4"></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-info px-4" onclick="window.location='{{ url()->current() }}'">Batal</button>
            <button type="submit" class="btn btn-info px-4 text-white">Simpan</button>
        </div>
    </form>
</x-custom-card>
