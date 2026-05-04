<?php
include '../../config/koneksi.php';

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$jk = isset($_GET['jk']) ? $_GET['jk'] : '';

$where = "WHERE 1=1";

if ($search != '') {
    $where .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR telepon LIKE '%$search%')";
}

if ($status != '') {
    $where .= " AND status='$status'";
}

if ($jk != '') {
    $where .= " AND jenis_kelamin='$jk'";
}

$query = mysqli_query($conn, "SELECT * FROM anggota $where ORDER BY id_anggota DESC LIMIT $start, $limit");

$total = mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota $where");
$dataTotal = mysqli_fetch_assoc($total);
$pages = ceil($dataTotal['total'] / $limit);

$totalAnggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota"));
$totalAktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota WHERE status='Aktif'"));
$totalNonaktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota WHERE status='Nonaktif'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        .badge {
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
        }

        .aktif {
            background: green;
        }

        .nonaktif {
            background: red;
        }

        .laki {
            background: blue;
        }

        .perempuan {
            background: deeppink;
        }

        img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }

        .card {
            display: inline-block;
            padding: 15px;
            margin-right: 10px;
            background: #f4f4f4;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<h2>Dashboard Anggota</h2>

<div class="card">
    <h3>Total Anggota</h3>
    <p><?= $totalAnggota['total']; ?></p>
</div>

<div class="card">
    <h3>Aktif</h3>
    <p><?= $totalAktif['total']; ?></p>
</div>

<div class="card">
    <h3>Nonaktif</h3>
    <p><?= $totalNonaktif['total']; ?></p>
</div>

<hr>

<a href="create.php">+ Tambah Anggota</a> |
<a href="export_excel.php">Export Excel</a>

<form method="GET">
    <input type="text" name="search" placeholder="Cari nama/email/telepon">

    <select name="status">
        <option value="">-- Status --</option>
        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>
    </select>

    <select name="jk">
        <option value="">-- Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <button type="submit">Cari</button>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Telepon</th>
        <th>JK</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = $start + 1;
    while ($row = mysqli_fetch_assoc($query)) {
        ?>

    <tr>
        <td><?= $no++; ?></td>

        <td>
            <?php if ($row['foto']) { ?>
                <img src="uploads/<?= $row['foto']; ?>">
            <?php } else { ?>
                Tidak Ada
            <?php } ?>
        </td>

        <td><?= $row['kode_anggota']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['telepon']; ?></td>

        <td>
            <?php if ($row['jenis_kelamin'] == 'Laki-laki') { ?>
                <span class="badge laki">Laki-laki</span>
            <?php } else { ?>
                <span class="badge perempuan">Perempuan</span>
            <?php } ?>
        </td>

        <td>
            <?php if ($row['status'] == 'Aktif') { ?>
                <span class="badge aktif">Aktif</span>
            <?php } else { ?>
                <span class="badge nonaktif">Nonaktif</span>
            <?php } ?>
        </td>

        <td>
            <a href="edit.php?id=<?= $row['id_anggota']; ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id_anggota']; ?>"
            onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>

    <?php } ?>
</table>

<br>

<?php for ($i = 1; $i <= $pages; $i++) { ?>
    <a href="?page=<?= $i; ?>"><?= $i; ?></a>
<?php } ?>

</body>
</html>