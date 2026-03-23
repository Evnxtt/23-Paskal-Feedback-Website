<?php
// header("content-type:application/vnd-ms-excel");
// header("content-disposition:attachement;filename=Data Toilet Pria Lantai 1 Zona 2.xls");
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
    <center>
    <div id="invoice">
    <h1>Data Toilet Pria Lantai 1 Zona 2</h1>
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
        $ambil = mysqli_query($koneksi,"select * from paskal");
        while ($tampil = mysqli_fetch_array($ambil)){
            $no++;
        ?>
        <tr>
          <td><?php echo $tampil['id'];?></td>
          <td><?php echo $tampil['nama'];?></td>
          <td><?php echo $tampil['no'];?></td>
          <td><?php echo $tampil['umur'];?></td>
          <td><?php echo $tampil['masukan'];?></td>
          <td><img Src="file/<?php echo $tampil['file'];?>" width="200px" heigth="2 00px"></td>
          <td><?php echo $tampil['rating'];?></td>
        </tr>
        <?php } ?>
    </table>
    <button onclick="generatePDF()">Cetak</button>
    <script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
    <script src="cetak.js"></script>
    </div>
    </center>
</body>
</html>