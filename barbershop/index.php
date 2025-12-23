<?php
session_start();
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    // Validasi nomor WA: mulai dengan 08, panjang 11-13 digit
    if (!preg_match('/^08\d{9,11}$/', $phone)) {
        $message = "Nomor WA tidak valid! Harus diawali 08 dan 11-13 digit.";
    } else {
        // Cek duplikasi
        $check = mysqli_query($conn, "SELECT * FROM members WHERE phone='$phone' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $message = "Nomor WA ini sudah terdaftar!";
        } else {
            // Simpan member baru
            mysqli_query($conn, "INSERT INTO members (name, phone) VALUES ('$name', '$phone')");
            $message = "Selamat! Anda berhasil mendaftar sebagai member Hokage Barbershop dan dapatkan cukur gratis setelah 5 kali cukur";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hokage Barbershop - Pendaftaran Member</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    background: url('assets/barbershop-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}

/* Layer putih transparan di seluruh layar */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.5); /* 50% transparan */
    z-index: 0;
}

.card {
    background: rgba(255, 255, 255, 0.9); /* form tetap jelas */
    padding: 24px;
    border-radius: 8px;
    width: 100%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    z-index: 1;
    position: relative;
}

h1 {
    color: #1f3c88;
    margin-bottom: 8px;
}
h2 {
    font-size: 16px;
    margin-bottom: 16px;
    color: #555;
}

form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

input[type=text] {
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #ccc;
    font-size: 14px;
}

button {
    padding: 10px;
    border: none;
    border-radius: 4px;
    background: #1f3c88;
    color: white;
    font-size: 14px;
    cursor: pointer;
    width: 100%;
}

.message {
    margin-top: 10px;
    color: #1f3c88;
    font-size: 14px;
}

@media(max-width: 400px){
    .card { padding: 16px; }
}
</style>
</head>
<body>
<div class="overlay"></div>

<div class="card">
    <h1>Hokage Barbershop</h1>
    <h2>Pendaftaran Member</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Nama lengkap" required>
        <input type="text" name="phone" placeholder="Nomor WhatsApp" required>
        <button type="submit">Daftar</button>
    </form>

    <?php if($message != ''): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
</div>
</body>
</html>
