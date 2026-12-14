<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Halaman Registrasi */
        .page-register {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .page-register .container {
            width: 100%;
            max-width: 520px;
            margin: 0;
        }

        .page-register .form-card {
            padding: 40px 45px;
        }
    </style>
</head>

<body class="page-register">

    <div class="container">
        <div class="form-card">
            <h3 style="text-align: center;"> Registrasi </h3>

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <!-- Pesan Validasi -->
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Nama  -->
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" placeholder="Masukkan nama"
                        value="{{ old('name') }}" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" placeholder="Masukkan email"
                        value="{{ old('email') }}" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password"> Password </label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label for="password2"> Konfirmasi Password </label>
                    <input type="password" name="konfirmasi_password" placeholder="Masukkan kembali password" required>
                </div>

                <!-- Button -->
                <div class="button-group">
                    <button type="submit" name="register" class="btn btn-edit"> Registrasi </button>
                    <a href="{{ route('login') }}" class="btn btn-kembali">Login</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>