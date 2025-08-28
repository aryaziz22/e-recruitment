<x-custom-card :title="'Tambah Tentang Perusahaan'" :collapsible="false">
    <form method="POST" action="{{ route('master.perusahaan.profil.update') }}">
        @csrf
        <div class="mb-3">
            <label for="summernote-tentang" class="form-label">Tentang Perusahaan</label>
            <textarea id="summernote-tentang" name="tentang" class="form-control" rows="5"></textarea>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <x-components-landing.button type="submit" color="primary" size="sm">Simpan</x-components-landing.button>
            <x-components-landing.button type="button" color="secondary" size="sm" onclick="window.location='{{ url()->current() }}'">Batal</x-components-landing.button>
        </div>
    </form>
</x-custom-card>
