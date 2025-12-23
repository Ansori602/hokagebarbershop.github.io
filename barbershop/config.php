<?php
$conn = mysqli_connect("localhost", "root", "", "barbershop_member");

if (!$conn) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}