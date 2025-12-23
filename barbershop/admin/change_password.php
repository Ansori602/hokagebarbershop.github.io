<?php
include '../config.php';

$username = 'admin'; // ganti jika username beda
$new_password = 'hokage01'; // GANTI password baru di sini

$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$query = mysqli_query($conn, "
    UPDATE admins 
    SET password='$hashed' 
    WHERE username='$username'
");

if ($query) {
    echo "Password admin BERHASIL diganti.<br>";
    echo "Username: $username<br>";
    echo "Password baru: $new_password";
} else {
    echo "Gagal mengganti password.";
}
