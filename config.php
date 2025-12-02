<?php
$db=new mysqli("localhost","root","","siamangdb");
if($db){
    echo"Koneksi Berhasil!!";
}else{
    echo"Koneksi Gagal!!";
}
?>