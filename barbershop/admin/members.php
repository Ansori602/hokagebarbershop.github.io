<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

// ===== PENCARIAN =====
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// ===== TOTAL MEMBER =====
$total_member_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM members");
$total_member = mysqli_fetch_assoc($total_member_query)['total'] ?? 0;

// ===== QUERY DATA MEMBER =====
$query = "
  SELECT 
    m.id,
    m.name,
    m.phone,
    COUNT(v.id) AS total_visit,
    MAX(v.visit_date) AS last_visit
  FROM members m
  LEFT JOIN visits v ON m.id = v.member_id
";

if ($search !== '') {
    $query .= " WHERE m.name LIKE '%$search%' OR m.phone LIKE '%$search%'";
}

$query .= " GROUP BY m.id ORDER BY m.id DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Member - Hokage Barbershop</title>
<style>
* { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
body { margin:0; min-height:100vh; background:#f2f4f7; display:flex; justify-content:center; align-items:flex-start; padding:20px; }
.card { background:#fff; width:100%; max-width:950px; padding:24px; border-radius:6px; border:1px solid #ddd; }
h1 { margin-top:0; margin-bottom:6px; text-align:center; font-size:20px; color:#1f3c88; }
.total { text-align:center; font-size:14px; color:#555; margin-bottom:16px; }
form { margin-bottom:16px; display:flex; gap:8px; flex-wrap:wrap; }
input[type=text] { flex:1; padding:8px; border-radius:4px; border:1px solid #ccc; font-size:14px; }
button { padding:8px 14px; background:#1f3c88; color:#fff; border:none; border-radius:4px; font-size:14px; cursor:pointer; }
table { width:100%; border-collapse:collapse; font-size:14px; }
th, td { padding:10px 8px; border-bottom:1px solid #ddd; text-align:left; }
th { background:#f8f9fb; }
a.wa-link { color:#1f3c88; text-decoration:none; }
.back { margin-top:16px; text-align:center; }
.back a { font-size:13px; color:#1f3c88; text-decoration:none; }
@media(max-width:600px){
    table, thead, tbody, th, td, tr { display:block; }
    th { position:absolute; top:-9999px; left:-9999px; }
    tr { margin-bottom:10px; border-bottom:1px solid #ccc; }
    td { border:none; position:relative; padding-left:50%; text-align:left; }
    td:before { position:absolute; top:10px; left:10px; width:45%; white-space:nowrap; font-weight:bold; }
    td:nth-of-type(1):before { content:"Nama"; }
    td:nth-of-type(2):before { content:"Nomor WhatsApp"; }
    td:nth-of-type(3):before { content:"Jumlah Kunjungan"; }
    td:nth-of-type(4):before { content:"Kunjungan Terakhir"; }
    td:nth-of-type(5):before { content:"Progress Gratis"; }
    td:nth-of-type(6):before { content:"Aksi"; }
}
</style>
</head>
<body>

<div class="card">
  <h1>Data Member</h1>
  <div class="total">Total Member Terdaftar: <strong><?= $total_member ?></strong></div>

  <form method="GET">
    <input type="text" name="search" placeholder="Cari nama atau nomor WA" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
  </form>

  <table>
    <tr>
      <th>Nama</th>
      <th>Nomor WhatsApp</th>
      <th>Jumlah Kunjungan</th>
      <th>Kunjungan Terakhir</th>
      <th>Progress Gratis</th>
      <th>Aksi</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <?php
        $progress = $row['total_visit'] % 5;
        if ($progress === 0 && $row['total_visit'] > 0) {
            $status = "🎉 Gratis di kunjungan berikutnya";
        } else {
            $status = (5 - $progress) . " kali lagi menuju gratis";
        }
        ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>
            <a class="wa-link" href="https://wa.me/62<?= substr($row['phone'], 1) ?>" target="_blank">
              <?= htmlspecialchars($row['phone']) ?>
            </a>
          </td>
          <td><?= $row['total_visit'] ?></td>
          <td><?= $row['last_visit'] ? $row['last_visit'] : '-' ?></td>
          <td><?= $status ?></td>
          <td>
            <form method="POST" action="delete_member.php" onsubmit="return confirm('Yakin ingin menghapus member ini?');">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button type="submit" style="background:#c0392b;">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" style="text-align:center;">Data member tidak ditemukan</td>
      </tr>
    <?php endif; ?>
  </table>

  <div class="back">
    <a href="dashboard.php">← Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
