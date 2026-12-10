<?php
session_start();

// Jika belum login, tendang kembali ke halaman login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #eaf6ff;
        }
        .card {
            max-width: 380px;
            width: 100%;
            padding: 36px 32px;
            text-align: center;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .card h1 { margin: 0 0 12px; font-size: 22px; }
        .card p { color: #9fb8c9; margin-bottom: 26px; }
        .card strong { color: #00d2ff; }
        a.logout {
            display: inline-block;
            padding: 11px 24px;
            border-radius: 10px;
            background: linear-gradient(90deg, #3a7bd5, #00d2ff);
            color: #04121a;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>✅ Login Berhasil</h1>
        <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION["nama"]); ?></strong>!</p>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</body>
</html>
