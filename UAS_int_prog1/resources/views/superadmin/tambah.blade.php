<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super - Tambah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Roboto', sans-serif;
        }
        nav {
            background-color: #4CAF50; /* Warna hijau header */
        }
        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }
        .nav-link {
            color: white !important;
        }
        .dropdown-menu {
            background-color: #4CAF50; /* Dropdown warna hijau */
        }
        .dropdown-item {
            color: white !important;
        }
        .dropdown-item:hover {
            background-color: #45a049; /* Hover dropdown */
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        .btn-primary {
            background-color: #4CAF50;
            border: none;
        }
        .btn-primary:hover {
            background-color: #45a049;
        }
        label {
            font-weight: bold;
        }
        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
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
                        <a class="nav-link disabled" aria-disabled="true" href="#">Tambah</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>Tambah Lagu</h2>
        <form action="/superadmin/tambah" method="POST">
            @csrf
            <div class="mb-3">
                <label for="artist">Nama artis</label>
                <select name="artist" id="artist">
                    @foreach($artist as $ar)
                    <option value="{{$ar->id}}">{{$ar->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="genre">Genre</label>
                <select name="genre" id="genre">
                    @foreach($genre as $ge)
                    <option value="{{$ge->id}}">{{$ge->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="judul">Judul lagu</label>
                <input type="text" name="judul" id="judul">
            </div>
            <div class="mb-3">
                <label for="link">Link</label>
                <input type="text" name="link" id="link">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
