<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoundScout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #121212; /* Latar belakang hitam */
            color: white;
            text-align: center;
            min-height: 100vh;
        }

        .navbar {
            background-color: #d4f4d2;
        }

        .navbar-brand, .navbar-nav .nav-link {
            color: black !important;
        }

        .navbar-nav .nav-link:hover {
            color: #f8a14d !important;
        }

        .dropdown-menu {
            background-color: #1DB954;
        }

        .dropdown-item {
            color: #fff !important;
        }

        .dropdown-item:hover {
            background-color: #f8a14d;
        }

        h1, h2 {
            color: #fff;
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

        /* Wrapper untuk scroll horizontal */
        .songs-wrapper {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            padding: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        /* Styling untuk setiap lagu */
        .song {
            width: 300px;
            background-color: #333;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            color: white;
            text-align: center;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .song:hover {
            transform: scale(1.05); /* Hover animation */
        }

        .song iframe {
            width: 100%;
            height: 180px;
            margin-top: 10px;
        }
    </style>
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
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#"></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Super Menu
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item disabled" aria-disabled="true" href="">Levelmu: Super</a></li>
                            <li><a class="dropdown-item" href="/superadmin/tambah">Tambah Lagu</a></li>
                            <li><a class="dropdown-item" href="{{ route('superadmin.users.index') }}">Atur User</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('superadmin.about') }}">About us?</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true" href="#">Artist</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <h1>{{ $artist->name }}</h1>
    <h2>Lagu-lagu oleh Artis Ini:</h2>

    <div class="songs-wrapper">
        @forelse ($artist->songs as $song)
            <div class="song">
                <p>{{ $song->title }}</p>
                <iframe src="{{($song->youtube) ? $song->youtube->youtube_url : ''}}" frameborder="0" allowfullscreen></iframe>

                <div class="song-actions">
                    <form action="{{ route('superadmin.hapus', $song->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus lagu ini?')">
                            Hapus
                        </button>&nbsp;&nbsp;&nbsp;&nbsp;
                    </form>
                    <a href="{{ url('/superadmin/edit/' . $song->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                </div>
            </div>
        @empty
            <p>Tidak ada lagu untuk artis ini.</p>
        @endforelse
    </div>

    <div>
        <a href="{{ url('/superadmin/dashboard') }}" class="btn btn-primary mt-3">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
