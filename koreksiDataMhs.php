<!DOCTYPE html> 
<html> 
<head> 
    <title>Sistem Informasi Akademik::Edit Data Mahasiswa</title> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <link rel="stylesheet" type="text/css" href="bootstrap-5.3.8/css/bootstrap.css"> 
    <link rel="stylesheet" type="text/css" href="css/styleku.css"> 
    <script src="bootstrap-5.3.8/js/bootstrap.js"></script> 
    
    <style> 
        /* Reset & Base Style */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 50px 100px;
            color: #333;
        } 

        h1 { 
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: inline-block;
        }    

        /* Form Container Styling */
        form {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 600px;
        }

        /* Label and Input Styling */
        form input[type="text"], 
        form input[type="date"], 
        form input[type="email"], 
        form select {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Pastikan padding tidak merusak lebar */
        }

        /* Radio & Checkbox spacing */
        input[type="radio"], 
        input[type="checkbox"] {
            margin-top: 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        label {
            margin-right: 15px;
            font-weight: 500;
        }

        /* Section Break Style */
        br {
            content: "";
            margin: 10px 0;
            display: block;
        }

        /* Submit Button Styling */
        input[type="Submit"] {
            background-color: #3498db;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s ease;
            margin-top: 20px;
        }

        input[type="Submit"]:hover {
            background-color: #2980b9;
        }

        /* Highlighting sections */
        .section-label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            color: #2c3e50;
        }
    </style> 
</head> 
 
<body> 
    <?php 
    require "koneksi.php"; 
    $id=$_GET['kode']; 
    $sql="select * from mhs where id='$id'"; 
    $qry=mysqli_query($koneksi,$sql); 
    $row1=mysqli_fetch_assoc($qry); 
    ?> 

<h1>Formulir Pendataan Mahasiswa</h1>    
<form action="simpanKoreksiDataMhs.php" method="POST"> 
 
  NIM: 
  <input type="text" name="nim" id="nim"  value="<?php echo $row1['nim']?>"> 
  <br> 
 
  Nama : 
  <input type="text"  name="nama" id="nama"  value="<?php echo $row1['nama']?>"> 
 
  Tempat Lahir : 
  <input type="text"  name="tempatLahir" id="tempatLahir"  value="<?php echo $row1['tempatLahir']?>"> 
  <br> 
 
  Tanggal Lahir: 
  <input type="date" name="tanggalLahir" id="tanggalLahir" value="<?php echo $row1['tanggalLahir']?>"> 
 
  <br> 
 
  Jumlah Saudara: 
  <input type="text"  name="jumlahSaudara" id="jumlahSaudara"  value="<?php echo $row1['jmlSaudara']?>"> 
 
  Alamat: 
  <input type="text"  name="alamat" id="alamat"  value="<?php echo $row1['alamat']?>"> 
  <br>     
 
    <label class="section-label">Kota Asal:</label>
    <select name="kota"> 
        <option value="Semarang" <?= ($row1['kota']=='Semarang') ? 'selected' : ''; ?>>Semarang</option> 
        <option value="Solo" <?= ($row1['kota']=='Solo') ? 'selected' : ''; ?>>Solo</option> 
        <option value="Brebes" <?= ($row1['kota']=='Brebes') ? 'selected' : ''; ?>>Brebes</option> 
        <option value="Kudus" <?= ($row1['kota']=='Kudus') ? 'selected' : ''; ?>>Kudus</option> 
    </select> 
     
    <br> 
    <span class="section-label">Jenis Kelamin</span>
    <input type="radio" name="jenisKelamin" value="Pria" <?= ($row1['jenisKelamin']=='Pria') ? 'checked' : ''; ?>> Pria 
    <input type="radio" name="jenisKelamin" value="Wanita" <?= ($row1['jenisKelamin']=='Wanita') ? 'checked' : ''; ?>> Wanita 
 
    <br> 
    <span class="section-label">Status Keluarga</span>
    <input type="radio" name="statusKeluarga" value="Belum Menikah" <?= ($row1['statusKeluarga']=='Belum Menikah') ? 'checked' : ''; ?>> Belum Menikah 
    <input type="radio" name="statusKeluarga" value="Menikah" <?= ($row1['statusKeluarga']=='Menikah') ? 'checked' : ''; ?>> Menikah 
    <br> 
 
    <span class="section-label">Hobi</span>
    <?php 
        $hobi_dr_db = $row1['hobi']; 
        $hobi_array = explode(',', $hobi_dr_db); 
        $semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"]; 
 
        foreach ($semua_hobi as $hobi) { 
            $is_checked = in_array($hobi, $hobi_array) ? 'checked' : ''; 
            echo "<input type='checkbox' name='hobi[]' value='$hobi' $is_checked>"; 
            echo "<label>$hobi</label>"; 
        } 
    ?> 
 
    <br> 
    Email: 
    <input type="email"  name="email" id="email"  value="<?php echo $row1['email']?>"> 
    <br> 
      
<input type="Submit" id="Submit" value="Update Data"> 
<input type="hidden" name="id" value ="<?php echo $id ?>"> 
</form> 
</body> 
</html>