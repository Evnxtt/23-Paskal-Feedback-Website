<!DOCTYPE html>
<html>
<head>
  <title>Tampil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  <link rel="stylesheet" href="tabel.css"/>
  <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>
  <center>
    <h1>Data Toilet Pria Lantai 1 Zona 2</h1>
  </center>
   <table class="table">
     <thead>
     	<tr>
     	 <th>Id</th>
     	 <th>Nama</th>
     	 <th>Nomor</th>
     	 <th>Umur</th>
     	 <th>Masukan</th>
         <th>Gambar</th>
         <th>Rating</th>
     	</tr>
     </thead>
     <tbody>
        <?php
        include "koneksi.php";
        $no=1;
        $ambil = mysqli_query($koneksi,"select * from lt1p2");
        while ($tampil = mysqli_fetch_array($ambil)){
            $no++;
        ?>
        <tr>
          <td><?php echo $tampil['id'];?></td>
          <td><?php echo $tampil['nama'];?></td>
          <td><?php echo $tampil['no'];?></td>
          <td><?php echo $tampil['umur'];?></td>
          <td><?php echo $tampil['masukan'];?></td>
          <td><img Src="https://carissacushion.online/file/<?php echo $tampil['file'];?>" width="100px" heigth="100px"></td>
          <td><?php echo $tampil['rating'];?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
    <center><a href="Clt1p2.php"><button type="button" class="btn btn-warning">Cetak</button></a>
    <a href="Admin.php"><button type="button" class="btn btn-warning">Kembali</button></a></center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</body>
</html>
