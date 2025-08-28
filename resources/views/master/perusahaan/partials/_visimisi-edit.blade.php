<x-custom-card :title="'Tambah Visi & Misi'" :collapsible="false">
    <form method="POST" action="{{ route('master.perusahaan.profil.update') }}">
        @csrf
        <div class="mb-3">
            <label for="summernote-visi" class="form-label">Visi</label>
            <textarea id="summernote-visi" name="visi" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="summernote-misi" class="form-label">Misi</label>
            <textarea id="summernote-misi" name="misi" class="form-control" rows="4"></textarea>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <x-components-landing.button type="submit" color="primary" size="sm">Simpan</x-components-landing.button>
            <x-components-landing.button type="button" color="secondary" size="sm" onclick="window.location='{{ url()->current() }}'">Batal</x-components-landing.button>
        </div>
    </form>
</x-custom-card>
