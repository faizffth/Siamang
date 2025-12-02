 <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Ganti Password</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Ganti Password</li>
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
                    <h3 class="card-title"></h3>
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
                      <div class="col-md-6"><div id="sidebar-color-code" class="w-100"></div></div>

                      <form method ="post" action="#">
                        <table>
                            <tr><td>Password Lama</td></tr>
                            <td><input type= "password" name="pwlama" require class="form_control"> </td></tr>
                            <tr><td>Password Baru</td></tr>
                            <td><input type= "password" name="pwbaru1" require class="form_control"> </td></tr>
                            <tr><td>Ulangi Password Baru</td></tr>
                            <td><input type= "password" name="pwbaru2" require class="form_control"> </td></tr>
                            <tr><td><input type="submit" name=btnsimpan class="btn btn-primary" value="Simpan"></td></tr>
                        </table>
                    
                      </form>
                      <!--end::Col-->
                    </div>
                    <?php
                    if($_POST['btnsimpan']){
                        $pwbaru1=$_POST['pwbaru1'];
                        $pwbaru2=$_POST['pwbaru2'];

                        if($pwbaru1!=$pwbaru2){
                            echo"<script> alert('Password anyare bedaa WOYY!'); </script>";
                        }
                        else{
                            echo"<script> alert('Oke sip Password anyare wis dadi!!'); </script>";
                        }
                    }?>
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