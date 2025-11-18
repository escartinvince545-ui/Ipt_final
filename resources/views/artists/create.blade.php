@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h1>Add Artist</h1>
    <form action="{{ route('artists.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Country</label>
            <input type="text" name="country" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Add Artist</button>
    </form>
</div>
@endsection
