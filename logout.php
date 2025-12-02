<?php
session_start();

// Hancurkan semua data session
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Aplikasi Kasir UMKM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logout-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
            text-align: center;
            padding: 40px 30px;
        }

        .logout-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .logout-title {
            font-size: 1.8em;
            color: #333;
            margin-bottom: 15px;
        }

        .logout-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .btn-login {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .logout-footer {
            margin-top: 30px;
            color: #666;
            font-size: 0.9em;
        }

        .countdown {
            font-weight: bold;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <h1 class="logout-title">Anda telah logout</h1>
        <p class="logout-message">
            Terima kasih telah menggunakan Aplikasi Kasir UMKM. 
            Session Anda telah berakhir.
        </p>
        <a href="login.php" class="btn-login">Login Kembali</a>
        <div class="logout-footer">
            Anda akan diarahkan ke halaman login dalam <span id="countdown" class="countdown">5</span> detik
        </div>
    </div>

    <script>
        // Countdown timer untuk redirect otomatis
        let seconds = 5;
        const countdownElement = document.getElementById('countdown');
        
        const countdown = setInterval(() => {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdown);
                window.location.href = 'login.php';
            }
        }, 1000);
    </script>
</body>
</html>