<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5; /* Warna latar belakang mirip Facebook */
        }
        .login-container {
            max-width: 400px; /* Lebar maksimum kontainer */
            margin: auto; /* Mengatur margin agar kontainer berada di tengah */
            padding: 20px; /* Memberikan padding di dalam kontainer */
            background-color: white; /* Warna latar belakang kontainer */
            border-radius: 8px; /* Sudut membulat */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Bayangan halus */
        }
        .form-control {
            border-radius: 5px; /* Sudut membulat pada kolom input */
        }
        .btn-primary {
            background-color:  #4CAF50; /* Warna emas yang lebih gelap */
            border: none; /* Menghilangkan border */
        }
        .btn-primary:hover {
            background-color:  #4CAF50; /* Warna emas lebih terang saat hover */
        }
        .golden-link {
            color:  #4CAF50; /* Warna emas yang sama dengan tombol */
            text-decoration: none; /* Menghilangkan garis bawah */
        }
        .golden-link:hover {
            color:  #4CAF50; /* Warna emas lebih terang saat hover */
            text-decoration: underline; /* Menambahkan garis bawah saat hover */
        }
    </style>
</head>
<body>
    <div class="login-container mt-5">
        <h2 class="text-center">Login</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        <p class="mt-3 text-center">Belum punya akun? <a href="{{ route('register.submit') }}" class="golden-link">Daftar di sini</a></p>
    </div>
</body>
</html>