<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $bio = Biodata::all();
        return view('biodata.index', compact('bio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('biodata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
        [
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required|string|max:255',
            'agama'         => 'required|string|max:50',
            'alamat'        => 'required|string|max:500',
            'telepon'       => 'required|string|max:15',
            'email'         => 'required|email|max:255|unique:biodatas,email',
        ],
        [
            'nama.required'          => 'Nama wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi',
            'agama.required'         => 'Agama wajib diisi',
            'alamat.required'        => 'Alamat wajib diisi',
            'telepon.required'       => 'Telepon wajib diisi',
            'email.required'         => 'Email wajib diisi',
            'email.unique'           => 'Email sudah terdaftar',
        ]);

        $bio = new Biodata;
        $bio->nama          = $request->nama;
        $bio->jenis_kelamin = $request->jenis_kelamin;
        $bio->tanggal_lahir = $request->tanggal_lahir;
        $bio->tempat_lahir  = $request->tempat_lahir;
        $bio->agama         = $request->agama;
        $bio->alamat        = $request->alamat;
        $bio->telepon       = $request->telepon;
        $bio->email         = $request->email;
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/biodata'), $filename);
            $bio->cover = $filename;
        }
        $bio->save();

        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('biodata.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $bio = Biodata::findOrFail($id);
        return view('biodata.show', compact('bio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bio = Biodata::findOrFail($id);
        return view('biodata.edit', compact('bio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
        [
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir'  => 'required|string|max:255',
            'alamat'        => 'required|string|max:500',
            'telepon'       => 'required|string|max:15',
            'email'         => 'required|email|max:255|unique:biodatas,email',
        ],
        [
            'nama.required'          => 'Nama wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi',
            'agama.required'         => 'Agama wajib diisi',
            'alamat.required'        => 'Alamat wajib diisi',
            'telepon.required'       => 'Telepon wajib diisi',
            'email.required'         => 'Email wajib diisi',
            'email.unique'           => 'Email sudah terdaftar',
        ]);

        $bio = Biodata::findOrFail($id);
        $bio->nama          = $request->nama;
        $bio->jenis_kelamin = $request->jenis_kelamin;
        $bio->tanggal_lahir = $request->tanggal_lahir;
        $bio->tempat_lahir  = $request->tempat_lahir;
        $bio->agama         = $request->agama;
        $bio->alamat        = $request->alamat;
        $bio->telepon       = $request->telepon;
        $bio->email         = $request->email;
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image/biodata'), $filename);
            $bio->cover = $filename;
        }
        $bio->save();

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('biodata.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bio = Biodata::findOrFail($id);

        if ($bio->cover) {
            $filePath = public_path('image/biodata/' . $bio->cover);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        $bio->delete();

        session()->flash('success', 'Data berhasil dihapus');
        return redirect()->route('biodata.index');
    }
}
