@props(['jobs', 'activeJob' => null])

{{-- Kolom Kiri (Daftar Lowongan) - Lebar Tetap 420px --}}
<div class="w-full lg:w-[420px] flex-shrink-0">
    <div> 
        @forelse ($jobs as $job)
            {{-- Tambahkan class margin-top secara kondisional di sini --}}
            <a 
                href="{{ url()->current() . '?' . http_build_query(array_merge(request()->query(), ['id' => $job['id']])) }}"
                class="{{ !$loop->first ? 'mt-5' : '' }} block" 
            >
                <x-lowongan.job-list :job="$job" :isActive="($activeJob && $job['id'] == $activeJob['id'])" />
            </a>
        @empty
            <x-lowongan.no-jobs-found />
        @endforelse
    </div>
    
    {{-- Pagination Sesuai Desain Figma --}}
    @if ($jobs->hasPages())
    <div class="mt-8">
        {{-- Panggil view pagination kustom yang sudah kita buat --}}
        {{ $jobs->links('vendor.pagination.custom-ui') }}
    </div>
    @endif
</div>