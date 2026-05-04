<?php
include '../../config/koneksi.php';

if (isset($_POST['submit'])) {

    $kode = $_POST['kode_anggota'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pekerjaan = $_POST['pekerjaan'];
    $tanggal_daftar = date('Y-m-d');
    $status = 'Aktif';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Format email tidak valid');
    }

    if (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        die('Nomor telepon tidak valid');
    }

    $umur = date('Y') - date('Y', strtotime($tanggal_lahir));

    if ($umur < 10) {
        die('Umur minimal 10 tahun');
    }

    $foto = '';

    if ($_FILES['foto']['name'] != '') {
        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
    }

    mysqli_query($conn, "INSERT INTO anggota
    (kode_anggota,nama,email,telepon,alamat,tanggal_lahir,jenis_kelamin,pekerjaan,tanggal_daftar,status,foto)

    VALUES
    ('$kode','$nama','$email','$telepon','$alamat','$tanggal_lahir','$jenis_kelamin','$pekerjaan','$tanggal_daftar','$status','$foto')
    ");

    header('Location: index.php');
    }
    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
</head>
<body>

<h2>Tambah Anggota</h2>

<form method="POST" enctype="multipart/form-data">

    Kode Anggota <br>
    <input type="text" name="kode_anggota" required>
    <br><br>

    Nama <br>
    <input type="text" name="nama" required>
    <br><br>

    Email <br>
    <input type="email" name="email" required>
    <br><br>

    Telepon <br>
    <input type="text" name="telepon" required>
    <br><br>

    Alamat <br>
    <textarea name="alamat" required></textarea>
    <br><br>

    Tanggal Lahir <br>
    <input type="date" name="tanggal_lahir" required>
    <br><br>

    Jenis Kelamin <br>
    <select name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
    <br><br>

    Pekerjaan <br>
    <input type="text" name="pekerjaan">
    <br><br>

    Foto <br>
    <input type="file" name="foto">
    <br><br>

    <button type="submit" name="submit">Simpan</button>

</form>

</body>
</html>