<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sound Wave</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* Kita gunakan style yang sama dengan login, tapi disesuaikan sedikit */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background: url("{{ asset('assets/images/bg-music.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        body::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); z-index: -1;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 450px; /* Lebih lebar sedikit dari login */
            color: white;
            box-shadow: 0 15px 25px rgba(0,0,0,0.5);
        }

        .register-card h2 { text-align: center; margin-bottom: 30px; letter-spacing: 2px; text-transform: uppercase; }

        .input-group {
            position: relative;
            margin-bottom: 22px;
            padding-top: 22px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 14px;
            font-size: 16px;
            color: #111;
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 4px;
            outline: none;
            background: rgba(255, 255, 255, 0.92);
        }

        .input-group label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 0;
            font-size: 13px;
            font-weight: 600;
            color: #d63384;
            pointer-events: none;
        }

        .input-group input:focus {
            border-color: #d63384;
            box-shadow: 0 0 10px rgba(214, 51, 132, 0.35);
        }

        .input-group input:-webkit-autofill,
        .input-group input:-webkit-autofill:hover,
        .input-group input:-webkit-autofill:focus {
            -webkit-text-fill-color: #111;
            box-shadow: 0 0 0 1000px rgba(255, 255, 255, 0.92) inset;
        }

        .btn-register {
            background: #d63384; color: #fff; border: none;
            padding: 10px 20px; cursor: pointer; border-radius: 5px;
            font-weight: bold; width: 100%; transition: 0.3s; margin-top: 10px;
        }

        .btn-register:hover {
            background: #fff; color: #d63384; box-shadow: 0 0 10px #d63384;
        }

        .links { margin-top: 20px; text-align: center; font-size: 14px; }
        .links a { color: #d63384; text-decoration: none; }
    </style>
</head>
<body>

    <div class="register-card">
        <h2>Join Sound Wave</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="input-group">
                <input type="text" name="name" required value="{{ old('name') }}">
                <label>Nama Lengkap</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" required value="{{ old('email') }}">
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="input-group">
                <input type="password" name="password_confirmation" required>
                <label>Konfirmasi Password</label>
            </div>

            <button type="submit" class="btn-register">DAFTAR SEKARANG</button>

            <div style="text-align: center; margin: 15px 0; font-size: 14px; color: #fff;">ATAU</div>

            <a href="{{ route('google.login') }}" style="display: flex; align-items: center; justify-content: center; background: #fff; color: #444; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; width: 100%; transition: 0.3s; margin-bottom: 10px;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google" style="width: 20px; height: 20px; margin-right: 10px;">
                Daftar dengan Google
            </a>

            <div class="links">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Login disini</a></p>
            </div>
        </form>
    </div>

</body>
</html>
