<?php
include 'config.php';

$name  = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// Validasi kosong
if ($name === '' || $phone === '') {
  header("Location: index.php");
  exit;
}

// Validasi nomor WA
if (!preg_match('/^08[0-9]{9,11}$/', $phone)) {
  header("Location: index.php?status=invalid");
  exit;
}

// Cek nomor WA sudah terdaftar
$check = mysqli_query(
  $conn,
  "SELECT id FROM members WHERE phone = '$phone' LIMIT 1"
);

if (mysqli_num_rows($check) > 0) {
  header("Location: index.php?status=exists");
  exit;
}

// Simpan member baru
mysqli_query(
  $conn,
  "INSERT INTO members (name, phone) VALUES ('$name', '$phone')"
);

header("Location: index.php?status=success");
exit;
