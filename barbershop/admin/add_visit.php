<?php
session_start();
include '../config.php';

$phone = preg_replace('/[^0-9]/', '', trim($_POST['phone'] ?? ''));

if($phone === '') {
    header('Location: dashboard.php');
    exit;
}

// Cari member
$res = mysqli_query($conn, "SELECT * FROM members WHERE phone='$phone'");
if(mysqli_num_rows($res) === 0){
    header("Location: dashboard.php?status=notfound");
    exit;
}

$member = mysqli_fetch_assoc($res);
$member_id = (int)$member['id'];

// Cek kunjungan hari ini
$check = mysqli_query($conn, "SELECT 1 FROM visits WHERE member_id=$member_id AND DATE(visit_date)=CURDATE() LIMIT 1");
if(mysqli_num_rows($check) > 0){
    $_SESSION['visit_message'] = "⚠️ Member {$member['name']} sudah berkunjung hari ini!";
    header("Location: dashboard.php?status=already");
    exit;
}

// Total kunjungan sebelumnya
$q_total = mysqli_query($conn, "SELECT COUNT(*) AS total_visit FROM visits WHERE member_id=$member_id");
$total_visit = (int)mysqli_fetch_assoc($q_total)['total_visit'];

// Hitung progres cukur gratis (1-5 = hitung mundur, 6 = pakai gratis, 7 = mulai lagi)
$cycle = ($total_visit % 6) + 1;
$used_free_cut = 0;
if($cycle >=1 && $cycle <=4){
    $msg = "Progress cukur gratis untuk {$member['name']}: ".(5-$cycle)." kali lagi menuju gratis.";
} elseif($cycle === 5){
    $msg = "🎉 Selamat {$member['name']}, Anda mendapat cukur gratis di kunjungan berikutnya!";
} elseif($cycle === 6){
    $used_free_cut = 1;
    $msg = "🎉 {$member['name']} menggunakan cukur gratis pada kunjungan ini!";
}

// Simpan kunjungan
mysqli_query($conn, "INSERT INTO visits (member_id, visit_date, used_free_cut) VALUES ($member_id, NOW(), $used_free_cut)");

$_SESSION['visit_message'] = $msg;
header("Location: dashboard.php?status=success");
exit;
