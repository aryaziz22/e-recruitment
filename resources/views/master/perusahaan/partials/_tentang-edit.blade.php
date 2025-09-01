<x-custom-card 
    :title="'Edit Tentang Perusahaan'"
    :collapsible="true"
    collapseId="collapseTentang"
    :collapsed="false"
>
    <form class="custom-card-body" method="POST" action="{{ route('master.perusahaan.profil.update') }}">
        @csrf
        <div class="mb-3">
            <label for="summernote-tentang" class="form-label">Tentang Perusahaan</label>
            <textarea id="summernote-tentang" name="tentang" class="form-control" rows="5"></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-info px-4" onclick="window.location='{{ url()->current() }}'">Batal</button>
            <button type="submit" class="btn btn-info px-4 text-white">Simpan</button>
        </div>
    </form>
</x-custom-card>
