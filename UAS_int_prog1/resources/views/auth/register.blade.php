<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5; /* Warna latar belakang mirip Facebook */
        }
        .register-container {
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
    <div class="register-container mt-5">
        <h1 class="text-center">Registrasi</h1>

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

        <form action="{{ route('register.submit') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="0">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Re-type Password:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        <p class="mt-3 text-center">Sudah punya akun? <a href="{{ route('login') }}" class="golden-link">Login di sini</a></p>
    </div>
</body>
</html>