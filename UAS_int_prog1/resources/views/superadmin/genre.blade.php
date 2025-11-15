<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #121212; /* Latar belakang hitam */
            color: white;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }

        .navbar {
            background-color: #1DB954;
        }

        .navbar-brand {
            color: #fff !important;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
        }

        .navbar-nav .nav-link:hover {
            color: #f8a14d !important;
        }

        .dropdown-menu {
            background-color: #1DB954;
            border-radius: 5px;
        }

        .dropdown-item {
            color: #fff !important;
        }

        .dropdown-item:hover {
            background-color: #f8a14d;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        
        .card {
            border-radius: 10px;
            color: #1DB954;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 200px;
            height: 250px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 5px solid #fff;
            background-size: cover;
            background-position: center;
        }

        h1, h2 {
            color: white;
            font-size: 32px;
            font-weight: bold;
        }

        .btn-primary, .btn-secondary, .btn-danger {
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #1DB954;
            border: none;
        }

        .btn-primary:hover {
            background-color: #f8a14d;
            color: #fff;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            color: #fff;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
            color: #fff;
        }

        iframe {
            margin-top: 20px;
            border-radius: 8px;
        }

        .song-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .song-actions form {
            margin: 0;
        }

        .song-actions a {
            margin-left: 10px;
        }

        .song-item {
            display: inline-block;
            margin: 15px;
            flex: 1;
        }

        .content-container {
            margin-top: 30px;
        }

        .song-list {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
    </style>
    <title>{{ $genre->name }} - SoundScout</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/superadmin/dashboard">SoundScout</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Super Menu
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item disabled" aria-disabled="true" href="#">Level mu: Super</a></li>
                            <li><a class="dropdown-item" href="/superadmin/tambah">Tambah Lagu</a></li>
                            <li><a class="dropdown-item" href="{{ route('superadmin.users.index') }}">Atur User</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('superadmin.about') }}">About us?</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#">Genre</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <h1>{{ $genre->name }}</h1>

    <div>
        <h2>Lagu-lagu dalam Genre Ini</h2>
        <div class="song-list">
            @forelse ($genre->songs as $song)
                <div class="song-item">
                    <p>{{ $song->title }}</p>
                    <iframe width="420" height="315"
                            src="{{($song->youtube)?$song->youtube->youtube_url:''}}">
                    </iframe>
                </div>
            @empty
                <p>Tidak ada lagu untuk genre ini.</p>
            @endforelse
        </div>
    </div>

    <a href="{{ url('/superadmin/dashboard') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
