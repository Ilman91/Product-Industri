<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::all();
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksi = Transaksi::all();
        $barangs = Barang::all();
        $pembelis = Pembeli::all();
        return view('transaksi.create', compact('transaksi', 'barangs', 'pembelis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jumlah'            => 'required|integer|min:1',
            'total_harga'       => 'required|integer|min:0',
            'id_barang'         => 'required|exists:barangs,id',
            'id_pembeli'        => 'required|exists:pembelis,id',
        ],
        [
            'tanggal_transaksi.required'   => 'Tanggal transaksi wajib diisi',
            'jumlah.required'            => 'Jumlah wajib diisi',
            'total_harga.required'       => 'Total harga wajib diisi',
            'id_barang.required'         => 'Barang wajib dipilih',
            'id_pembeli.required'        => 'Pembeli wajib dipilih',
        ]);

        $transaksi = new Transaksi;
        $transaksi->tanggal_transaksi = $request->tanggal_transaksi;
        $transaksi->jumlah = $request->jumlah;
        $transaksi->total_harga = $request->total_harga;
        $transaksi->id_barang = $request->id_barang;
        $transaksi->id_pembeli = $request->id_pembeli;
        $transaksi->save();

        session()->flash('success', 'Transaksi berhasil ditambahkan.');
        return redirect()->route('transaksi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $barangs = Barang::all();
        $pembelis = Pembeli::all();
        return view('transaksi.edit', compact('transaksi', 'barangs', 'pembelis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jumlah'            => 'required|integer|min:1',
            'total_harga'       => 'required|integer|min:0',
            'id_barang'         => 'required|exists:barangs,id',
            'id_pembeli'        => 'required|exists:pembelis,id',
        ],
        [
            'tanggal_transaksi.required'   => 'Tanggal transaksi wajib diisi',
            'jumlah.required'            => 'Jumlah wajib diisi',
            'total_harga.required'       => 'Total harga wajib diisi',
            'id_barang.required'         => 'Barang wajib dipilih',
            'id_pembeli.required'        => 'Pembeli wajib dipilih',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->tanggal_transaksi = $request->tanggal_transaksi;
        $transaksi->jumlah = $request->jumlah;
        $transaksi->total_harga = $request->total_harga;
        $transaksi->id_barang = $request->id_barang;
        $transaksi->id_pembeli = $request->id_pembeli;
        $transaksi->save();

        session()->flash('success', 'Transaksi berhasil ditambahkan.');
        return redirect()->route('transaksi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        session()->flash('success', 'Transaksi berhasil dihapus.');
        return redirect()->route('transaksi.index');
    }
}
