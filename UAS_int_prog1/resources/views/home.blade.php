<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Pencarian Lagu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color:  #BFAF3B;/* Mengubah background menjadi hijau */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Mengatur tinggi untuk memusatkan logo */
        }
        .logo img {
            width: 300px; /* Ukuran logo yang lebih besar */
        }
    </style>
    <script>
        // Mengatur waktu tunggu sebelum pengalihan
        setTimeout(function() {
            window.location.href = "{{ route('login') }}"; 
        }, 2000); // 1000 ms = 1 detik
    </script>
</head>
<body>
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Pencarian Lagu">
    </div>
</body>
</html>