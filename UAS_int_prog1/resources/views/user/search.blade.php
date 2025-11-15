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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            text-align: center;
        }

        /* Navbar styling */
        .navbar {
            background-color: #d4f0c1; /* Latar belakang navbar hijau muda */
            border-bottom: 2px solid #ecf0f1; /* Menambahkan border bawah untuk pemisah */
            width: 100%; /* Memastikan navbar memanjang penuh */
            padding: 0; /* Menghapus padding tambahan */
        }

        .navbar-brand {
            color: black !important; /* Warna teks navbar hitam */
        }

        .navbar-nav .nav-link {
            color: black !important; /* Warna link navbar hitam */
        }

        .navbar-nav .nav-link:hover {
            color: #f39c12 !important; /* Warna hover lebih cerah */
        }

        /* Dropdown styling */
        .dropdown-menu {
            background-color: #d4f0c1; /* Latar belakang dropdown sesuai dengan navbar */
            border-radius: 5px;
        }

        .dropdown-item {
            color: black !important; /* Warna teks dropdown hitam */
        }

        .dropdown-item:hover {
            background-color: #f39c12; /* Warna hover lebih cerah */
        }

        /* Kontainer untuk konten utama */
        .content-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            width: 100%;
            max-width: 1200px;
        }

        /* Styling untuk lagu dan iframe */
        .song-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        iframe {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
            width: 420px;
            height: 315px;
            margin-right: 20px;
        }

        /* Kontainer untuk setiap lagu */
        .song-container {
            display: inline-block;
            margin: 10px;
            text-align: center;
        }

        /* Tombol primary */
        .btn-primary {
            background-color: #4CAF50;
            border: none;
        }

        .btn-primary:hover {
            background-color: #f8a14d;
        }

        /* Menampilkan daftar lagu */
        .song-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
    </style>
    <title>SoundScout</title>
</head>
<body>
    <!-- Navbar -->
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
                        <a class="nav-link disabled" aria-disabled="true" href="#">Search</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten utama -->
    <div class="content-container">
        <div class="song-list">
            @forelse ($daftarlagu as $song)
                <div class="song-container">
                    <p class="song-title">{{ $song->title }}</p>
                    <iframe src="{{$song->youtube_url}}" allowfullscreen></iframe>
                </div>
            @empty
                <p>Tidak ada lagu untuk artis ini.</p>
            @endforelse
        </div>
        <a href="{{ url('user/dashboard') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        var logout = document.getElementById('Logout');
        logout.addEventListener('click', function() {
            document.getElementById('logout').submit();
        });
    </script>
</body>
</html>
