<?php

namespace App\Services\General\Setting;

use App\Models\General\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function store(array $request): Profile
    {
        DB::beginTransaction();
        try {
            $uploadPath = 'img/profile';
            // dd($request);
            // Check if update or create
            if (!empty($request['id'])) {
                $profile = Profile::findOrFail($request['id']);

                // Cek apakah ada file gambar baru diupload
                if (!empty($request['link_gambar']) && $request['link_gambar'] instanceof \Illuminate\Http\UploadedFile) {

                    // Hapus gambar lama jika ada
                    if ($profile->link_gambar && file_exists(public_path('img/profile/'.$profile->link_gambar))) {
                        unlink(public_path('img/profile/'.$profile->link_gambar));
                    }

                    // Simpan file baru ke public/img/profile
                    $filename = uniqid() . '.' . $request['link_gambar']->getClientOriginalExtension();
                    $request['link_gambar']->move(public_path($uploadPath), $filename);
                    $request['link_gambar'] = $filename;
                } 
                // Untuk menghapus gambar / reset gambar
                // elseif (!empty($request['link_gambar']) && $profile->link_gambar) {
                //     // Jika field kosong, hapus gambar lama
                //     if (file_exists(public_path($profile->link_gambar))) {
                //         unlink(public_path($profile->link_gambar));
                //     }
                //     $request['link_gambar'] = null;
                // }
                else {
                    // Jangan ubah gambar jika tidak diisi
                    unset($request['link_gambar']);
                }

                $profile->update($request);
            } else {
                // CREATE: Jika ada gambar, simpan dulu
                if (!empty($request['link_gambar']) && $request['link_gambar'] instanceof \Illuminate\Http\UploadedFile) {
                    $filename = uniqid() . '.' . $request['link_gambar']->getClientOriginalExtension();
                    $request['link_gambar']->move(public_path($uploadPath), $filename);
                    $request['link_gambar'] = $filename;
                }
                $profile = Profile::create($request);
            }

            DB::commit();
            return $profile;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request) {
        //
    }

    public function destroy($id) {
        //
    }
}
