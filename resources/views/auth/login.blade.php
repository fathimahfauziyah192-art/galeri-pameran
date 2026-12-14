<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            <h3 style="text-align: center;"> Login </h3>

            <form action="{{ route('login.submit') }}" method="post">
                @csrf
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password"> Password </label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <!-- Button -->
                <div class="button-group">
                    <button type="submit" name="login" class="btn btn-edit"> Login </button>
                    <a href="{{ route('register') }}" class="btn btn-kembali"> Registrasi </a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>