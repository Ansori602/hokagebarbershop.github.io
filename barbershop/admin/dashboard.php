<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

$status = $_GET['status'] ?? '';

// ===== STATISTIK KUNJUNGAN =====

// Hari ini
$q_today = mysqli_query($conn, "SELECT COUNT(*) AS total FROM visits WHERE DATE(visit_date) = CURDATE()");
$today_count = mysqli_fetch_assoc($q_today)['total'] ?? 0;

// Minggu ini (Senin - Minggu)
$start_week = date('Y-m-d', strtotime('monday this week'));
$end_week   = date('Y-m-d', strtotime('sunday this week'));
$q_week = mysqli_query($conn, "SELECT COUNT(*) AS total FROM visits WHERE DATE(visit_date) BETWEEN '$start_week' AND '$end_week'");
$week_count = mysqli_fetch_assoc($q_week)['total'] ?? 0;

// Bulan ini
$month = date('Y-m');
$q_month = mysqli_query($conn, "SELECT COUNT(*) AS total FROM visits WHERE DATE_FORMAT(visit_date, '%Y-%m') = '$month'");
$month_count = mysqli_fetch_assoc($q_month)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - Hokage Barbershop</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }

body {
    margin: 0;
    min-height: 100vh;
    background: url('../assets/barbershop-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Layer putih transparan di seluruh layar */
.overlay {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(255,255,255,0.5);
    z-index:0;
}

.container {
    position: relative;
    z-index:1;
    width: 100%;
    max-width: 900px;
    padding: 20px;
}

h1 {
    margin-top: 0;
    margin-bottom: 20px;
    text-align: center;
    font-size: 22px;
    color: #1f3c88;
}

/* Statistik */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 12px;
    margin-bottom: 24px;
}

.card {
    background: rgba(255,255,255,0.9);
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px; /* dikurangi dari 16px */
}

.stat-title { font-size: 12px; color: #666; margin-bottom: 4px; }
.stat-number { font-size: 20px; font-weight: bold; color: #1f3c88; }

/* Form tambah kunjungan */
.visit-form { margin-bottom: 24px; }
.visit-form h2 {
    margin-top:0;
    margin-bottom:10px;
    font-size:16px;
    color:#1f3c88;
}
.visit-form form { display:flex; gap:8px; flex-wrap: wrap; }
.visit-form input { flex:1; padding:8px; border-radius:4px; border:1px solid #ccc; font-size:14px; }
.visit-form button { padding:8px 14px; background:#1f3c88; color:#fff; border:none; border-radius:4px; font-size:14px; cursor:pointer; }

/* Pesan */
.message { margin-top:8px; font-size:13px; }
.success { color: #2c7a2c; }
.error { color: #c0392b; }

/* Navigasi / actions */
.actions { text-align:center; margin-top:16px; }
.actions a {
    display:inline-block;
    margin:4px 8px;
    padding:8px 14px;
    background:#1f3c88;
    color:#fff;
    text-decoration:none;
    border-radius:4px;
    font-size:14px;
}
.actions a.logout { background:#777; }

@media(max-width:600px){
    .visit-form form { flex-direction: column; }
    .actions a { width: 100%; margin:4px 0; }
}
</style>
</head>
<body>
<div class="overlay"></div>

<div class="container">
    <h1>Dashboard Admin - Hokage Barbershop</h1>

    <!-- STATISTIK -->
    <div class="stats">
        <div class="card">
            <div class="stat-title">Kunjungan Hari Ini</div>
            <div class="stat-number"><?= $today_count ?></div>
        </div>
        <div class="card">
            <div class="stat-title">Kunjungan Minggu Ini</div>
            <div class="stat-number"><?= $week_count ?></div>
            <div style="font-size:12px;color:#888;">(Senin – Minggu)</div>
        </div>
        <div class="card">
            <div class="stat-title">Kunjungan Bulan Ini</div>
            <div class="stat-number"><?= $month_count ?></div>
        </div>
    </div>

    <!-- EXPORT KUNJUNGAN BULANAN -->
    <form method="GET" action="export_monthly_visits.php" style="margin-bottom:24px;">
        <label style="font-size:14px;">Export Kunjungan Bulanan</label><br>
        <input type="month" name="month" required>
        <button type="submit">Export</button>
    </form>

    <!-- TAMBAH KUNJUNGAN -->
    <div class="card visit-form">
        <h2>Tambah Kunjungan</h2>
        <form method="POST" action="add_visit.php">
            <input type="text" name="phone" placeholder="Masukkan nomor WhatsApp" required>
            <button type="submit">Simpan</button>
        </form>
        <?php if (isset($_SESSION['visit_message'])): ?>
        <div class="message success"><?= $_SESSION['visit_message']; ?></div>
        <?php unset($_SESSION['visit_message']); ?>
        <?php endif; ?>

        <?php if ($status === 'notfound'): ?>
            <div class="message error">Nomor WhatsApp belum terdaftar sebagai member</div>
        <?php endif; ?>
    </div>

    <!-- AKSI / NAVIGASI -->
    <div class="actions">
        <a href="dashboard.php">Refresh</a>
        <a href="members.php">Data Member</a>
        <a href="deleted_members.php">Riwayat Penghapusan</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>
</body>
</html>
