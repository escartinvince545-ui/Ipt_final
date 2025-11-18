<!DOCTYPE html>
<html>
<head>
    <title>ArtGallery Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">ArtGallery</a>
            <div class="navbar-nav">
                <a class="nav-link text-white" href="{{ route('about') }}">About</a>
                <a class="nav-link text-white" href="{{ route('artists') }}">Artists</a>
                <a class="nav-link text-white" href="{{ route('artworks') }}">Artworks</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
