<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            ['namakelas' => 'required|string|max:255'],
            ['namakelas.required' => 'Nama kelas tidak boleh kosong']
        );

        $kelas       = new Kelas;
        $kelas->namakelas = $request->namakelas;
        $kelas->save();

        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('kelas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.show', compact('kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            ['namakelas' => 'required|string|max:255'],
            ['namakelas.required' => 'Nama kelas tidak boleh kosong']
        );

        $kelas = Kelas::findOrFail($id);
        $kelas->namakelas = $request->namakelas;
        $kelas->save();

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('kelas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        session()->flash('success', 'Data berhasil dihapus');
        return redirect()->route('kelas.index');
    }
}
