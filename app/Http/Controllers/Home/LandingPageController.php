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
        // Dummy data for 4 companies with logos in assets/media/logo-partner/
        $logoMap = [
            'PT Pelindo Daya Sejahtera' => asset('assets/media/logo-partner/logopdsnew.png'),
            'PT TEDS' => asset('assets/media/logo-partner/logoteds.png'),
            'PT Pelindo' => asset('assets/media/logo-partner/logopelindo.png'),
            'PT Intan Sejahtera Utama' => asset('assets/media/logo-partner/logoptisu.png'),
        ];

        $jobs = [
            // PT Pelindo Daya Sejahtera (4 jobs)
            [
                'title' => 'Product Designer',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoMap['PT Pelindo Daya Sejahtera'],
                'location' => 'Kota Surabaya',
                'applicants' => 21,
                'type' => 'Kontrak',
                'education' => 'S1',
                'deadline' => '30 November 2024'
            ],
            [
                'title' => 'Backend Engineer',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoMap['PT Pelindo Daya Sejahtera'],
                'location' => 'Kota Surabaya',
                'applicants' => 35,
                'type' => 'Remote',
                'education' => 'S1',
                'deadline' => '25 Desember 2024'
            ],
            [
                'title' => 'Accountant',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoMap['PT Pelindo Daya Sejahtera'],
                'location' => 'Kota Surabaya',
                'applicants' => 22,
                'type' => 'Tetap',
                'education' => 'S1 Akuntansi',
                'deadline' => '30 April 2025'
            ],
            [
                'title' => 'Fullstack Developer',
                'company' => 'PT Pelindo Daya Sejahtera',
                'logo' => $logoMap['PT Pelindo Daya Sejahtera'],
                'location' => 'Kota Surabaya',
                'applicants' => 33,
                'type' => 'Remote',
                'education' => 'S1',
                'deadline' => '15 Juli 2025'
            ],
            // PT TEDS (3 jobs)
            [
                'title' => 'Frontend Developer',
                'company' => 'PT TEDS',
                'logo' => $logoMap['PT TEDS'],
                'location' => 'Kota Jakarta',
                'applicants' => 15,
                'type' => 'Tetap',
                'education' => 'S1/D3',
                'deadline' => '15 Desember 2024'
            ],
            [
                'title' => 'UI/UX Researcher',
                'company' => 'PT TEDS',
                'logo' => $logoMap['PT TEDS'],
                'location' => 'Kota Jakarta Selatan',
                'applicants' => 19,
                'type' => 'Kontrak',
                'education' => 'S1 DKV/Psikologi',
                'deadline' => '12 April 2025'
            ],
            [
                'title' => 'Quality Assurance (QA) Tester',
                'company' => 'PT TEDS',
                'logo' => $logoMap['PT TEDS'],
                'location' => 'Kota Yogyakarta',
                'applicants' => 17,
                'type' => 'Kontrak',
                'education' => 'S1/D3',
                'deadline' => '15 Mei 2025'
            ],
            // PT Pelindo (2 jobs)
            [
                'title' => 'DevOps Engineer',
                'company' => 'PT Pelindo',
                'logo' => $logoMap['PT Pelindo'],
                'location' => 'Kota Tangerang',
                'applicants' => 25,
                'type' => 'Tetap',
                'education' => 'S1 Teknik Informatika',
                'deadline' => '20 Maret 2025'
            ],
            [
                'title' => 'Network Administrator',
                'company' => 'PT Pelindo',
                'logo' => $logoMap['PT Pelindo'],
                'location' => 'Kota Medan',
                'applicants' => 11,
                'type' => 'Tetap',
                'education' => 'D3 Jaringan',
                'deadline' => '25 April 2025'
            ],
            // PT Intan Sejahtera Utama (2 jobs)
            [
                'title' => 'Sales Executive',
                'company' => 'PT Intan Sejahtera Utama',
                'logo' => $logoMap['PT Intan Sejahtera Utama'],
                'location' => 'Kota Semarang',
                'applicants' => 8,
                'type' => 'Tetap',
                'education' => 'SMA/SMK',
                'deadline' => '30 Maret 2025'
            ],
            [
                'title' => 'Graphic Designer',
                'company' => 'PT Intan Sejahtera Utama',
                'logo' => $logoMap['PT Intan Sejahtera Utama'],
                'location' => 'Kota Depok',
                'applicants' => 31,
                'type' => 'Paruh Waktu',
                'education' => 'SMK/D3',
                'deadline' => '05 Mei 2025'
            ],
        ];

        // Mengarahkan ke view yang baru di dalam folder home
        return view('home.landing-page', ['jobs' => $jobs]);
    }
}
