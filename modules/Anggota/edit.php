<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'"));

if (isset($_POST['submit'])) {

    $kode = $_POST['kode_anggota'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pekerjaan = $_POST['pekerjaan'];
    $status = $_POST['status'];

    $cekEmail = mysqli_query($conn, "SELECT * FROM anggota WHERE email='$email' AND id_anggota != '$id'");
    
    if (mysqli_num_rows($cekEmail) > 0) {
        die('Email sudah digunakan');
    }

    $foto = $data['foto'];

    if ($_FILES['foto']['name'] != '') {

        if ($data['foto'] != '') {
            unlink('uploads/' . $data['foto']);
        }

        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
    }

    mysqli_query($conn, "UPDATE anggota SET

    kode_anggota='$kode',   
    nama='$nama',
    email='$email',
    telepon='$telepon',
    alamat='$alamat',
    tanggal_lahir='$tanggal_lahir',
    jenis_kelamin='$jenis_kelamin',
    pekerjaan='$pekerjaan',
    status='$status',
    foto='$foto'

    WHERE id_anggota='$id'
    ");

    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Anggota</title>
</head>
<body>

<h2>Edit Anggota</h2>

<form method="POST" enctype="multipart/form-data">

    Kode Anggota <br>
    <input type="text" name="kode_anggota" value="<?= $data['kode_anggota']; ?>" required>
    <br><br>

    Nama <br>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
    <br><br>

    Email <br>
    <input type="email" name="email" value="<?= $data['email']; ?>" required>
    <br><br>

    Telepon <br>
    <input type="text" na