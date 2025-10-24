@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Data Transaksi</div>

                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"2></button>
                    </div>
                    @endif
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Tambah</a>
                    <table class="table mt-3">
                        <thead>
                            <tr class="table-success">
                                <th scope="col">No</th>
                                <th scope="col">Tanggal Transaksi</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Total Harga</th>
                                <th scope="col">Nama Barang</th>
                                <th scope="col">Nama Pembeli</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $no = 1;
                            @endphp
                            @foreach ($transaksis as $data)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $data->tanggal_transaksi }}</td>
                                <td>{{ $data->jumlah }}</td>
                                <td>{{ $data->total_harga }}</td>
                                <td>{{ $data->barang->nama_barang }}</td>
                                <td>{{ $data->pembeli->nama_pembeli }}</td>
                                <td class="d-flex">
                                    <a href="{{ route('transaksi.show', $data->id) }}" class="btn btn-success ms-1">Tampilkan</a>
                                    <a href="{{ route('transaksi.edit', $data->id) }}" class="btn btn-warning ms-1">Ubah</a>
                                    <form action="{{ route('transaksi.destroy', $data->id) }}" method="POST" class="d-inline ms-1">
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