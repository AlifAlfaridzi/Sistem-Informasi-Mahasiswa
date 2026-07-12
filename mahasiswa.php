<?php
session_start();

// Cek login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Inisialisasi data mahasiswa di session jika belum ada
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [
        ['nim' => '2310010294', 'nama' => 'Muhammad Dian Atqia', 'prodi' => 'Teknik Informatika', 'semester' => '6', 'alamat' => 'Jl. Sungai Ulin'],
        ['nim' => '2310010250', 'nama' => 'Ahmad Ervan Habibi', 'prodi' => 'Sistem Informasi', 'semester' => '6', 'alamat' => 'Jl. Sungai Tuan'],
        ['nim' => '2310010168', 'nama' => 'Muhammad Hafidz Anshari', 'prodi' => 'Ilmu Komputer', 'semester' => '7', 'alamat' => 'Jl. Kandangan'],
        ['nim' => '2310010303', 'nama' => 'Muhammad Alif Alfaridzi', 'prodi' => 'Teknik Informatika', 'semester' => '6', 'alamat' => 'Jl. Liang Anggang'],
    ];
}

$pesan = '';
$tipe_pesan = '';

// Proses Tambah Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'tambah') {
        $nim    = trim($_POST['nim'] ?? '');
        $nama   = trim($_POST['nama'] ?? '');
        $prodi  = trim($_POST['prodi'] ?? '');
        $sem    = trim($_POST['semester'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        // Cek duplikat NIM
        $dup = false;
        foreach ($_SESSION['mahasiswa'] as $m) {
            if ($m['nim'] === $nim) { $dup = true; break; }
        }

        if (empty($nim) || empty($nama) || empty($prodi) || empty($sem) || empty($alamat)) {
            $pesan = 'Semua field harus diisi!'; $tipe_pesan = 'error';
        } elseif ($dup) {
            $pesan = 'NIM sudah terdaftar!'; $tipe_pesan = 'error';
        } else {
            $_SESSION['mahasiswa'][] = ['nim'=>$nim,'nama'=>$nama,'prodi'=>$prodi,'semester'=>$sem,'alamat'=>$alamat];
            $pesan = 'Data mahasiswa berhasil ditambahkan!'; $tipe_pesan = 'success';
        }
    }

    if ($_POST['action'] === 'hapus') {
        $nim_hapus = $_POST['nim_hapus'] ?? '';
        $baru = [];
        foreach ($_SESSION['mahasiswa'] as $m) {
            if ($m['nim'] !== $nim_hapus) $baru[] = $m;
        }
        $_SESSION['mahasiswa'] = $baru;
        $pesan = 'Data mahasiswa berhasil dihapus!'; $tipe_pesan = 'success';
    }

    if ($_POST['action'] === 'logout') {
        session_destroy();
        header('Location: login.php');
        exit;
    }
}

// Edit mode
$edit_data = null;
if (isset($_GET['edit'])) {
    $nim_edit = $_GET['edit'];
    foreach ($_SESSION['mahasiswa'] as $m) {
        if ($m['nim'] === $nim_edit) { $edit_data = $m; break; }
    }
}

