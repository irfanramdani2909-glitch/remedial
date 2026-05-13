<?php
include 'koneksi.php';
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];
$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
move_uploaded_file($tmp, "uploads/".$foto);
mysqli_query($conn, "INSERT INTO monitoring (lokasi, deskripsi, foto) VALUES ('$lokasi','$deskripsi','$foto')");
header("Location: index.php");
?>