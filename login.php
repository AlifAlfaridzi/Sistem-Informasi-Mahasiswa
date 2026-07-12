<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: mahasiswa.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'exit') {
        echo "<script>window.close();</script>";
        echo "<p style='text-align:center;margin-top:50px;font-family:sans-serif;'>Silakan tutup tab ini secara manual.</p>";
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: mahasiswa.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0e0d;
            --paper: #f5f0e8;
            --cream: #ede8dc;
            --accent: #0003cf;
            --accent2: #e67e22;
            --muted: #8a8070;
            --border: #d4cdbf;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--paper);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Background grid pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: 
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.4;
            z-index: 0;
        }

        /* Big decorative text */
        .bg-text {
            position: fixed;
            font-family: 'Syne', sans-serif;
            font-size: clamp(120px, 20vw, 280px);
            font-weight: 800;
            color: transparent;
            -webkit-text-stroke: 1px var(--border);
            letter-spacing: -10px;
            line-height: 1;
            user-select: none;
            z-index: 0;
        }
        .bg-text-top { top: -40px; right: -20px; opacity: 0.5; }
        .bg-text-bottom { bottom: -60px; left: -20px; opacity: 0.3; }

        .login-wrapper {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 0;
            width: min(880px, 96vw);
            box-shadow: 12px 12px 0px var(--ink);
            border: 2px solid var(--ink);
        }

        /* Left panel */
        .left-panel {
            background: var(--ink);
            color: var(--paper);
            padding: 52px 44px;
            width: 320px;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            border: 40px solid rgba(38, 117, 255, 0.2);
            bottom: -60px; right: -60px;
        }

        .app-badge {
            display: inline-block;
            background: var(--accent);
            color: white;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 5px 12px;
            margin-bottom: 28px;
        }

        .app-name {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }

        .app-name span { color: var(--accent); }

        .app-desc {
            font-size: 13px;
            color: rgba(245,240,232,0.5);
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .features-list {
            list-style: none;
            margin-top: auto;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: rgba(232, 241, 245, 0.6);
            padding: 8px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .features-list li::before {
            content: '→';
            color: var(--accent);
            font-weight: 700;
        }

        /* Right panel */
        .right-panel {
            background: var(--paper);
            padding: 52px 44px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 36px;
        }

        .login-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-header p {
            font-size: 13px;
            color: var(--muted);
        }

        .error-box {
            background: #fdf2f2;
            border: 1.5px solid var(--accent);
            border-left: 4px solid var(--accent);
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: var(--accent);
            font-weight: 500;
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0%,100%{transform:translateX(0)}
            25%{transform:translateX(-6px)}
            75%{transform:translateX(6px)}
        }

        .field-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--ink);
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--border);
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--ink);
            background: #fff;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-login {
            flex: 1;
            padding: 14px;
            background: var(--ink);
            color: var(--paper);
            border: 2px solid var(--ink);
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.1s;
        }

        .btn-login:hover {
            background: var(--accent);
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .btn-exit {
            padding: 14px 22px;
            background: transparent;
            color: var(--muted);
            border: 2px solid var(--border);
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-exit:hover {
            border-color: var(--ink);
            color: var(--ink);
        }

        .hint-box {
            margin-top: 24px;
            padding: 12px 16px;
            background: var(--cream);
            border-left: 3px solid var(--accent2);
            font-size: 12px;
            color: var(--muted);
        }

        .hint-box strong { color: var(--ink); }

        @media (max-width: 620px) {
            .login-wrapper { flex-direction: column; }
            .left-panel { width: 100%; padding: 36px 28px; }
            .right-panel { padding: 36px 28px; }
            .app-name { font-size: 28px; }
        }
    </style>
</head>
<body>

<div class="bg-text bg-text-top">DT</div>
<div class="bg-text bg-text-bottom">MH</div>

<div class="login-wrapper">
    <!-- Left Panel -->
    <div class="left-panel">
        <div>
            <div class="app-badge">Sistem Akademik Mahasiswa</div>
            <p class="app-desc">Platform pengelolaan data mahasiswa yang ringan, cepat, dan mudah digunakan tanpa database.</p>
        </div>
        <ul class="features-list">
            <li>Manajemen Data Mahasiswa</li>
            <li>Tambah, Edit & Hapus Data</li>
            <li>Pencarian & Filter Data</li>
            <li>Tanpa Database, Berbasis Session</li>
        </ul>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="login-header">
            <h2>Selamat Datang</h2>
        </div>

        <?php if ($error): ?>
            <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="off">
            </div>
            <div class="field-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password">
            </div>
            <div class="btn-group">
                <button type="submit" name="action" value="login" class="btn-login">→ Login</button>
                <button type="submit" name="action" value="exit" class="btn-exit">Exit</button>
            </div>
        </form>

    </div>
</div>

</body>
</html>
