<?php
$con = mysqli_connect("localhost","root","","23paskal");

$output = '';
if(isset($_POST["export"]))
{

    $qry = "SELECT * FROM paskal";
    $res = mysqli_query($con,$qry);
    
    if(mysqli_num_rows($res)>0){
        $output .= '
        <style type="text/css">
        img { 
            width:50px;
            height:50px;}
            table {
                border-collapse: collapse;
                width: 100%;
              }
        .gambar{ 
            width:50px;
            height:50px;
        }
        tr{
            height : 500px;
            width : 500px;
        }
        td{
            height : 500px;
            width : 500px;
        }
        </style>
                <table border="1" id="example">
                <thead>
                    <th style="width:200px;">No</th>
                    <th style="width:200px;">Nama</th>
                    <th style="width:200px;">Nomor</th>
                    <th style="width:200px;">Umur</th>
                    <th style="width:200px;">Masukan</th>
                    <th>Gambar</th>
                    <th style="width:200px;">Rating</th>
                    <th style="width:200px;">Tanggal & Waktu</th>
                </thead>
                <tbody>
                ';
                while($data=mysqli_fetch_array($res))
                {
                    $no=$data['id'];
                    $nama=$data['nama'];
                    $nomor=$data['no'];
                    $umur=$data['umur'];
                    $masukan=$data['masukan'];
                    @$file=$data['file'];
                    $rating=$data['rating'];
                    $date=$data['date'];

        $output .= '
                    <tr>
                        <td>'.$no.'</td>
                        <td>'.$nama.'</td>
                        <td>'.$nomor.'</td>
                        <td>'.$umur.'</td>
                        <td>'.$masukan.'</td>
                        <td><img Src="http://localhost/23paskal/file/'.$file.'" class="gambar"></td>
                        <td>'.$rating.'</td>
                        <td>'.$date.'</td>
                    </tr>
                    '; 
                }
        $output .= '</tbody></table>';
        header('Content-Type: application/force-download');
        header('Content-Disposition: attachment; filename=Export.xls');
        header('Content-Transfer-Encoding: BINARY');

        echo $output;
    }
    else{
        echo'<script type="text/javascript">alert("gagal");
        window.location.href="exportdata.php";
        </script>';
    }
}


?>