<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(180deg, #7a5af8 0%, #7ed0f2 100%);
            overflow: hidden;
        }

        .card {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 360px;
            text-align: center;
            position: relative;
        }

        .card::before {
            content: "";
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #7a5af8, #7ed0f2);
            border-radius: 50%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        h2 {
            margin-top: 60px;
            color: #333;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s;
            font-size: 14px;
        }

        input:focus {
            border-color: #7a5af8;
            box-shadow: 0 0 5px rgba(122, 90, 248, 0.5);
        }

        button {
            width: 100%;
            background: linear-gradient(90deg, #7a5af8, #7ed0f2);
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(90deg, #6c4fd4, #6bb6d9);
            transform: translateY(-2px);
        }

        .error-box {
            color: #e74c3c;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .footer {
            margin-top: 15px;
            font-size: 13px;
            color: #777;
        }

        .footer a {
            color: #7a5af8;
            text-decoration: none;
            font-weight: 600;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
        }
    </style>
</head>

<body>
    <div class="card">
        <!-- Logo di atas form -->
        <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="logo">

        <h2>Masuk ke Akun</h2>

        {{-- Tampilkan error --}}
        @if ($errors->any())
            <div class="error-box">
                <ul style="list-style:none; padding:0; margin:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="text" name="nim" placeholder="Masukkan NIM" required>
            <input type="password" name="password" placeholder="Masukkan Password" required>
            <button type="submit">Login</button>
        </form>
    </div>

</body>

</html>
