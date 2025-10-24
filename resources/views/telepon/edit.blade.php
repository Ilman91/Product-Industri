@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data</div>

                <div class="card-body">
                    <form action="{{ route('telepon.update', $telepon->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nomor</label>
                            <input type="text" class="form-control" name="nomor" value="{{ $telepon->nomor }}">
                        </div>
                        @error('nomor')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="mb-3">
                            <label class="form-label">Nama Pengguna</label>
                            <select class="form-select" name="id_pengguna">
                                @foreach ($penggunas as $pengguna)
                                <option value="{{ $pengguna->id }}" {{ $pengguna->id == $telepon->id_pengguna ? 'selected' : '' }}>
                                    {{ $pengguna->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('telepon.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
