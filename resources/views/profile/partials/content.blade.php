@php
    // Ambil mode 'edit' dari URL, jika tidak ada, defaultnya null.
    $editMode = request()->query('edit');

    // Definisikan semua bagian profil dalam satu array.
    $sections = [
        'basic-info',
        'experience',
        'education',
        'cv',
        'interest'
    ];
@endphp

<div class="space-y-8">
    {{-- Loop melalui setiap bagian untuk menampilkannya --}}
    @foreach ($sections as $section)

        <div id="{{ $section }}">

            {{-- Tambahkan kondisi khusus untuk bagian CV --}}
            @if ($section === 'cv')

                {{-- Selalu panggil file gabungan untuk CV --}}
                @include("profile.partials.view-edit-cv")

            @else

                {{-- Untuk bagian lain, gunakan logika lama --}}
                @if ($editMode === $section)
                    {{-- Tampilkan partial untuk mode edit --}}
                    @include("profile.partials.edit-{$section}")
                @else
                    {{-- Tampilkan partial untuk mode view --}}
                    @include("profile.partials.view-{$section}")
                @endif

            @endif

        </div>

    @endforeach
</div>


@push('scripts')
    @include('profile.partials.scripts')
@endpush