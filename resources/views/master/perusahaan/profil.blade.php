<x-admin-layout>
<div class="container py-5">
    <!-- style moved to style.bundle.css -->


    @include('master.perusahaan.partials._content')

</div>

@push('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
{{-- Summernote CSS --}}
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('js')
{{-- Summernote JS --}}
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
    $(function() {
        // Initialize Summernote when an edit form is visible
        if ($('#summernote-tentang').length) {
            $('#summernote-tentang').summernote({
                placeholder: 'Tuliskan tentang perusahaan...',
                tabsize: 2,
                height: 180,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'table']],
                    ['view', ['codeview']],
                ]
            });
        }
        if ($('#summernote-visi').length) {
            $('#summernote-visi').summernote({
                placeholder: 'Tuliskan visi perusahaan...',
                tabsize: 2,
                height: 120,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'table']],
                    ['view', ['codeview']],
                ]
            });
        }
        if ($('#summernote-misi').length) {
            $('#summernote-misi').summernote({
                placeholder: 'Tuliskan misi perusahaan...',
                tabsize: 2,
                height: 120,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'table']],
                    ['view', ['codeview']],
                ]
            });
        }
    });
</script>
@endpush
</x-admin-layout>
