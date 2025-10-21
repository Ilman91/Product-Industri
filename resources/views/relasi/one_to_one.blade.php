@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Relasi One To One (Mahasiswa - Wali)</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Nama Wali</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->nim }}</td>
                        <td>{{ $mhs->wali ? $mhs->wali->nama : 'Tidak ada wali' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection