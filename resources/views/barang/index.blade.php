@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Data Barang</div>

                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"2></button>
                    </div>
                    @endif
                    <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah</a>
                    <table class="table mt-3">
                        <thead>
                            <tr class="table-success">
                                <th scope="col">No</th>
                                <th scope="col">Nama Barang</th>
                                <th scope="col">Merk</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Stok</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $no = 1;
                            @endphp
                            @foreach ($barangs as $data)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $data->nama_barang }}</td>
                                <td>{{ $data->merk }}</td>
                                <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                                <td>{{ number_format($data->stok, 0, ',', '.') }}</td>
                                <td class="d-flex">
                                    <a href="{{ route('barang.show', $data->id) }}" class="btn btn-success ms-1">Tampilkan</a>
                                    <a href="{{ route('barang.edit', $data->id) }}" class="btn btn-warning ms-1">Ubah</a>
                                    <form action="{{ route('barang.destroy', $data->id) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection