<?php
header("content-type:application/vnd-ms-excel");
header("content-disposition:attachement;filename=Data Toilet Wanita Lantai 2 Zona 4.xls");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <title>Document</title>
</head>
<body>
    <h1>Data Toilet Wanita Lantai 2 Zona 4</h1>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>No. Hp</th>
            <th>Umur</th>
            <th>Masukan</th>
            <th>Foto</th>
            <th>Rating</th>
        </tr>
        <?php
        include "koneksi.php";
        $no=1;
        $ambil = mysqli_query($koneksi,"select * from lt2w4");
        while ($tampil = mysqli_fetch_array($ambil)){
            $no++;
        ?>
        <tr>
          <td><?php echo $tampil['id'];?></td>
          <td><?php echo $tampil['nama'];?></td>
          <td><?php echo $tampil['no'];?></td>
          <td><?php echo $tampil['umur'];?></td>
          <td><?php echo $tampil['masukan'];?></td>
          <td><img Src="foto/<?php echo $tampil['file'];?>"></td>
          <td><?php echo $tampil['rating'];?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>