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

        .dropdown-menu {
            background-color: #1DB954;
        }

        .dropdown-item {
            color: white !important;
        }

        .dropdown-item:hover {
            background-color: #f8a14d;
        }

        h1, h2 {
            margin-top: 20px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #f8a14d;
            color: #fff;
        }

        iframe {
            margin: 10px;
            border-radius: 8px;
            max-width: 420px;
            max-height: 315px;
        }

        .container {
            padding: 20px;
            background-color: #222;
            border-radius: 8px;
            margin-top: 30px;
            color: white;
        }

        .no-songs {
            color: #888;
            font-style: italic;
        }

        .btn-container {
            margin-top: 20px;
        }

        /* Wrapper untuk mengatur scroll horizontal dan menempatkan konten di tengah */
        .songs-wrapper {
            display: flex; /* Membuat konten menjadi horizontal */
            gap: 20px; /* Jarak antar lagu */
            overflow-x: auto; /* Mengaktifkan scroll horizontal */
            justify-content: center; /* Menempatkan konten di tengah */
            padding: 20px 0;
            scrollbar-width: thin; /* Ukuran scrollbar untuk browser modern */
            scrollbar-color: #1DB954 #222; /* Warna scrollbar */
        }

        /* Gaya untuk scrollbar di browser berbasis Webkit (Chrome, Edge, Safari) */
        .songs-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .songs-wrapper::-webkit-scrollbar-track {
            background: #222; /* Warna latar belakang scrollbar */
        }

        .songs-wrapper::-webkit-scrollbar-thumb {
            background-color: #1DB954; /* Warna scrollbar */
            border-radius: 10px;
        }

        /* Gaya untuk setiap lagu */
        .song {
            flex: 0 0 auto; /* Mencegah elemen mengecil/membesar otomatis */
            width: 300px; /* Lebar tiap kotak lagu */
            text-align: center;
            background-color: #222; /* Warna latar belakang kotak */
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
            color: white;
        }

        .song:hover {
            transform: scale(1.05); /* Animasi saat hover */
        }

        .song iframe {
            width: 100%; /* Sesuaikan lebar dengan kotak */
            height: 180px; /* Tinggi video */
            border-radius: 8px;
            margin-top: 10px;
        }

        .song-actions {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .song-actions button,
        .song-actions a {
            font-size: 14px;
        }

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin/dashboard">SoundScout</a>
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
                            Admin Menu
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item disabled" aria-disabled="true" href="">Levelmu: Admin</a></li>
                            <li><a class="dropdown-item" href="/admin/tambah">Tambah Lagu</a></li>
                            <li><a class="dropdown-item" href="#"></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.about') }}">About us?</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true" href="#">Artist</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
    <h1>{{ $artist->name }}</h1>
    <h2>Lagu-lagu oleh Artis Ini:</h2>

    <div class="songs-wrapper">
        @forelse ($artist->songs as $song)
            <div class="song">
                <p>{{ $song->title }}</p>
                <iframe src="{{ ($song->youtube) ? $song->youtube->youtube_url : '' }}" frameborder="0" allowfullscreen></iframe>

                <div class="song-actions">
                    <form action="{{ route('admin.hapus', $song->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus lagu ini?')">
                            Hapus
                        </button>
                    </form>
                    <a href="{{ url('/admin/edit/' . $song->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                </div>
            </div>
        @empty
            <p class="no-songs">Tidak ada lagu untuk artis ini.</p>
        @endforelse
    </div>

    <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary mt-3">Kembali</a>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
