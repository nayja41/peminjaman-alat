<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Reset dan font */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #67b26f, #4ca2cd);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Box login */
        .box {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Input dan button */
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #1e4bb8;
        }

        /* Pesan */
        .error {
            color: #e53935;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            color: #43a047;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Link */
          label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }
        .box p {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .box a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .box a:hover {
            text-decoration: underline;
        }

        @media (max-width: 450px) {
            .box {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    {{-- pesan sukses --}}
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    {{-- pesan error --}}
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>

    <p>
        Belum punya akun?
        <a href="/register">Daftar sebagai peminjam</a>
    </p>
</div>

</body>
</html>