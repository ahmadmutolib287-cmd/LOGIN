<?php
session_start();

// ========== Koneksi Database ==========
$host = getenv("DB_HOST") ?: "localhost";
$db   = "simulasi_login";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Query AMAN menggunakan prepared statement (mencegah SQL Injection)
    $stmt = $conn->prepare("SELECT id, nama, npm FROM users WHERE nama = ? AND npm = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();
        $_SESSION["user_id"] = $data["id"];
        $_SESSION["nama"] = $data["nama"];
        header("Location: welcome.php");
        exit();
    } else {
        $error = "Username atau password salah.";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi Keamanan Login</title>
    <style>
        :root {
            --bg1: #0f2027;
            --bg2: #203a43;
            --bg3: #2c5364;
            --accent: #00d2ff;
            --accent2: #3a7bd5;
            --card-bg: rgba(255, 255, 255, 0.06);
            --text: #eaf6ff;
            --muted: #9fb8c9;
            --error: #ff6b6b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, var(--bg1), var(--bg2), var(--bg3));
            color: var(--text);
        }
        .badge {
            position: absolute;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            padding: 6px 18px;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-radius: 999px;
            background: rgba(0, 210, 255, 0.12);
            border: 1px solid rgba(0, 210, 255, 0.4);
            color: var(--accent);
        }
        .card {
            width: 100%;
            max-width: 380px;
            padding: 36px 32px;
            border-radius: 18px;
            background: var(--card-bg);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .card h1 {
            margin: 0 0 4px;
            font-size: 22px;
            text-align: center;
        }
        .card p.subtitle {
            margin: 0 0 28px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }
        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            color: var(--muted);
        }
        .field input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(0, 0, 0, 0.25);
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 210, 255, 0.15);
        }
        button {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--accent2), var(--accent));
            color: #04121a;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: opacity .2s;
        }
        button:hover { opacity: .9; }
        .error {
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.4);
            color: var(--error);
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            text-align: center;
        }
        .footer-note {
            margin-top: 22px;
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="badge">Simulasi SQL Injection</div>

    <div class="card">
        <h1>Selamat Datang</h1>
        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="field">
                <label>Username (Nama)</label>
                <input type="text" name="username" placeholder="Masukkan nama" required>
            </div>

            <div class="field">
                <label>Password (NPM)</label>
                <input type="password" name="password" placeholder="Masukkan NPM" required>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <p class="footer-note">
            Halaman ini merupakan simulasi pengujian keamanan login<br>
            (query dilindungi dengan prepared statement, aman dari SQL Injection)
        </p>
    </div>
</body>
</html>
