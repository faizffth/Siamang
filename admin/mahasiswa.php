<?php
require_once "../config.php";
$data=$db->query("select * from mhs");
$key=$_POST['key'];
$category = $_POST['category'];

if($_POST['cari']){
  if($category=="prodi"){
    if($key=="INF"){
      $prodi=1;
    }
    $sql="select * from mhs where $category like '%$prodi%'";
  }else {
    $sql="select * from mhs where $category like '%$key%'";
  }
}else{
  $sql="select * from mhs";
}
$data=$db->query($sql);
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Dashboard mahasiswa</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard Mahasiswa</li>
                </ol>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <!--begin::Card Header-->
                  <div class="card-header">
                    <!--begin::Card Title-->
                    <h3 class="card-title"></h3><br>
                    
                    <!--end::Card Title-->
                    <!--begin::Card Toolbar-->
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                  <!--begin::Card Body-->
                  <div class="card-body">
                    <?php
                    if (isset($_POST['cari'])) {
                      $jml = $data->num_rows;
                      echo "<p><i>Ditemukan $jml data dengan kata kunci <b>$key</b> pada kategori <b>$category</b>.</i></p>";
                    }else{
                       echo "<p><i>Tidak ditemukan data dengan kata kunci <b>$key</b> pada kategori <b>$category</b>.</i></p>";
                    }
                    ?>
                    <tr><td><a href="./?p=add_mhs" class="btn btn-primary">Tambah Mahasiswa</a></td></tr>
                    <table class="table table-striped table-hover">
                      <form method="post" action="#">
                        <input type='text' name='key' placeholder='Masukkan Kata Kunci' value='<?=$key?>'>
                        <select name='category'>
                          <option value ='nim' <?php if($category=="nim") echo"selected"; ?>>NIM </option>
                          <option value ='nama' <?php if($category=="nama") echo"selected"; ?>>NAMA </option>
                          <option value ='gender' <?php if($category=="gender") echo"selected"; ?>>JENIS KELAMIN </option>
                          <option value ='prodi' <?php if($category=="prodi") echo"selected"; ?>>PRODI </option>
                        </select>
                        <input type='submit' name='cari' value='search' class='btn btn-default'>
                      </form>
                      <thead>
                        <tr><th>No</th><th>NIM</th><th>Nama</th><th>Jenis Kelamin</th><th>Prodi</th><th>Opsi</th></tr>
                      </thead>
                      <tbody>
                        <?php
                        if ($data->num_rows == 0) {
                          echo "<tr><td colspan='6' align='center'><i>Tidak ada data mahasiswa sesuai kriteria</i></td></tr>";
                        } else {
                          $no=1;
                        foreach ($data as $d) {
                          $no++;

                          if ($d ['prodi']==1){
                            $prodi = "INF";
                        }elseif ($d ['prodi']==2){
                          $prodi = "ARS";
                        }elseif ($d ['prodi']==3){
                          $prodi = "ILK";
                        }else{
                          $prodi = "Tidak diketahui";
                        }
                        echo"<tr><td>$no</td><td>$d[nim]</td><td>$d[nama]</td><td>$d[gender]</td><td>$prodi</td>
                        <td>
                        <a href='./?p=detailMhs&id=$d[id]' class='btn btn-x5 btn-primary'>Detail</a>
                        <a href='./?p=editMhs&id=$d[id]' class='btn btn-x5 btn-warning'>Edit</a>
                        <a href='./?p=hapusMhs&id=$d[id]' class='btn btn-x5 btn-danger'>Delete</a>
                        </td>
                        </tr>";
                      }
                    }
                        ?>
                      </tbody>
                    </table>
                    <!--begin::Row-->
                    <div class="row">
                      <!--begin::Col-->
                      <div class="col-md-3">
                       
                        <h1></h1>
                         
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>