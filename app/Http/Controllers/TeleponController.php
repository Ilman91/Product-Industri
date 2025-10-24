<?php

namespace App\Http\Controllers;

use App\Models\Telepon;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class TeleponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_telepon = Telepon::all();
        return view('telepon.index', compact('data_telepon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penggunas = Pengguna::all();
        return view('telepon.create', compact('penggunas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nomor'       => 'required|string|max:255',
            ],
            [
                'nomor.required'       => 'Nomor tidak boleh kosong',
            ]
        );

        $telepon              = new Telepon;
        $telepon->nomor       = $request->nomor;
        $telepon->id_pengguna = $request->id_pengguna;
        $telepon->save();

        return redirect()->route('telepon.index')->with('success', 'Data Telepon berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Telepon $telepon)
    {
        $telepon = Telepon::findOrFail($telepon->id);
        return view('telepon.show', compact('telepon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Telepon $telepon)
    {
        $telepon = Telepon::findOrFail($telepon->id);
        $penggunas = Pengguna::all();
        return view('telepon.edit', compact('telepon', 'penggunas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Telepon $telepon)
    {
        $request->validate(
            [
                'nomor'       => 'required|string|max:255',
            ],
            [
                'nomor.required'       => 'Nomor tidak boleh kosong',
            ]
        );

        $telepon              = Telepon::findOrFail($telepon->id);
        $telepon->nomor       = $request->nomor;
        $telepon->id_pengguna = $request->id_pengguna;
        $telepon->save();

        return redirect()->route('telepon.index')->with('success', 'Data Telepon berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Telepon $telepon)
    {
        $telepon = Telepon::findOrFail($telepon->id);
        $telepon->delete();

        session()->flash('success', 'Data berhasil dihapus');
        return redirect()->route('telepon.index');
    }
}
