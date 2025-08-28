@props(['activeJob' => null])

{{-- Kolom Kanan (Detail Lowongan) --}}
<div class="w-full flex-1">
    @if ($activeJob)
        <x-lowongan.job-detail-card :job="$activeJob" />
    @else
        <x-lowongan.select-job-prompt />
    @endif
</div>