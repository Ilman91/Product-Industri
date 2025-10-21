@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Data Post</div>

                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"2></button>
                    </div>
                    @endif
                    <a href="{{ route('post.create') }}" class="btn btn-primary">Add</a>
                    <table class="table mt-3">
                        <thead>
                            <tr class="table-success">
                                <th scope="col">No</th>
                                <th scope="col">Title</th>
                                <th scope="col">Content</th>
                                <th scope="col">Cover</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $no = 1;
                            @endphp
                            @foreach ($posts as $data)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $data->title }}</td>
                                <td>{{ $data->content }}</td>
                                <td><img src="{{ asset('image/post/' . $data->cover) }}" alt="" width="100"></td>
                                <td>
                                    <a href="{{ route('post.show', $data->id) }}" class="btn btn-info">Show</a>
                                    <a href="{{ route('post.edit', $data->id) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('post.destroy', $data->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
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