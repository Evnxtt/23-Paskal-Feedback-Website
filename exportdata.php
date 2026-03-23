<html>
<head>
  <title>Stock Barang</title>
</head>

<body>
<div class="container">
			<h2>Data Masukan</h2>
			<h4>Lantai 1 Pria Zona 2</h4>
            <form action="proses.php" method="post">
                <button type="submit" name="export">Cetak</button>
            </form>
				<div class="data-tables datatable-dark">
					
    <table>
     <thead>
     	<tr>
     	 <th>No</th>
     	 <th>Nama</th>
     	 <th>Nomor</th>
     	 <th>Umur</th>
     	 <th>Masukan</th>
         <th>Gambar</th>
         <th>Rating</th>
         <th>Tanggal & Waktu</th>
     	</tr>
     </thead>
     <tbody>
        <?php
        include "koneksi.php";
        $no=1;
        if (isset($_POST['cari'])){
            $awal = mysqli_real_escape_string($koneksi, $_POST['tgl_mulai']);
            $akhir = mysqli_real_escape_string($koneksi, $_POST['tgl_selesai']);
            $ambil = mysqli_query($koneksi,"select * from paskal WHERE tgl BETWEEN '$awal' AND '$akhir'");
        }else{
        $ambil = mysqli_query($koneksi,"select * from paskal");
        }
        while ($tampil = mysqli_fetch_array($ambil)){
            $no++;
        ?>
        <tr>
          <td><?php echo $tampil['id'];?></td>
          <td><?php echo $tampil['nama'];?></td>
          <td><?php echo $tampil['no'];?></td>
          <td><?php echo $tampil['umur'];?></td>
          <td><?php echo $tampil['masukan'];?></td>
          <td><img Src="file/<?php echo $tampil['file'];?>" width="100px" heigth="100px"></td>
          <td><?php echo $tampil['rating'];?></td>
          <td><?php echo $tampil['date'];?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
					
				</div>
</div>

</body>

</html>