// Proses Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $nim_lama = $_POST['nim_lama'] ?? '';
    $nim    = trim($_POST['nim'] ?? '');
    $nama   = trim($_POST['nama'] ?? '');
    $prodi  = trim($_POST['prodi'] ?? '');
    $sem    = trim($_POST['semester'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (empty($nim) || empty($nama) || empty($prodi) || empty($sem) || empty($alamat)) {
        $pesan = 'Semua field harus diisi!'; $tipe_pesan = 'error';
        // Restore edit mode
        foreach ($_SESSION['mahasiswa'] as $m) {
            if ($m['nim'] === $nim_lama) { $edit_data = $m; break; }
        }
    } else {
        foreach ($_SESSION['mahasiswa'] as &$m) {
            if ($m['nim'] === $nim_lama) {
                $m = ['nim'=>$nim,'nama'=>$nama,'prodi'=>$prodi,'semester'=>$sem,'alamat'=>$alamat];
                break;
            }
        }
        unset($m);
        $pesan = 'Data mahasiswa berhasil diperbarui!'; $tipe_pesan = 'success';
    }
}

$cari = trim($_GET['cari'] ?? '');
$data_tampil = $_SESSION['mahasiswa'];
if ($cari !== '') {
    $data_tampil = array_filter($data_tampil, function($m) use ($cari) {
        return stripos($m['nim'],$cari)!==false || stripos($m['nama'],$cari)!==false || stripos($m['prodi'],$cari)!==false;
    });
}

$prodi_list = ['Teknik Informatika','Sistem Informasi','Teknik Komputer','Manajemen Informatika','Ilmu Komputer','Teknik Elektro'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0e0d;
            --paper: #f5f0e8;
            --cream: #ede8dc;
            --accent: #0003cf;
            --accent2: #ff7700;
            --green: #27ae60;
            --muted: #8a8070;
            --border: #d4cdbf;
            --white: #ffffff;
            --logout: #ff0000;
            --sidebar-w: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--paper);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            min-height: 100vh;
        }

        /* ===== LAYOUT ===== */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--ink);
            color: var(--paper);
            display: flex;
            flex-direction: column;
            padding: 0;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 32px 28px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-badge {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .brand-name span { color: var(--accent); }

        .sidebar-user {
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .user-label {
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(245,240,232,0.35);
            margin-bottom: 4px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--paper);
        }

        .sidebar-nav {
            padding: 20px 16px;
            flex: 1;
        }

        .nav-label {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(245,240,232,0.25);
            padding: 0 12px;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 0;
            font-size: 13px;
            color: rgba(245,240,232,0.6);
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 2px;
            border-left: 2px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.05);
            color: var(--paper);
            border-left-color: var(--accent);
        }

        .nav-item.active { color: var(--paper); font-weight: 500; }

        .nav-icon { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .btn-logout {
            width: 100%;
            padding: 11px 16px;
            background: transparent;
            border: 1.5px solid rgb(255, 25, 4);
            color: var(--accent);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: var(--logout);
            color: white;
            border-color: var(--logout);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            padding: 36px 40px;
            max-width: calc(100vw - var(--sidebar-w));
        }

        /* Page header */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--border);
        }

        .page-title h1 {
            font-family: 'Syne', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1;
            margin-bottom: 4px;
        }

        .page-title p {
            font-size: 13px;
            color: var(--muted);
        }

        /* Stats bar */
        .stats-row {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            flex: 1;
            background: var(--white);
            border: 1.5px solid var(--border);
            padding: 18px 22px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 3px; height: 100%;
            background: var(--accent);
        }

        .stat-card:nth-child(2)::before { background: var(--accent2); }
        .stat-card:nth-child(3)::before { background: var(--green); }

        .stat-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--ink);
        }

        /* Alert */
        .alert {
            padding: 13px 18px;
            margin-bottom: 24px;
            font-size: 13px;
            font-weight: 500;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: #f0faf5; border-color: var(--green); color: #1a7a45; }
        .alert-error { background: #fdf2f2; border-color: var(--accent); color: var(--accent); }

        /* Form card */
        .form-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            margin-bottom: 32px;
            position: relative;
        }

        .form-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1.5px solid var(--border);
            background: var(--cream);
        }

        .form-card-title {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
        }

        .form-card-body {
            padding: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .field-group { display: flex; flex-direction: column; }
        .field-group.full { grid-column: 1 / -1; }

        label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--ink);
            margin-bottom: 7px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            background: var(--paper);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s, background 0.2s;
            appearance: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--ink);
            background: var(--white);
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%230f0e0d' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }

        textarea { resize: vertical; min-height: 70px; }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .btn-primary {
            padding: 11px 28px;
            background: var(--ink);
            color: var(--paper);
            border: 2px solid var(--ink);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-primary:hover { background: var(--accent); border-color: var(--accent); }

        .btn-secondary {
            padding: 11px 24px;
            background: transparent;
            color: var(--muted);
            border: 2px solid var(--border);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.15s;
        }

        .btn-secondary:hover { border-color: var(--ink); color: var(--ink); }

        /* Table */
        .table-card {
            background: var(--white);
            border: 1.5px solid var(--border);
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1.5px solid var(--border);
            background: var(--cream);
            gap: 16px;
        }

        .table-title {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0;
            border: 1.5px solid var(--border);
            background: var(--white);
            max-width: 260px;
            width: 100%;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 9px 14px;
            font-size: 13px;
            flex: 1;
        }

        .search-box input:focus { border: none; background: transparent; }

        .search-box button {
            padding: 9px 14px;
            background: var(--ink);
            border: none;
            color: var(--paper);
            cursor: pointer;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: var(--ink);
            color: var(--paper);
        }

        thead th {
            padding: 13px 16px;
            text-align: left;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--paper); }

        td {
            padding: 13px 16px;
            vertical-align: middle;
        }

        .nim-badge {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            background: var(--cream);
            padding: 3px 8px;
            border: 1px solid var(--border);
        }

        .prodi-tag {
            font-size: 11px;
            background: var(--paper);
            border: 1px solid var(--border);
            padding: 2px 8px;
            color: var(--muted);
        }

        .sem-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px; height: 26px;
            background: var(--ink);
            color: var(--paper);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
        }

        .td-aksi {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit {
            padding: 6px 14px;
            background: var(--accent2);
            color: white;
            border: none;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .btn-edit:hover { opacity: 0.85; }

        .btn-hapus {
            padding: 6px 14px;
            background: var(--accent);
            color: white;
            border: none;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-hapus:hover { opacity: 0.85; }

        .empty-state {
            text-align: center;
            padding: 52px 24px;
            color: var(--muted);
        }

        .empty-state .icon { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }

        .no-row { text-align: center; font-family: 'Syne', sans-serif; font-size: 11px; color: var(--muted); font-weight: 700; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; max-width: 100vw; padding: 24px 16px; }
            .stats-row { flex-direction: column; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="app-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-badge">Sistem Akademik Mahasiswa</div>
        </div>
        <div class="sidebar-user">
            <div class="user-label">Masuk sebagai</div>
            <div class="user-name">👤 <?= htmlspecialchars($_SESSION['username']) ?></div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <div class="nav-item active">
                <span class="nav-icon">📋</span> Data Mahasiswa
            </div>
            <div class="nav-label">Info</div>
            <div class="nav-item">
                <span class="nav-icon">📊</span> Total: <?= count($_SESSION['mahasiswa']) ?> Mahasiswa
            </div>
        </nav>
        <div class="sidebar-footer">
            <form method="POST">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn-logout">⏻ Logout</button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <!-- Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Data Mahasiswa</h1>
                <p>Kelola data mahasiswa — tambah, edit, dan hapus</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Mahasiswa</div>
                <div class="stat-value"><?= count($_SESSION['mahasiswa']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Program Studi</div>
                <div class="stat-value"><?= count(array_unique(array_column($_SESSION['mahasiswa'], 'prodi'))) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata Semester</div>
                <div class="stat-value"><?= count($_SESSION['mahasiswa']) > 0 ? round(array_sum(array_column($_SESSION['mahasiswa'], 'semester')) / count($_SESSION['mahasiswa']), 1) : 0 ?></div>
            </div>
        </div>

        <!-- Alert -->
        <?php if ($pesan): ?>
        <div class="alert alert-<?= $tipe_pesan ?>">
            <?= $tipe_pesan === 'success' ? '✓' : '⚠' ?> <?= htmlspecialchars($pesan) ?>
        </div>
        <?php endif; ?>

        <!-- FORM TAMBAH / EDIT -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-title">
                    <?= $edit_data ? '✏️ Edit Data Mahasiswa' : '＋ Tambah Data Mahasiswa' ?>
                </div>
                <?php if ($edit_data): ?>
                    <a href="mahasiswa.php" class="btn-secondary">✕ Batal</a>
                <?php endif; ?>
            </div>
            <div class="form-card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?= $edit_data ? 'update' : 'tambah' ?>">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="nim_lama" value="<?= htmlspecialchars($edit_data['nim']) ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="field-group">
                            <label for="nim">NPM</label>
                            <input type="text" id="nim" name="nim" placeholder="Contoh: 2310010" value="<?= htmlspecialchars($edit_data['nim'] ?? ($_POST['nim'] ?? '')) ?>">
                        </div>
                        <div class="field-group">
                            <label for="nama">Nama Mahasiswa</label>
                            <input type="text" id="nama" name="nama" placeholder="Nama lengkap" value="<?= htmlspecialchars($edit_data['nama'] ?? ($_POST['nama'] ?? '')) ?>">
                        </div>
                        <div class="field-group">
                            <label for="prodi">Program Studi</label>
                            <select id="prodi" name="prodi">
                                <option value="">-- Pilih Prodi --</option>
                                <?php foreach ($prodi_list as $p): ?>
                                    <option value="<?= $p ?>" <?= (($edit_data['prodi'] ?? ($_POST['prodi'] ?? '')) === $p) ? 'selected' : '' ?>><?= $p ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field-group">
                            <label for="semester">Semester</label>
                            <select id="semester" name="semester">
                                <option value="">-- Semester --</option>
                                <?php for ($s = 1; $s <= 8; $s++): ?>
                                    <option value="<?= $s ?>" <?= (($edit_data['semester'] ?? ($_POST['semester'] ?? '')) == $s) ? 'selected' : '' ?>>Semester <?= $s ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="field-group full">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" placeholder="Alamat lengkap mahasiswa"><?= htmlspecialchars($edit_data['alamat'] ?? ($_POST['alamat'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <?= $edit_data ? '✓ Simpan Perubahan' : '✓ Simpan Data' ?>
                        </button>
                        <?php if (!$edit_data): ?>
                            <button type="reset" class="btn-secondary">↺ Reset</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-title">📋 Daftar Mahasiswa</div>
                <form method="GET" class="search-box">
                    <input type="text" name="cari" placeholder="Cari NIM, Nama, Prodi..." value="<?= htmlspecialchars($cari) ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>

            <?php if (empty($data_tampil)): ?>
                <div class="empty-state">
                    <div class="icon">📭</div>
                    <p><?= $cari ? "Tidak ada data yang cocok dengan pencarian \"$cari\"" : 'Belum ada data mahasiswa. Silakan tambahkan.' ?></p>
                    <?php if ($cari): ?>
                        <a href="mahasiswa.php" class="btn-secondary" style="margin-top:16px;">← Kembali</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Semester</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($data_tampil as $m): ?>
                    <tr>
                        <td class="no-row"><?= $no++ ?></td>
                        <td><span class="nim-badge"><?= htmlspecialchars($m['nim']) ?></span></td>
                        <td><strong><?= htmlspecialchars($m['nama']) ?></strong></td>
                        <td><span class="prodi-tag"><?= htmlspecialchars($m['prodi']) ?></span></td>
                        <td><span class="sem-badge"><?= htmlspecialchars($m['semester']) ?></span></td>
                        <td style="font-size:12px;color:var(--muted);max-width:180px;"><?= htmlspecialchars($m['alamat']) ?></td>
                        <td>
                            <div class="td-aksi">
                                <a href="mahasiswa.php?edit=<?= urlencode($m['nim']) ?>#form" class="btn-edit">Edit</a>
                                <form method="POST" onsubmit="return confirm('Hapus data <?= htmlspecialchars($m['nama']) ?>?')">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="nim_hapus" value="<?= htmlspecialchars($m['nim']) ?>">
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>
