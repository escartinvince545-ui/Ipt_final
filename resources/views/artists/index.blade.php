@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h1>Artists</h1>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Country</th>
            </tr>
        </thead>
        <tbody>
            @foreach($artists as $artist)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $artist->name }}</td>
                <td>{{ $artist->country }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
