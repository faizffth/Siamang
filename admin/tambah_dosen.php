<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Dashboard Dosen</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard Dosen</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Tambah Dosen</h3>
            </div>

            <?php
            date_default_timezone_set('Asia/Jakarta');

            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $nidn = $nama = $jk = $alamat = $matkul = "";

            if (isset($_POST['simpan'])) {
              $nidn    = $_POST['nidn'];
              $nama   = $_POST['nama'];
              $jk     = $_POST['jk'];
              $alamat = $_POST['alamat'];
              $matkul  = $_POST['matkul'];
              $waktu  = date("Y-m-d H:i:s");

              require_once "../config.php";
              
              if ($db->connect_error) {
                die("<div class='alert alert-danger'>Koneksi database gagal: " . $db->connect_error . "</div>");
              }
              
              $sql = "INSERT INTO dosen (nidn, nama, gender, alamat, matkul, waktu)
                      VALUES ('$nidn', '$nama', '$jk', '$alamat', '$matkul', '$waktu')";
            
              $tes = $db->query($sql);

              if ($tes) {
                echo "<div class='alert alert-success'>
                        Data berhasil disimpan.<br>
                        <a href='./?p=dosen'>Lihat Data</a>
                      </div>";
              } else {
                echo "<div class='alert alert-danger'>
                      Gagal menyimpan data: " . $db->error . "
                      </div>";
              }
            }
            ?>

            <form method="post" action="">
              <table>
                <tr>
                  <td>NIDN</td>
                  <td><input type="number" name="nidn" class="form-control" value="<?=$nidn?>"></td>
                </tr>
                <tr>
                  <td>Nama Lengkap</td>
                  <td><input type="text" name="nama" class="form-control" value="<?=$nama?>"></td>
                </tr>
                <tr>
                  <td>Jenis Kelamin</td>
                  <td>
                    <input type="radio" name="jk" value="L" id="jkL" <?php if($jk=="L") echo "checked"; ?>>
                    <label for="jkL">Laki-laki</label>
                    <input type="radio" name="jk" value="P" id="jkP" <?php if($jk=="P") echo "checked"; ?>>
                    <label for="jkP">Perempuan</label>
                  </td>
                </tr>
                <tr>
                  <td valign="top">Alamat</td>
                  <td><textarea name="alamat" class="form-control" style="width:300px"><?=$alamat?></textarea></td>
                </tr>
                <tr>
                  <td>Mata Kuliah</td>
                  <td>
                    <select class="form-control" name="matkul">
                      <option></option>
                      <option value="1" <?php if($matkul=="1") echo "selected"; ?>>Pemrograman Web</option>
                      <option value="2" <?php if($matkul=="2") echo "selected"; ?>>Pemrograman Berorientasi Objek</option>
                      <option value="3" <?php if($matkul=="3") echo "selected"; ?>>Pemrograman Berbasis Platform</option>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td></td>
                  <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
                </tr>
              </table>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>
