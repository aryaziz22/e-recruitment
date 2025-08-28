@php $edit = request()->query('edit'); @endphp

@if($edit === 'informasi')
    @include('master.perusahaan.partials._informasi-dasar')
    @include('master.perusahaan.partials._tentang-view')
    @include('master.perusahaan.partials._visimisi-view')
@elseif($edit === 'tentang')
    @include('master.perusahaan.partials._informasi-dasar-view')
    @include('master.perusahaan.partials._tentang-edit')
    @include('master.perusahaan.partials._visimisi-view')
@elseif($edit === 'visimisi')
    @include('master.perusahaan.partials._informasi-dasar-view')
    @include('master.perusahaan.partials._tentang-view')
    @include('master.perusahaan.partials._visimisi-edit')
@else
    @include('master.perusahaan.partials._informasi-dasar-view')
    @include('master.perusahaan.partials._tentang-view')
    @include('master.perusahaan.partials._visimisi-view')
@endif
