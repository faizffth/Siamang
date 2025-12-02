<?php
$idx=$_GET['id'];
require_once "../config.php";

$sql="select * from dosen where id='$idx'";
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
              <div class="col-sm-6"><h3 class="mb-0">Detail Dosen</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Detail Dosen</li>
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
                    <h3 class="card-title">Dosen</h3>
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
 
                    <!--begin::Row-->
                    <div class="row">
                     
                      <!--begin::Col-->
                      <div class="col-md-3">
                        <iu></iu>
                      </div>
                      <!--end::Col-->
                      <!--begin::Col-->


                      <div class="col-md-6">
                        <div id="sidebar-color-code" class="w-100">
                            <table class="table table-bordered">
<?php
foreach($data as $d) {
    if ($d['gender']=="L") {
        $jk="laki-laki";
    } else {
        $jk="perempuan";
    }

    switch ($d['matkul']){
        case '1': $matkul="Pemrograman Web"; break;
        case '2': $matkul="Pemrograman Berorientasi Objek"; break;
        case '3': $matkul="Pemrograman Berbasis Platform"; break;

        default:
        $matkul = "tidak di temukan";
        break;
    }
    echo"<tr><td>NIDN</td><td>$d[nidn]</td></tr>";
    echo"<tr><td>NAMA</td><td>$d[nama]</td></tr>";
    echo"<tr><td>JENIS KELAMIN</td><td>$jk</td></tr>";
    echo"<tr><td>ALAMAT</td><td>$d[alamat]</td></tr>";
    echo"<tr><td>MATA KULIAH</td><td>$matkul</td></tr>";
}
?>
</table>
<a href="javascript:history.back(-1)" class="btn btn-secondary">Kembali</a>

                        </div>
                    </div>
                      <!--end::Col-->
                    </div>
                    <!--end::Row-->
                  </div>
                  <!--end::Card Body-->
                  
                </div>
                <!--end::Card-->
                
               
                  <!--begin::Card Footer-->
                  <div class="card-footer">
                   
                  </div>
                  <!--end::Card Footer-->
                </div>
                <!--end::Card-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>