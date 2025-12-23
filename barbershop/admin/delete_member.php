<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}

include '../config.php';

$id = $_POST['id'] ?? '';

if ($id === '') {
  header('Location: members.php');
  exit;
}

// Ambil data member sebelum dihapus
$get = mysqli_query(
  $conn,
  "SELECT name, phone FROM members WHERE id = $id LIMIT 1"
);

if (mysqli_num_rows($get) === 0) {
  header('Location: members.php');
  exit;
}

$member = mysqli_fetch_assoc($get);

// Simpan ke riwayat penghapusan
mysqli_query(
  $conn,
  "INSERT INTO deleted_members (member_id, name, phone, deleted_at)
   VALUES ($id, '{$member['name']}', '{$member['phone']}', NOW())"
);

// Hapus kunjungan member
mysqli_query($conn, "DELETE FROM visits WHERE member_id = $id");

// Hapus member
mysqli_query($conn, "DELETE FROM members WHERE id = $id");

header('Location: members.php');
exit;
