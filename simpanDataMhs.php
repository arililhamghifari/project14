<?php
include "koneksi.php";

// ambil data dan sanitasi
function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil password asli dari input form
$nim            = bersih($_POST['nim'] ?? '');
$nama           = bersih($_POST['nama'] ?? '');
$tempatlahir    = bersih($_POST['tempatlahir'] ?? '');
$tanggalLahir   = bersih($_POST['tanggalLahir'] ?? '');
$tglLahir = date("Y-m-d", strtotime($tanggalLahir));
$jmlSaudara     = bersih($_POST['jmlSaudara'] ?? '');
$alamat         = bersih($_POST['alamat'] ?? '');
$kota           = bersih($_POST['kota'] ?? '');
$jk             = bersih($_POST['jk'] ?? '');                 // L / P
$statusKeluarga = bersih($_POST['statusKeluarga'] ?? '');     // K / B
$hobi           = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$email          = bersih($_POST['email'] ?? '');
$xraw_password  = bersih($_POST['password'] ?? '');           // input password

// Variabel untuk menampung pesan hasil
$message = "";
$is_error = false;

// Lakukan validasi pada password asli
if (empty($xraw_password) || strlen($xraw_password) < 10) {
    $message = "Password minimal 10 karakter.";
    $is_error = true;
} else {
    // Hashing password
    $hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO mhs (nim,nama,tempatlahir,tanggalLahir,jmlSaudara,alamat,kota,jenisKelamin,
            statusKeluarga,hobi,email,pass) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssssssssssss", $nim, $nama, $tempatlahir, $tglLahir, $jmlSaudara, $alamat, 
                                    $kota, $jk, $statusKeluarga, $hobi, $email, $hashed_password);

    if ($stmt->execute()) {
        $message = "Data berhasil disimpan!";
    } else {
        $message = "Error: " . mysqli_error($koneksi);
        $is_error = true;
    }
    
    $stmt->close();
}
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Simpan Data</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        .icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .success-icon { color: #2ecc71; }
        .error-icon { color: #e74c3c; }
        
        h2 {
            margin: 0 0 15px 0;
            color: #2c3e50;
        }
        .message {
            margin-bottom: 25px;
            color: #7f8c8d;
            line-height: 1.5;
        }
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #2980b9;
        }
        .btn-secondary {
            background-color: #95a5a6;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="card">
    <?php if ($is_error) : ?>
        <div class="icon error-icon">✕</div>
        <h2>Gagal!</h2>
    <?php else : ?>
        <div class="icon success-icon">✓</div>
        <h2>Berhasil!</h2>
    <?php endif; ?>

    <p class="message"><?php echo $message; ?></p>

    <?php if (!$is_error) : ?>
        <a href="tampilDataMhs.php" class="btn">Lihat Data Mahasiswa</a>
    <?php else : ?>
        <a href="javascript:history.back()" class="btn btn-secondary">Kembali ke Form</a>
    <?php endif; ?>
</div>

</body>
</html>