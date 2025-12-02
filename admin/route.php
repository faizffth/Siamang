<?php
$p=$_GET['p'];


switch ($p){
    case 'pegawai':require_once "pegawai.php"; break;
    case 'gantipw':require_once "gantipassword.php"; break;

    case 'mhs':require_once "mahasiswa.php"; break;
    case 'add_mhs':require_once "tambah_mhs.php"; break;
    case 'editMhs':require_once "edit_mhs.php"; break;
    case 'detailMhs':require_once "detail_mhs.php"; break;
    case 'hapusMhs':require_once "hapus_mhs.php"; break;

    case 'dosen':require_once "dosen.php"; break;
    case 'add_dosen':require_once "tambah_dosen.php"; break;
    case 'editDosen':require_once "edit_dosen.php"; break;
    case 'detailDosen':require_once "detail_dosen.php"; break;
    case 'hapusDosen':require_once "hapus_dosen.php"; break;

    default:
    require "dasboard.php";
    break;
}
?>
