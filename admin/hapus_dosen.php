<?php
$idx=$_GET['id'];
require_once"../config.php";
$sql = "delete from dosen where id='$idx'";
if($db->query($sql)) {
    echo"<script>alert('Data Berhasil DIhapus');
    window.location.href='./?p=dosen';</script>";
} else{
    echo"<script>alert('Data Gagal DIhapus');
    window.location.href='./?p=dosen';</script>";
}
?>