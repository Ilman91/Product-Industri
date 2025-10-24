@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Telepon</div>

                <div class="card-body">
                    <form action="{{ route('telepon.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nomor</label>
                            <input type="text" class="form-control" name="nomor">
                            @error('nomor')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3 form-group">
                            <label for="id_pengguna">Nama Pengguna</label>
                            <select name="id_pengguna" class="form-control">
                                @foreach($penggunas as $pengguna)
                                <option value="{{ $pengguna->id }}">{{ $pengguna->name }}</option>
                                @endforeach
                            </select>
                            @error('id_pengguna')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('telepon.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
