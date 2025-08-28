<?php

namespace App\Http\Controllers\Master\Perusahaan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        // Dummy data
        $tentang = '<p>PT Pelindo Daya Sejahtera adalah perusahaan ...</p>';
        $visi = '<ul><li>Menjadi perusahaan terdepan ...</li></ul>';
        $misi = '<ul><li>Meningkatkan layanan ...</li></ul>';
        return view('master.perusahaan.profil', compact('tentang', 'visi', 'misi'));
    }

    public function update(Request $request)
    {
        // Simulasi penyimpanan data (dummy)
        // Anda bisa dump data yang dikirim
        // dd($request->all());
        // Atau flash pesan sukses
    return redirect()->route('master.perusahaan.profil')->with('success', 'Data profil berhasil disimpan (dummy).');
    }
}
