@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h1>Edit Artist</h1>
    <form action="{{ route('artists.update', $artist->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $artist->name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Country</label>
            <input type="text" name="country" class="form-control" value="{{ $artist->country }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update Artist</button>
    </form>
</div>
@endsection
