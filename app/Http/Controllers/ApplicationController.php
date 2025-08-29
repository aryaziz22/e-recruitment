<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications.
     */
    public function index()
    {
        // untuk sementara return view kosong
        // nanti bisa diisi logic ambil data dari DB
        return view('applications.index');
    }
}
