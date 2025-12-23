<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

// Ambil data riwayat penghapusan
$query = "SELECT * FROM deleted_members ORDER BY deleted_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Penghapusan Member - Hokage Barbershop</title>
<style>
* { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
body { margin:0; min-height:100vh; background:#f2f4f7; display:flex; justify-content:center; align-items:flex-start; padding:20px; }
.card { background:#fff; width:100%; max-width:900px; padding:24px; border-radius:6px; border:1px solid #ddd; }
h1 { margin-top:0; margin-bottom:6px; text-align:center; font-size:20px; color:#1f3c88; }
form { margin-bottom:16px; display:flex; gap:8px; flex-wrap:wrap; }
table { width:100%; border-collapse:collapse; font-size:14px; }
th, td { padding:10px 8px; border-bottom:1px solid #ddd; text-align:left; }
th { background:#f8f9fb; }
a.wa-link { color:#1f3c88; text-decoration:none; }
.actions { text-align:center; margin-top:16px; }
.actions a { display:inline-block; margin:4px 8px; padding:8px 14px; background:#1f3c88; color:#fff; text-decoration:none; border-radius:4px; font-size:14px; }
.actions a.logout { background:#777; }
@media(max-width:600px){
    table, thead, tbody, th, td, tr { display:block; }
    th { position:absolute; top:-9999px; left:-9999px; }
    tr { margin-bottom:10px; border-bottom:1px solid #ccc; }
    td { border:none; position:relative; padding-left:50%; text-align:left; }
    td:before { position:absolute; top:10px; left:10px; width:45%; white-space:nowrap; font-weight:bold; }
    td:nth-of-type(1):before { content:"Nama"; }
    td:nth-of-type(2):before { content:"Nomor WhatsApp"; }
    td:nth-of-type(3):before { content:"Tanggal Dihapus"; }
}
</style>
</head>
<body>

<div class="card">
  <h1>Riwayat Penghapusan Member</h1>

  <table>
    <tr>
      <th>Nama</th>
      <th>Nomor WhatsApp</th>
      <th>Tanggal Dihapus</th>
    </tr>

    <?php if(mysqli_num_rows($result) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>
            <a class="wa-link" href="https://wa.me/62<?= substr($row['phone'],1) ?>" target="_blank">
              <?= htmlspecialchars($row['phone']) ?>
            </a>
          </td>
          <td><?= $row['deleted_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="3" style="text-align:center;">Belum ada riwayat penghapusan</td>
      </tr>
    <?php endif; ?>
  </table>

  <div class="actions">
    <a href="dashboard.php">Kembali ke Dashboard</a>
    <a href="deleted_members.php">Refresh</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</div>

</body>
</html>
