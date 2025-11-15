<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #121212;
            color: white;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .navbar {
            background-color: #d4f4d2; /* Warna hijau muda */
        }

        .navbar-brand, .navbar-nav .nav-link {
            color: black !important;
        }

        .navbar-nav .nav-link:hover {
            color: #45a049 !important; /* Warna hover hijau lebih gelap */
        }

        .dropdown-menu {
            background-color: #d4f4d2; /* Hijau muda */
            border-radius: 5px;
            border: none;
        }

        .dropdown-item {
            color: black !important;
        }

        .dropdown-item:hover {
            background-color: #c3e6c3; /* Hijau hover */
        }

        .btn-primary {
            background-color: #4caf50; /* Tombol hijau */
            border: none;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .song-item {
            margin-bottom: 30px;
        }

        iframe {
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
    </style>
    <title>{{ $genre->name }} - SoundScout</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/user/dashboard">SoundScout</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item disabled" aria-disabled="true" href="#">Level mu: User</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('user.about') }}">About us?</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true" href="#" id="#">Genre</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>{{ $genre->name }}</h1>
        <h2>Lagu-lagu dalam Genre Ini</h2>
        <div class="row">
            @forelse ($genre->songs as $song)
                <div class="col-md-6 col-lg-4 song-item">
                    <h5>{{ $song->title }}</h5>
                    <iframe width="100%" height="200" src="{{ ($song->youtube) ? $song->youtube->youtube_url : '' }}" frameborder="0" allowfullscreen></iframe>
                </div>
            @empty
                <div class="col-12">
                    <p>Tidak ada lagu untuk genre ini.</p>
                </div>
            @endforelse
        </div>
        <a href="{{ url('user/dashboard') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
