<?php

namespace App\Models\General;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Profile extends ModelExtend
{
    use HasFactory, Notifiable;

    protected $table = 'mm_profiles';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'negara',
        'provinsi',
        'kota',
        'alamat',
        'kota_domisili',
        'alamat_domisili',
        'tanggal_lahir',
        'jenis_kelamin',
        'email',
        'no_ktp',
        'no_hp',
        'g_users_id',
        'link_gambar'
    ];

    public $label = [
        'nama_depan'       => 'Nama Depan',
        'nama_belakang'    => 'Nama Belakang',
        'negara'         => 'Negara',
        'provinsi'         => 'Provinsi',
        'kota'             => 'Kota',
        'alamat'           => 'Alamat',
        'kota_domisili'    => 'Kota Domisili',
        'alamat_domisili'  => 'Alamat Domisili',
        'tanggal_lahir'    => 'Tanggal Lahir',
        'jenis_kelamin'    => 'Jenis Kelamin',
        'email'            => 'Email',
        'no_ktp'           => 'Nomor KTP',
        'no_hp'            => 'Nomor HP',
        'g_users_id'       => 'ID Pengguna',
        'link_gambar'       => 'Gambar Upload'
    ];
}
