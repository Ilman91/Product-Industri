<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penggunas = Pengguna::all();
        return view('pengguna.index', compact('penggunas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('pengguna.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            ['name' => 'required|string|max:255'],
            ['name.required' => 'Nama tidak boleh kosong']
        );

        $penggunas       = new Pengguna;
        $penggunas->name = $request->name;
        $penggunas->save();

        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('pengguna.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengguna $pengguna)
    {
        $pengguna = Pengguna::findOrFail($pengguna->id);
        return view('pengguna.show', compact('pengguna'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengguna $pengguna)
    {
        $pengguna = Pengguna::findOrFail($pengguna->id);
        return view('pengguna.edit', compact('pengguna'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate(
            ['name' => 'required|string|max:255'],
            ['name.required' => 'Nama tidak boleh kosong']
        );
        $pengguna->name = $request->name;
        $pengguna->save();

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('pengguna.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengguna $pengguna)
    {
        $pengguna = Pengguna::findOrFail($pengguna->id);
        $pengguna->delete();

        session()->flash('success', 'Data berhasil dihapus');
        return redirect()->route('pengguna.index');
    }
}
