@props(['filters'])

{{-- Form Bagian Filter --}}
<form action="{{ url()->current() }}" method="GET">
    <div class="bg-white p-5 rounded-[20px] shadow-[0_0_20px_0_rgba(56,71,109,0.08)] mb-8">
        <div class="flex flex-col md:flex-row items-center gap-[18px]">
            
            {{-- Dropdown Perusahaan --}}
            <div class="relative w-full flex-1">
                <select name="perusahaan" class="w-full h-[45px] p-3 pl-4 pr-10 border border-[#DEDEDE] rounded-[10px] text-sm text-gray-500 focus:ring-[#48A7BA] focus:border-[#48A7BA] appearance-none">
                    <option value="">Perusahaan</option>
                    @foreach($filters['companies'] as $item)
                        <option value="{{ $item }}" {{ request('perusahaan') == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </div>
            </div>

            {{-- Dropdown Bidang Pekerjaan --}}
            <div class="relative w-full flex-1">
                <select name="bidang_pekerjaan" class="w-full h-[45px] p-3 pl-4 pr-10 border border-[#DEDEDE] rounded-[10px] text-sm text-gray-500 focus:ring-[#48A7BA] focus:border-[#48A7BA] appearance-none">
                    <option value="">Bidang Pekerjaan</option>
                    @foreach($filters['jobFields'] as $item)
                        <option value="{{ $item }}" {{ request('bidang_pekerjaan') == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </div>
            </div>

            {{-- Dropdown Lokasi --}}
            <div class="relative w-full flex-1">
                <select name="lokasi" class="w-full h-[45px] p-3 pl-4 pr-10 border border-[#DEDEDE] rounded-[10px] text-sm text-gray-500 focus:ring-[#48A7BA] focus:border-[#48A7BA] appearance-none">
                    <option value="">Lokasi</option>
                     @foreach($filters['locations'] as $item)
                        <option value="{{ $item }}" {{ request('lokasi') == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </div>
            </div>

            {{-- Dropdown Jenjang Pendidikan --}}
            <div class="relative w-full flex-1">
                <select name="jenjang_pendidikan" class="w-full h-[45px] p-3 pl-4 pr-10 border border-[#DEDEDE] rounded-[10px] text-sm text-gray-500 focus:ring-[#48A7BA] focus:border-[#48A7BA] appearance-none">
                    <option value="">Jenjang Pendidikan</option>
                    @foreach($filters['educations'] as $item)
                        <option value="{{ $item }}" {{ request('jenjang_pendidikan') == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </div>
            </div>

            {{-- Dropdown Kontrak Kerja --}}
            <div class="relative w-full flex-1">
                <select name="kontrak_kerja" class="w-full h-[45px] p-3 pl-4 pr-10 border border-[#DEDEDE] rounded-[10px] text-sm text-gray-500 focus:ring-[#48A7BA] focus:border-[#48A7BA] appearance-none">
                    <option value="">Kontrak Kerja</option>
                    @foreach($filters['types'] as $item)
                        <option value="{{ $item }}" {{ request('kontrak_kerja') == $item ? 'selected' : '' }}>{{ $item }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </div>
            </div>
            
            {{-- Tombol Cari --}}
            <button type="submit" class="flex-shrink-0 w-full md:w-[45px] h-[45px] bg-[#48A7BA] text-white rounded-[10px] flex items-center justify-center hover:bg-[#4096a8] transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.76l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
            </button>
        </div>
    </div>
</form>