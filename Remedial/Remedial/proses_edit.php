<?php
include 'koneksi.php';
$id = $_POST['id'];
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];
if($_FILES['foto']['name'] != ""){
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "uploads/".$foto);
    mysqli_query($conn, "UPDATE monitoring SET lokasi='$lokasi', deskripsi='$deskripsi', foto='$foto' WHERE id=$id");
} else {
    mysqli_query($conn, "UPDATE monitoring SET lokasi='$lokasi', deskripsi='$deskripsi' WHERE id=$id");
}
header("Location: index.php");
?>