<?php
session_start();

// Halaman ini hanya untuk yang sudah login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$nama = $_SESSION["nama"];

// Inisial (maks. 2 huruf) untuk avatar
$kata = preg_split('/\s+/', trim($nama));
$inisial = "";
foreach (array_slice($kata, 0, 2) as $k) {
    $inisial .= function_exists("mb_substr") ? mb_substr($k, 0, 1, "UTF-8") : substr($k, 0, 1);
}
$inisial = function_exists("mb_strtoupper") ? mb_strtoupper($inisial, "UTF-8") : strtoupper($inisial);

// Sapaan awal dari server (waktu WIB); JavaScript akan menyesuaikan dengan jam perangkat
date_default_timezone_set("Asia/Jakarta");
$jam = (int) date("G");
if ($jam < 11)      $sapaan = "Selamat pagi";
elseif ($jam < 15)  $sapaan = "Selamat siang";
elseif ($jam < 18)  $sapaan = "Selamat sore";
else                $sapaan = "Selamat malam";

$detik = 5; // lama tampil sebelum otomatis ke dashboard
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang</title>
    <noscript><meta http-equiv="refresh" content="<?php echo $detik; ?>;url=dashboard.php"></noscript>
    <style>
        :root {
            --bg1: #0f2027;
            --bg2: #203a43;
            --bg3: #2c5364;
            --accent: #00d2ff;
            --accent2: #3a7bd5;
            --text: #eaf6ff;
            --muted: #9fb8c9;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            overflow: hidden;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, var(--bg1), var(--bg2), var(--bg3));
            color: var(--text);
        }

        /* Cahaya latar yang melayang pelan */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: .35;
            pointer-events: none;
            animation: drift 14s ease-in-out infinite alternate;
        }
        .orb.o1 { width: 340px; height: 340px; background: var(--accent);  top: -90px;  left: -80px; }
        .orb.o2 { width: 300px; height: 300px; background: var(--accent2); bottom: -80px; right: -60px; animation-delay: -6s; }
        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(40px, 30px) scale(1.12); }
        }

        .card {
            position: relative;
            width: 100%;
            max-width: 420px;
            padding: 44px 32px 32px;
            text-align: center;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
            animation: rise .7s cubic-bezier(.2, .8, .2, 1) both;
        }
        @keyframes rise {
            from { opacity: 0; transform: translateY(24px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }

        /* Avatar dengan cincin berdenyut */
        .avatar {
            position: relative;
            width: 96px;
            height: 96px;
            margin: 0 auto 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #04121a;
            background: linear-gradient(135deg, var(--accent2), var(--accent));
            box-shadow: 0 10px 30px rgba(0, 210, 255, .35);
            animation: pop .6s .15s cubic-bezier(.3, 1.6, .5, 1) both;
        }
        .avatar::before, .avatar::after {
            content: "";
            position: absolute;
            inset: -2px;
            border-radius: 50%;
            border: 2px solid var(--accent);
            opacity: 0;
            animation: ring 2.4s ease-out infinite;
        }
        .avatar::after { animation-delay: 1.2s; }
        @keyframes pop  { from { transform: scale(.3); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes ring { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(1.7); opacity: 0; } }

        /* Centang kecil di pojok avatar */
        .check {
            position: absolute;
            right: -4px;
            bottom: -4px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #12b886;
            border: 3px solid #1a3a46;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }
        .check svg { width: 16px; height: 16px; }
        .check path {
            fill: none;
            stroke: #fff;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 24;
            stroke-dashoffset: 24;
            animation: draw .5s .7s ease forwards;
        }
        @keyframes draw { to { stroke-dashoffset: 0; } }

        .fade { opacity: 0; animation: up .6s ease forwards; }
        .d1 { animation-delay: .35s; }
        .d2 { animation-delay: .5s; }
        .d3 { animation-delay: .7s; }
        .d4 { animation-delay: .9s; }
        @keyframes up {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: none; }
        }

        .greet { margin: 0; font-size: 14px; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); }
        .name  { margin: 6px 0 10px; font-size: 28px; line-height: 1.25; word-break: break-word; }
        .msg   { margin: 0 0 26px; font-size: 14px; color: var(--muted); line-height: 1.6; }

        /* Tiga info singkat */
        .chips { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 28px; }
        .chip {
            padding: 7px 14px;
            font-size: 12px;
            border-radius: 999px;
            background: rgba(0, 210, 255, .1);
            border: 1px solid rgba(0, 210, 255, .3);
            color: var(--text);
        }
        .chip b { color: var(--accent); font-weight: 600; }

        .btn {
            display: block;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--accent2), var(--accent));
            color: #04121a;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: transform .15s, opacity .2s;
        }
        .btn:hover { opacity: .92; transform: translateY(-1px); }

        .progress {
            height: 4px;
            margin-top: 22px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .1);
            overflow: hidden;
        }
        .progress span {
            display: block;
            height: 100%;
            width: 0;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent2), var(--accent));
            animation: fill <?php echo $detik; ?>s linear .9s forwards;
        }
        @keyframes fill { to { width: 100%; } }
        .hint { margin: 10px 0 0; font-size: 12px; color: var(--muted); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-delay: 0s !important; animation-iteration-count: 1 !important; }
            .fade, .card, .avatar { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="orb o1"></div>
    <div class="orb o2"></div>

    <main class="card">
        <div class="avatar" aria-hidden="true">
            <?php echo htmlspecialchars($inisial); ?>
            <span class="check">
                <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </span>
        </div>

        <p class="greet fade d1" id="sapaan"><?php echo htmlspecialchars($sapaan); ?></p>
        <h1 class="name fade d2"><?php echo htmlspecialchars($nama); ?></h1>
        <p class="msg fade d3">Login berhasil. Senang melihat Anda kembali, kami siapkan halaman Anda sebentar lagi.</p>

        <div class="chips fade d3">
            <span class="chip"><b>Status</b> Terverifikasi</span>
            <span class="chip" id="tanggal"><b>Hari ini</b> <?php echo date("d-m-Y"); ?></span>
        </div>

        <div class="fade d4">
            <a class="btn" href="dashboard.php">Lanjut ke Dashboard</a>
            <div class="progress" aria-hidden="true"><span></span></div>
            <p class="hint">Otomatis lanjut dalam <span id="hitung"><?php echo $detik; ?></span> detik</p>
        </div>
    </main>

    <script>
        // Sapaan & tanggal mengikuti jam perangkat pengguna
        (function () {
            var now = new Date(), h = now.getHours();
            var s = h < 11 ? "Selamat pagi" : h < 15 ? "Selamat siang" : h < 18 ? "Selamat sore" : "Selamat malam";
            document.getElementById("sapaan").textContent = s;
            try {
                var t = now.toLocaleDateString("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
                document.getElementById("tanggal").innerHTML = "<b>Hari ini</b> " + t;
            } catch (e) {}
        })();

        // Hitung mundur lalu pindah ke dashboard
        (function () {
            var sisa = <?php echo (int) $detik; ?>, el = document.getElementById("hitung");
            var timer = setInterval(function () {
                sisa--;
                el.textContent = Math.max(sisa, 0);
                if (sisa <= 0) {
                    clearInterval(timer);
                    window.location.href = "dashboard.php";
                }
            }, 1000);
        })();
    </script>
</body>
</html>
