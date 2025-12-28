<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        /* CSS Dasar */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        /* Styling Link Tambah Data */
        a[href="tambahDataMhs.php"] {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        a[href="tambahDataMhs.php"]:hover {
            background-color: #2980b9;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            border: none;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #34495e;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.03em;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Styling Tombol Aksi (Edit & Hapus) */
        td a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Tombol Edit */
        td a[href*="koreksiDataMhs.php"] {
            background-color: #f1c40f;
            color: #333;
        }

        td a[href*="koreksiDataMhs.php"]:hover {
            background-color: #d4ac0d;
        }

        /* Tombol Hapus */
        td a[href*="hapusDataMhs.php"] {
            background-color: #e74c3c;
            color: white;
        }

        td a[href*="hapusDataMhs.php"]:hover {
            background-color: #c0392b;
        }

        /* Responsive */
        @media screen and (max-width: 600px) {
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

<h2>Daftar Data Mahasiswa</h2>
<a href="tambahDataMhs.php">Tambah Data Baru</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Tempat Lahir</th>
        <th>Tanggal Lahir</th>
        <th>Jml Sdr</th>
        <th>Alamat</th>
        <th>Kota</th>
        <th>JK</th>
        <th>Status</th>
        <th>Hobi</th>
        <th>Email</th>
        <th>Edit</th>
        <th>Hapus</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['tempatLahir'] ?></td>
        <td><?= $row['tanggalLahir'] ?></td>
        <td><?= $row['jmlSaudara'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['kota'] ?></td>
        <td><?= $row['jenisKelamin'] ?></td>
        <td><?= $row['statusKeluarga'] ?></td>
        <td><?= $row['hobi'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><a href="koreksiDataMhs.php?kode=<?php echo $row['id']?>">Edit</a></td>
        <td><a href="hapusDataMhs.php?kode=<?php echo $row["id"]?>" onclick="return confirm('Yakin dihapus nih?')">Hapus</a></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>