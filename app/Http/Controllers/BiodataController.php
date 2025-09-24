<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function tampil()
    {
        $biodata = Biodata::all();
        return view('halaman-biodata', compact('biodata'));
    }
}
