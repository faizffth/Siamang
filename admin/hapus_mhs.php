<?php
$idx=$_GET['id'];
require_once"../config.php";
$sql = "delete from mhs where id='$idx'";
if($db->query($sql)) {
    echo"<script>alert('Data Berhasil DIhapus');
    window.location.href='./?p=mhs';</script>";
} else{
    echo"<script>alert('Data Gagal DIhapus');
    window.location.href='./?p=mhs';</script>";
}
?>