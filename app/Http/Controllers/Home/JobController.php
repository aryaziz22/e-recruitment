<?php

namespace App\Http\Controllers\Home;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class JobController extends Controller
{
    /**
     * Display a listing of the jobs.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Get all dummy job data and convert to a collection for easier filtering
        $allJobs = new Collection($this->getJobData());

        // --- START: Filtering Logic ---
        $filteredJobs = $allJobs->when($request->filled('perusahaan'), function ($collection) use ($request) {
            return $collection->where('company', $request->perusahaan);
        })->when($request->filled('bidang_pekerjaan'), function ($collection) use ($request) {
            return $collection->where('title', $request->bidang_pekerjaan);
        })->when($request->filled('lokasi'), function ($collection) use ($request) {
            return $collection->where('location', $request->lokasi);
        })->when($request->filled('jenjang_pendidikan'), function ($collection) use ($request) {
            return $collection->where('education', $request->jenjang_pendidikan);
        })->when($request->filled('kontrak_kerja'), function ($collection) use ($request) {
            return $collection->where('type', $request->kontrak_kerja);
        })->values(); // Reset keys after filtering
        // --- END: Filtering Logic ---

        // --- START: Pagination Logic ---
        $perPage = 5; // Set the number of items per page
        $currentPage = Paginator::resolveCurrentPage('page'); // Get the current page from the request
        
        // Slice the collection to get the items for the current page
        $currentPageItems = $filteredJobs->slice(($currentPage - 1) * $perPage, $perPage);

        // Create a paginator instance
        $jobs = new LengthAwarePaginator(
            $currentPageItems,
            $filteredJobs->count(),
            $perPage,
            $currentPage,
            // Set options for the paginator
            ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );
        // --- END: Pagination Logic ---

        // Determine the active job based on the filtered list
        $activeJob = null;
        if ($jobs->isNotEmpty()) {
            $activeJobId = $request->query('id');
            // Find the active job from the entire filtered list (not just the current page)
            $activeJob = $filteredJobs->firstWhere('id', $activeJobId);

            // If no active job is found via ID, default to the first job on the current page
            if (!$activeJob) {
                $activeJob = $jobs->first();
            }
        }
        
        // Prepare data for filter dropdowns by getting unique values from the original full list
        $allJobData = $this->getJobData(); 
        $filters = [
            'companies' => array_unique(array_column($allJobData, 'company')),
            'jobFields' => array_unique(array_column($allJobData, 'title')),
            'locations' => array_unique(array_column($allJobData, 'location')),
            'educations' => array_unique(array_column($allJobData, 'education')),
            'types' => array_unique(array_column($allJobData, 'type')),
        ];

        // Return the view and pass the paginated jobs, the active job data, and filter options
        return view('home.lowongan', compact('jobs', 'activeJob', 'filters'));
    }


    /**
     * Returns a static array of dummy job data.
     * (This private method remains unchanged)
     * @return array
     */
    private function getJobData(): array
    {
        $logoPath = asset('assets/media/logo-partner/logopdsnew.png'); // Example path, adjust if needed
        
        // --- Dummy job data array is unchanged ---
        $jobs = [
            // JOB 1
            [
                'id' => 1,
                'title' => 'Product Designer',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoPath,
                'location' => 'Kota Surabaya',
                'applicants' => 21,
                'type' => 'Kontrak',
                'education' => 'S1',
                'deadline' => '30 November 2025',
                'company_profile' => 'PT Pelindo Daya Sejahtera (PDS) adalah anak perusahaan dari PT Pelabuhan Indonesia (Persero) yang bergerak di bidang jasa tenaga kerja. Didirikan pada tahun 2014, PDS menyediakan solusi sumber daya manusia yang komprehensif, termasuk assessment, rekrutmen, pelatihan, dan jasa alih daya untuk mendukung operasional industri kepelabuhanan dan logistik di seluruh Indonesia.',
                'details' => [
                    'education' => ['level' => 'S1', 'major' => 'Desain Komunikasi Visual, Desain Produk', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Portofolio Desain', 'Ijazah', 'Transkrip Nilai', 'KTP'],
                    'dates' => ['duration' => '1 Tahun Kontrak', 'closing' => '30 November 2025', 'announcement' => '15 Desember 2025'],
                    'description' => 'Menciptakan pengalaman pengguna yang luar biasa, mulai dari riset pengguna, membuat wireframe dan prototipe, hingga menghasilkan desain UI yang final.',
                    'benefits' => ['Gaji Kompetitif', 'Asuransi Kesehatan', 'Tunjangan Transportasi', 'Lingkungan Kerja Kolaboratif'],
                    'qualifications' => ['Pengalaman minimal 2 tahun sebagai Product Designer atau UI/UX Designer.', 'Mahir menggunakan Figma, Sketch, atau Adobe XD.', 'Memiliki portofolio yang kuat.', 'Pemahaman mendalam tentang prinsip User-Centered Design.']
                ]
            ],
            // JOB 2
            [
                'id' => 2,
                'title' => 'Frontend Developer',
                'company' => 'PT Teknologi Maju',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta',
                'applicants' => 15,
                'type' => 'Tetap',
                'education' => 'S1/D3',
                'deadline' => '15 Desember 2025',
                'company_profile' => 'PT Teknologi Maju adalah perusahaan inovatif yang berfokus pada pengembangan perangkat lunak untuk industri enterprise. Kami memberikan solusi canggih berbasis teknologi cloud dan AI untuk meningkatkan efisiensi dan produktivitas bisnis klien kami di berbagai sektor.',
                'details' => [
                    'education' => ['level' => 'S1/D3', 'major' => 'Teknik Informatika, Sistem Informasi', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Portofolio Proyek (GitHub/GitLab)', 'Ijazah', 'Transkrip Nilai'],
                    'dates' => ['duration' => 'Permanen', 'closing' => '15 Desember 2025', 'announcement' => '30 Desember 2025'],
                    'description' => 'Mengembangkan antarmuka pengguna (UI) yang responsif dan interaktif untuk aplikasi web kami menggunakan teknologi web modern.',
                    'benefits' => ['Gaji & Bonus Tahunan', 'Asuransi Kesehatan Penuh', 'Cuti Tahunan 15 hari', 'Jam Kerja Fleksibel'],
                    'qualifications' => ['Menguasai HTML, CSS, dan JavaScript (ES6+).', 'Berpengalaman dengan framework seperti React, Vue, atau Angular.', 'Memahami state management library (Redux, Vuex).', 'Berpengalaman dengan Git.']
                ]
            ],
            // JOB 3
            [
                'id' => 3,
                'title' => 'Backend Engineer',
                'company' => 'Startup Cepat Kilat',
                'logo' => $logoPath,
                'location' => 'Kota Bandung',
                'applicants' => 35,
                'type' => 'Remote',
                'education' => 'S1',
                'deadline' => '25 Desember 2025',
                'company_profile' => 'Startup Cepat Kilat adalah platform e-commerce yang berkembang pesat dengan misi untuk menghubungkan UMKM lokal dengan pasar yang lebih luas. Kami membangun teknologi yang mempermudah proses jual beli secara online dengan fokus pada kecepatan dan keandalan.',
                'details' => [
                    'education' => ['level' => 'S1', 'major' => 'Ilmu Komputer atau setara', 'gpa' => '3.20'],
                    'documents' => ['CV', 'Link GitHub/Portfolio', 'Sertifikat (jika ada)'],
                    'dates' => ['duration' => 'Permanen (Remote)', 'closing' => '25 Desember 2025', 'announcement' => '10 Januari 2026'],
                    'description' => 'Membangun dan memelihara sisi server dari aplikasi kami, termasuk desain API, manajemen database, dan memastikan skalabilitas sistem.',
                    'benefits' => ['Opsi Saham (ESOP)', 'Asuransi', 'Tunjangan Remote Work', 'Budget untuk Pengembangan Diri'],
                    'qualifications' => ['Pengalaman kuat dalam Node.js, Python (Django/Flask), atau Go.', 'Berpengalaman merancang RESTful API.', 'Menguasai database SQL (PostgreSQL, MySQL) dan NoSQL (MongoDB, Redis).', 'Memahami arsitektur microservices.']
                ]
            ],
            // JOB 4
            [
                'id' => 4,
                'title' => 'Digital Marketing Specialist',
                'company' => 'Agensi Iklan Kreatif',
                'logo' => $logoPath,
                'location' => 'Kota Yogyakarta',
                'applicants' => 18,
                'type' => 'Magang',
                'education' => 'Mahasiswa',
                'deadline' => '10 Januari 2026',
                'company_profile' => 'Agensi Iklan Kreatif adalah butik agensi yang berfokus pada kampanye digital yang berdampak. Kami membantu brand untuk bercerita dan terhubung dengan audiens mereka melalui strategi yang inovatif dan berbasis data.',
                'details' => [
                    'education' => ['level' => 'Mahasiswa Aktif (Min. Semester 5)', 'major' => 'Komunikasi, Marketing, Jurnalistik', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Portofolio Campaign', 'Surat Keterangan Mahasiswa Aktif'],
                    'dates' => ['duration' => '3-6 Bulan', 'closing' => '10 Januari 2026', 'announcement' => '20 Januari 2026'],
                    'description' => 'Membantu tim marketing dalam merencanakan, mengeksekusi, dan mengoptimalkan campaign digital di berbagai platform (Google Ads, Facebook Ads, Instagram, TikTok).',
                    'benefits' => ['Uang Saku Bulanan', 'Sertifikat Magang', 'Pengalaman Kerja Nyata', 'Kesempatan menjadi Karyawan Tetap'],
                    'qualifications' => ['Memiliki minat tinggi di dunia digital marketing.', 'Aktif dan memahami tren media sosial.', 'Memiliki kemampuan copywriting yang menarik.', 'Mampu belajar dengan cepat dan proaktif.']
                ]
            ],
            // JOB 5
            [
                'id' => 5,
                'title' => 'Data Analyst',
                'company' => 'Bank Nasional Indonesia',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta Pusat',
                'applicants' => 42,
                'type' => 'Tetap',
                'education' => 'S1/S2',
                'deadline' => '31 Januari 2026',
                'company_profile' => 'Bank Nasional Indonesia adalah salah satu lembaga keuangan terbesar di negeri ini, dengan sejarah panjang dalam melayani kebutuhan perbankan masyarakat dan korporasi. Kami berkomitmen pada inovasi digital untuk memberikan layanan terbaik.',
                'details' => [
                    'education' => ['level' => 'S1/S2', 'major' => 'Statistika, Matematika, Ilmu Komputer', 'gpa' => '3.25'],
                    'documents' => ['CV', 'Ijazah', 'Transkrip Nilai', 'Sertifikasi terkait (jika ada)'],
                    'dates' => ['duration' => 'Permanen', 'closing' => '31 Januari 2026', 'announcement' => '15 Februari 2026'],
                    'description' => 'Menganalisis data dalam jumlah besar untuk menemukan tren, membuat model prediktif, dan memberikan wawasan bisnis yang dapat ditindaklanjuti.',
                    'benefits' => ['Paket Gaji dan Tunjangan Kompetitif', 'Dana Pensiun', 'Asuransi Jiwa dan Kesehatan', 'Program Pelatihan Profesional'],
                    'qualifications' => ['Keterampilan analisis dan statistik yang kuat.', 'Menguasai SQL.', 'Berpengalaman dengan Python (Pandas, NumPy) atau R.', 'Berpengalaman dengan tools visualisasi data seperti Tableau atau Power BI.']
                ]
            ],
            // JOB 6
            [
                'id' => 6,
                'title' => 'Human Resources (HR) Staff',
                'company' => 'Manufaktur Sejahtera',
                'logo' => $logoPath,
                'location' => 'Kota Tangerang',
                'applicants' => 25,
                'type' => 'Tetap',
                'education' => 'S1',
                'deadline' => '28 Februari 2026',
                'company_profile' => 'Manufaktur Sejahtera adalah perusahaan yang bergerak di bidang produksi komponen otomotif berkualitas tinggi. Dengan pengalaman lebih dari 20 tahun, kami menjadi pemasok terpercaya bagi brand-brand ternama di Indonesia.',
                'details' => [
                    'education' => ['level' => 'S1', 'major' => 'Psikologi, Manajemen SDM, Hukum', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Ijazah', 'Transkrip Nilai', 'KTP', 'Surat Lamaran'],
                    'dates' => ['duration' => 'Permanen', 'closing' => '28 Februari 2026', 'announcement' => '15 Maret 2026'],
                    'description' => 'Bertanggung jawab atas seluruh siklus proses HR, mulai dari rekrutmen, administrasi kepegawaian, penggajian, hingga pengembangan karyawan.',
                    'benefits' => ['Gaji Pokok', 'Tunjangan Makan & Transport', 'BPJS Kesehatan & Ketenagakerjaan', 'Bonus Kinerja'],
                    'qualifications' => ['Memahami Undang-Undang Ketenagakerjaan.', 'Pengalaman minimal 1 tahun di bidang HR.', 'Teliti, jujur, dan memiliki kemampuan komunikasi yang baik.', 'Mampu mengoperasikan Microsoft Office.']
                ]
            ],
            // JOB 7
            [
                'id' => 7,
                'title' => 'Customer Service Officer',
                'company' => 'Layanan Prima Express',
                'logo' => $logoPath,
                'location' => 'Kota Semarang',
                'applicants' => 31,
                'type' => 'Kontrak',
                'education' => 'D3',
                'deadline' => '10 Maret 2026',
                'company_profile' => 'Layanan Prima Express adalah perusahaan logistik dan kurir yang melayani pengiriman paket ke seluruh nusantara. Kami mengutamakan kecepatan, keamanan, dan kepuasan pelanggan dalam setiap layanan kami.',
                'details' => [
                    'education' => ['level' => 'D3/S1', 'major' => 'Semua Jurusan', 'gpa' => '2.75'],
                    'documents' => ['CV', 'Ijazah Terakhir', 'KTP', 'Foto Diri'],
                    'dates' => ['duration' => '1 Tahun Kontrak', 'closing' => '10 Maret 2026', 'announcement' => '25 Maret 2026'],
                    'description' => 'Melayani pertanyaan, keluhan, dan memberikan informasi kepada pelanggan melalui telepon, email, dan media sosial. Memastikan setiap pelanggan mendapatkan solusi terbaik.',
                    'benefits' => ['Gaji UMK', 'Insentif Kinerja', 'Asuransi', 'Pelatihan Komunikasi'],
                    'qualifications' => ['Sabar dan memiliki orientasi pelayanan.', 'Mampu berkomunikasi dengan jelas dan ramah.', 'Bersedia bekerja dalam sistem shift.', 'Dapat mengetik dengan cepat.']
                ]
            ],
            // JOB 8
            [
                'id' => 8,
                'title' => 'Content Creator',
                'company' => 'Media Digital Kreatif',
                'logo' => $logoPath,
                'location' => 'Kota Bali',
                'applicants' => 45,
                'type' => 'Remote',
                'education' => 'D3',
                'deadline' => '30 Maret 2026',
                'company_profile' => 'Media Digital Kreatif adalah agensi konten yang berbasis di Bali. Kami membantu bisnis di sektor pariwisata dan F&B untuk membangun kehadiran online mereka melalui konten visual yang menarik dan otentik.',
                'details' => [
                    'education' => ['level' => 'D3/S1', 'major' => 'DKV, Jurnalistik, Komunikasi', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Portofolio Konten (Video/Grafis/Tulisan)', 'Link Media Sosial'],
                    'dates' => ['duration' => 'Proyek/Freelance', 'closing' => '30 Maret 2026', 'announcement' => '10 April 2026'],
                    'description' => 'Menciptakan konten yang menarik untuk platform media sosial (Instagram, TikTok, YouTube), termasuk ideasi, produksi (video & foto), dan copywriting.',
                    'benefits' => ['Honor per Konten', 'Jam Kerja Fleksibel', 'Kesempatan Bekerja dari Mana Saja', 'Lingkungan Kreatif'],
                    'qualifications' => ['Kreatif dan mengikuti tren media sosial.', 'Menguasai software editing video (e.g., CapCut, Premiere Pro) dan desain grafis (e.g., Canva, Photoshop).', 'Memiliki kemampuan storytelling yang baik.', 'Percaya diri di depan kamera adalah nilai plus.']
                ]
            ],
            // JOB 9
            [
                'id' => 9,
                'title' => 'Mobile Developer (Android/iOS)',
                'company' => 'Aplikasi Inovatif Solusi',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta',
                'applicants' => 28,
                'type' => 'Tetap',
                'education' => 'S1',
                'deadline' => '15 April 2026',
                'company_profile' => 'Aplikasi Inovatif Solusi adalah sebuah tech startup yang membangun aplikasi mobile untuk mempermudah kehidupan sehari-hari, mulai dari produktivitas hingga gaya hidup.',
                'details' => [
                    'education' => ['level' => 'S1', 'major' => 'Teknik Informatika, Ilmu Komputer', 'gpa' => '3.00'],
                    'documents' => ['CV', 'Portofolio Aplikasi di Play Store/App Store', 'Link GitHub'],
                    'dates' => ['duration' => 'Permanen', 'closing' => '15 April 2026', 'announcement' => '30 April 2026'],
                    'description' => 'Merancang, membangun, dan memelihara aplikasi mobile native untuk platform Android (Kotlin/Java) atau iOS (Swift). Bekerja sama dengan tim produk dan UI/UX.',
                    'benefits' => ['Gaji Kompetitif', 'Remote-Friendly Policy', 'MacBook Pro', 'Tunjangan Kesehatan'],
                    'qualifications' => ['Pengalaman dalam pengembangan aplikasi mobile native.', 'Menguasai Kotlin/Java (untuk Android) atau Swift (untuk iOS).', 'Memahami konsep API integration.', 'Memiliki setidaknya satu aplikasi yang pernah dipublikasikan.']
                ]
            ],
            // JOB 10
            [
                'id' => 10,
                'title' => 'Accountant',
                'company' => 'Konsultan Finansial Handal',
                'logo' => $logoPath,
                'location' => 'Kota Surabaya',
                'applicants' => 12,
                'type' => 'Magang',
                'education' => 'Mahasiswa',
                'deadline' => '30 April 2026',
                'company_profile' => 'Konsultan Finansial Handal adalah firma akuntansi publik yang menyediakan jasa audit, perpajakan, dan konsultasi keuangan bagi berbagai jenis usaha, dari UMKM hingga korporasi.',
                'details' => [
                    'education' => ['level' => 'Mahasiswa Akuntansi (Min. Semester 6)', 'major' => 'Akuntansi', 'gpa' => '3.25'],
                    'documents' => ['CV', 'Transkrip Nilai Terbaru', 'Surat Pengantar dari Universitas'],
                    'dates' => ['duration' => '3 Bulan', 'closing' => '30 April 2026', 'announcement' => '15 Mei 2026'],
                    'description' => 'Membantu akuntan senior dalam proses pembukuan, rekonsiliasi bank, persiapan laporan keuangan, dan administrasi perpajakan klien.',
                    'benefits' => ['Uang Saku', 'Pengalaman di Kantor Akuntan Publik', 'Sertifikat Magang', 'Ilmu Praktis Perpajakan'],
                    'qualifications' => ['Memahami dasar-dasar akuntansi dan siklus akuntansi.', 'Teliti dan menyukai pekerjaan dengan angka.', 'Mampu mengoperasikan Microsoft Excel.', 'Memiliki kemauan belajar yang tinggi.']
                ]
            ],
        ];

        return $jobs;
    }
}