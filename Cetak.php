<html>
<head>
  <title>Stock Barang</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
</head>

<body>
<div class="container">
			<h2>Data Masukan</h2>
			<h4>Lantai 1 Pria Zona 2</h4>
				<div class="data-tables datatable-dark">
					
    <table class="table" id="mauexport">
     <thead>
     	<tr>
     	 <th>No</th>
     	 <th>Nama</th>
     	 <th>Nomor</th>
     	 <th>Umur</th>
     	 <th>Masukan</th>
         <th>Gam</th>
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
          <td><?php echo $tampil['file'];?></td>
          <td><img Src="file/<?php echo $tampil['file'];?>" width="100px" heigth="100px"></td>
          <td><?php echo $tampil['rating'];?></td>
          <td><?php echo $tampil['date'];?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
					
				</div>
</div>
	
<script>
$(document).ready(function() {
    $('#mauexport').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copy','csv','excel', 'pdf', 'print'
        ]
    } );
} );

</script>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>

	

</body>

</html>