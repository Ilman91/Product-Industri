<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $murid = Murid::all();
        return view('murid.index', compact('murid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        return view('murid.create', compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
        [
            'namalengkap'   => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required|string|max:255',
            'alamat'        => 'required|string|max:500',
            'email'         => 'required|email|max:255',
        ],
        [
            'namalengkap.required'   => 'Nama wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi',
            'alamat.required'        => 'Alamat wajib diisi',
            'email.required'         => 'Email wajib diisi',
        ]);

        $murid = new Murid;
        $murid->namalengkap   = $request->namalengkap;
        $murid->jenis_kelamin = $request->jenis_kelamin;
        $murid->tanggal_lahir = $request->tanggal_lahir;
        $murid->tempat_lahir  = $request->tempat_lahir;
        $murid->agama         = $request->agama;
        $murid->alamat        = $request->alamat;
        $murid->email         = $request->email;
        $murid->id_kelas      = $request->id_kelas;
        $murid->save();

        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('murid.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $murid = Murid::findOrFail($id);
        return view('murid.show', compact('murid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $murid = Murid::findOrFail($id);
        $kelas = Kelas::all();
        return view('murid.edit', compact('murid', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Murid $murid)
    {
        $request->validate(
        [
            'namalengkap'   => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required|string|max:255',
            'alamat'        => 'required|string|max:500',
            'email'         => 'required|email|max:255',
        ],
        [
            'namalengkap.required'   => 'Nama wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi',
            'alamat.required'        => 'Alamat wajib diisi',
            'email.required'         => 'Email wajib diisi',
        ]);

        $murid->namalengkap   = $request->namalengkap;
        $murid->jenis_kelamin = $request->jenis_kelamin;
        $murid->tanggal_lahir = $request->tanggal_lahir;
        $murid->tempat_lahir  = $request->tempat_lahir;
        $murid->agama         = $request->agama;
        $murid->alamat        = $request->alamat;
        $murid->email         = $request->email;
        $murid->id_kelas      = $request->id_kelas;
        $murid->save();

        session()->flash('success', 'Data berhasil diubah');
        return redirect()->route('murid.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $murid = Murid::findOrFail($id);
        $murid->delete();

        session()->flash('success', 'Data berhasil dihapus');
        return redirect()->route('murid.index');
    }
}
