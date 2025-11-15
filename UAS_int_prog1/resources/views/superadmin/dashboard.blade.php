<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super - SoundScout</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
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
        header {
            background-color: #1DB954; /* Warna hijau */
            padding: 20px;
            width: 100%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
        header h1 {
            margin: 0;
            font-size: 36px;
        }
        .search-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 0;
            width: 100%;
        }
        .search-container input[type="text"] {
            width: 70%;
            padding: 10px;
            font-size: 16px;
            border: none;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        .search-container button {
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background-color: #1DB954; /* Warna hijau */
            border: none;
            border-radius: 50px;
            margin-left: 10px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }
        .search-container button:hover {
            background-color: #14833b; /* Warna hijau gelap */
            transform: scale(1.05);
        }
        .section {
            margin: 20px 0;
            width: 100%;
        }
        .section h2 {
            font-size: 24px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }
        .card-grid {
            display: flex; /* Menggunakan flexbox untuk menampilkan kartu */
            flex-direction: row; /* Mengatur agar kartu ditampilkan dalam satu baris */
            flex-wrap: wrap; /* Membungkus kartu jika tidak muat dalam satu baris */
            justify-content: center; /* Menyelaraskan kartu di tengah */
            gap: 20px; /* Jarak antar kartu */
            width: 100%;
        }
        .card {
            border-radius: 10px; /* Sudut melengkung */
            color: white; /* Warna teks */
            padding: 20px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 150px; /* Ukuran lebar kotak */
            height: 150px; /* Ukuran tinggi kotak */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 5px solid #fff; /* Garis batas putih */
            background-size: cover; /* Mengatur gambar agar memenuhi kotak */
            background-position: center; /* Mengatur posisi gambar di tengah */
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        .card span {
            border: 2px solid white; /* Garis batas putih */
            border-radius: 10px; /* Sudut melengkung */
            padding: 5px 10px; /* Padding untuk memberikan ruang di sekitar teks */
            background-color: rgba(0, 0 , 0, 0.5); /* Latar belakang semi-transparan untuk kontras */
            color: white; /* Warna teks */
            font-weight: bold; /* Membuat teks lebih tebal */
        }
        .navbar {
            background-color: #d4f4d2;
        }

        .navbar a.navbar-brand {
            color: black; /* White text for navbar brand */
        }

        .navbar .nav-link {
            color: black; /* White text for nav links */
        }

        .navbar .nav-link:hover {
            color: #d4d4d4; /* Light gray color when hovering over nav links */
        }

        .navbar .dropdown-menu {
            background-color: #1DB954; /* Match the navbar background color */
        }

        .navbar .dropdown-item {
            color: white; /* White text for dropdown items */
        }

        .navbar .dropdown-item:hover {
            background-color: #14833b; /* Darker green for hover effect */
            color: white; /* Keep the text white on hover */
        }

        
    </style>

</head>
<body>
<nav class="navbar navbar-expand-lg" style="background-color: #d4f4d2;">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">SoundScout</a>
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
                        <li><a class="dropdown-item disabled" aria-disabled="true" href="#">Levelmu: Super</a></li>
                        <li><a class="dropdown-item" href="/superadmin/tambah">Tambah Lagu</a></li>
                        <li><a class="dropdown-item" href="{{ route('superadmin.users.index') }}">Atur User</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('superadmin.about') }}">About us?</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" id="Logout">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<form action="/logout" method="post" id="logout">
    @csrf
</form>
    <div class="search-container">
        <input type="text" id="searchInput" placeholder="Cari lagu, artis, genre...">
        <button onclick="search()">Cari</button>
    </div>
    <?php
    // Koneksi ke database
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "music_library";
    $conn = new mysqli($host, $user, $password, $dbname);
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    // Fetch genre
    $genres_result = $conn->query("SELECT * FROM genres");
    ?>
    <div class="section">
        <h2>Genre Populer</h2>
        <div class="card-grid">
            <?php
            if ($genres_result->num_rows > 0) {
                while ($genre = $genres_result->fetch_assoc()) {
                    echo "<a href='genre/{$genre['id']}' class='card' style='background-image: url(/images/genre.png);'>
                        <span>{$genre['name']}</span>
                    </a>";
                } 
            } else {
                echo "<p>Tidak ada data genre.</p>";
            }
            ?>
        </div>
    </div>
    <?php
    // Fetch artis
    $artists_result = $conn->query("SELECT * FROM artists");
    ?>
    <div class="section">
        <h2>Artis Terkenal</h2>
        <div class="card-grid">
            <?php
            if ($artists_result->num_rows > 0) {
                while ($artist = $artists_result->fetch_assoc()) {
                    echo "<a href='artist/{$artist['id']}' class='card' style='background-image: url(/images/artis.png);'>
                        <span>{$artist['name']}</span>
                    </a>";
                }
            } else {
                echo "<p>Tidak ada data artis.</p>";
            }
            ?>
        </div>
    </div>
    <?php
    $conn->close();
    ?>
    <script>
        function search() {
            const query = document.getElementById("searchInput").value.trim();
            if (query) {
                window.location.href = `search?q=${encodeURIComponent(query)}`;
            } else {
                alert("Masukkan kata kunci untuk mencari!");
            }
        }

        var logout=document.getElementById('Logout')
        logout.addEventListener('click',function(){
            document.getElementById('logout').submit()
        }
    )
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
<footer id="page-footer">
    <!-- <div class="col-md-12 text-center column-center">
        <div class="logininfo">
        "You are logged in as {{auth()->user()->level}}"
        </div>
    </div> -->

<div class="container">
    <h2>Superadmin Dashboard</h2>
    <p>Welcome, {{ Auth::user()->level }}! You are logged in as a Superadmin.</p>
</div>


</footer>
</body>
</html> 