@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h1>Artworks</h1>
    <a href="{{ route('artists.create') }}" class="btn btn-primary mb-3">Add Artist</a>


    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Artist</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($artworks as $artwork)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $artwork->title }}</td>
                <td>{{ $artwork->artist->name ?? 'Unknown' }}</td>
                <td>${{ $artwork->price }}</td>
                <td>
                    <a href="{{ route('artworks.edit', $artwork->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('artworks.destroy', $artwork->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this artwork?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
