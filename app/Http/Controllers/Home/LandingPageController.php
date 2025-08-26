<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Menampilkan halaman utama (landing page).
     */
    public function index(): View
    {
        $logoPath = asset('assets/media/logo-partner/logopdsnew.png');
        $jobs = [
            [
                'title' => 'Product Designer',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoPath,
                'location' => 'Kota Surabaya',
                'applicants' => 21,
                'type' => 'Kontrak',
                'education' => 'S1',
                'deadline' => '30 November 2024'
            ],
            [
                'title' => 'Frontend Developer',
                'company' => 'PT Teknologi Maju',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta',
                'applicants' => 15,
                'type' => 'Tetap',
                'education' => 'S1/D3',
                'deadline' => '15 Desember 2024'
            ],
            [
                'title' => 'Backend Engineer',
                'company' => 'Startup Cepat Kilat',
                'logo' => $logoPath,
                'location' => 'Kota Bandung',
                'applicants' => 35,
                'type' => 'Remote',
                'education' => 'S1',
                'deadline' => '25 Desember 2024'
            ],
            [
                'title' => 'Digital Marketing Specialist',
                'company' => 'Agensi Iklan Kreatif',
                'logo' => $logoPath,
                'location' => 'Kota Yogyakarta',
                'applicants' => 18,
                'type' => 'Magang',
                'education' => 'Mahasiswa',
                'deadline' => '10 Januari 2025'
            ],
            [
                'title' => 'Data Analyst',
                'company' => 'Bank Nasional Indonesia',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta Pusat',
                'applicants' => 42,
                'type' => 'Tetap',
                'education' => 'S1/S2',
                'deadline' => '31 Januari 2025'
            ],
            [
                'title' => 'Human Resources (HR) Manager',
                'company' => 'Manufaktur Jaya Abadi',
                'logo' => $logoPath,
                'location' => 'Kabupaten Sidoarjo',
                'applicants' => 12,
                'type' => 'Tetap',
                'education' => 'S1 Psikologi',
                'deadline' => '05 Februari 2025'
            ],
            [
                'title' => 'Mobile Developer (Android/iOS)',
                'company' => 'Game Studio Nusantara',
                'logo' => $logoPath,
                'location' => 'Kota Malang',
                'applicants' => 29,
                'type' => 'Kontrak',
                'education' => 'D3/S1',
                'deadline' => '28 Februari 2025'
            ],
            [
                'title' => 'Content Writer',
                'company' => 'Media Portal Berita',
                'logo' => $logoPath,
                'location' => 'Remote',
                'applicants' => 50,
                'type' => 'Paruh Waktu',
                'education' => 'Semua Jurusan',
                'deadline' => '15 Maret 2025'
            ],
            [
                'title' => 'DevOps Engineer',
                'company' => 'Cloud Services Indonesia',
                'logo' => $logoPath,
                'location' => 'Kota Tangerang',
                'applicants' => 25,
                'type' => 'Tetap',
                'education' => 'S1 Teknik Informatika',
                'deadline' => '20 Maret 2025'
            ],
            [
                'title' => 'Sales Executive',
                'company' => 'Distributor Otomotif Nasional',
                'logo' => $logoPath,
                'location' => 'Kota Semarang',
                'applicants' => 8,
                'type' => 'Tetap',
                'education' => 'SMA/SMK',
                'deadline' => '30 Maret 2025'
            ],
             [
                'title' => 'UI/UX Researcher',
                'company' => 'Fintech Inovasi',
                'logo' => $logoPath,
                'location' => 'Kota Jakarta Selatan',
                'applicants' => 19,
                'type' => 'Kontrak',
                'education' => 'S1 DKV/Psikologi',
                'deadline' => '12 April 2025'
            ],
            [
                'title' => 'Network Administrator',
                'company' => 'Provider Internet Cepat',
                'logo' => $logoPath,
                'location' => 'Kota Medan',
                'applicants' => 11,
                'type' => 'Tetap',
                'education' => 'D3 Jaringan',
                'deadline' => '25 April 2025'
            ],
            [
                'title' => 'Accountant',
                'company' => 'Kantor Akuntan Publik Terpercaya',
                'logo' => $logoPath,
                'location' => 'Kota Surabaya',
                'applicants' => 22,
                'type' => 'Tetap',
                'education' => 'S1 Akuntansi',
                'deadline' => '30 April 2025'
            ],
            [
                'title' => 'Graphic Designer',
                'company' => 'Percetakan Modern',
                'logo' => $logoPath,
                'location' => 'Kota Depok',
                'applicants' => 31,
                'type' => 'Paruh Waktu',
                'education' => 'SMK/D3',
                'deadline' => '05 Mei 2025'
            ],
            [
                'title' => 'Quality Assurance (QA) Tester',
                'company' => 'Software House Agile',
                'logo' => $logoPath,
                'location' => 'Kota Yogyakarta',
                'applicants' => 17,
                'type' => 'Kontrak',
                'education' => 'S1/D3',
                'deadline' => '15 Mei 2025'
            ],
            [
                'title' => 'Project Manager',
                'company' => 'Konstruksi Bangun Persada',
                'logo' => $logoPath,
                'location' => 'Kota Makassar',
                'applicants' => 9,
                'type' => 'Tetap',
                'education' => 'S1 Teknik Sipil',
                'deadline' => '28 Mei 2025'
            ],
            [
                'title' => 'Customer Service Representative',
                'company' => 'E-commerce Terbesar',
                'logo' => $logoPath,
                'location' => 'Remote',
                'applicants' => 60,
                'type' => 'Kontrak',
                'education' => 'SMA/SMK',
                'deadline' => '10 Juni 2025'
            ],
            [
                'title' => 'IT Support Specialist',
                'company' => 'Rumah Sakit Harapan Sehat',
                'logo' => $logoPath,
                'location' => 'Kota Palembang',
                'applicants' => 14,
                'type' => 'Tetap',
                'education' => 'D3/S1 TI',
                'deadline' => '20 Juni 2025'
            ],
            [
                'title' => 'Social Media Manager',
                'company' => 'Brand Fashion Lokal',
                'logo' => $logoPath,
                'location' => 'Kota Bandung',
                'applicants' => 28,
                'type' => 'Tetap',
                'education' => 'S1 Komunikasi',
                'deadline' => '30 Juni 2025'
            ],
            [
                'title' => 'Fullstack Developer',
                'company' => 'Solusi Digital Mandiri',
                'logo' => $logoPath,
                'location' => 'Kota Surabaya',
                'applicants' => 33,
                'type' => 'Remote',
                'education' => 'S1',
                'deadline' => '15 Juli 2025'
            ]
        ];

        // Mengarahkan ke view yang baru di dalam folder home
        return view('home.landing-page', ['jobs' => $jobs]);
    }
}
