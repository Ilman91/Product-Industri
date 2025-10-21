<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Dosen;

class RelasiController extends Controller
{
    public function oneToOne()
    {
        $mahasiswa = Mahasiswa::with('wali')->get();
        return view('relasi.one_to_one', compact('mahasiswa'));
    }

    public function oneToMany()
    //Ambil dosen beserta mahasiswa bimbingannya
    {
        $dosens = Dosen::with('mahasiswas')->get();
        return view('relasi.one_to_many', compact('dosens'));
    }

    public function manyToMany()
    {
        $mahasiswas = Mahasiswa::with('hobis')->get();
        return view('relasi.many_to_many', compact('mahasiswas'));
    }

    public function eloquent()
    {
        $mahasiswas = Mahasiswa::with('dosen', 'wali', 'hobis')->get();
        return view('relasi.eloquent', compact('mahasiswas'));
    }
}
