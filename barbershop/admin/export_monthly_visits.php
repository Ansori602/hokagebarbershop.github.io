<?php
session_start();
if (!isset($_SESSION['admin'])) {
  exit;
}

include '../config.php';

// Ambil bulan (format: YYYY-MM)
$month = $_GET['month'] ?? '';

if ($month === '') {
  exit;
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=kunjungan_'.$month.'.csv');

$output = fopen('php://output', 'w');

// Header CSV
fputcsv($output, [
  'Tanggal Kunjungan',
  'Nama Member',
  'Nomor WhatsApp'
]);

$query = mysqli_query($conn, "
  SELECT 
    v.visit_date,
    m.name,
    m.phone
  FROM visits v
  JOIN members m ON v.member_id = m.id
  WHERE DATE_FORMAT(v.visit_date, '%Y-%m') = '$month'
  ORDER BY v.visit_date ASC
");

while ($row = mysqli_fetch_assoc($query)) {
  fputcsv($output, [
    $row['visit_date'],
    $row['name'],
    $row['phone']
  ]);
}

fclose($output);
exit;
