<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Dashboard Mahasiswa</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard Mahasiswa</li>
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
              <h3 class="card-title">Tambah Mahasiswa</h3>
            </div>

            <?php
            date_default_timezone_set('Asia/Jakarta');

            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $nim = $nama = $jk = $alamat = $prodi = "";

            if (isset($_POST['simpan'])) {
              $nim    = $_POST['nim'];
              $nama   = $_POST['nama'];
              $jk     = $_POST['jk'];
              $alamat = $_POST['alamat'];
              $prodi  = $_POST['prodi'];
              $waktu  = date("Y-m-d H:i:s");

              require_once "../config.php";
              
              if ($db->connect_error) {
                die("<div class='alert alert-danger'>Koneksi database gagal: " . $db->connect_error . "</div>");
              }
              
              $sql = "INSERT INTO mhs (nim, nama, gender, alamat, prodi, waktu)
                      VALUES ('$nim', '$nama', '$jk', '$alamat', '$prodi', '$waktu')";
            
              $tes = $db->query($sql);

              if ($tes) {
                echo "<div class='alert alert-success'>
                        Data berhasil disimpan.<br>
                        <a href='./?p=mhs'>Lihat Data</a>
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
                  <td>NIM</td>
                  <td><input type="number" name="nim" class="form-control" value="<?=$nim?>"></td>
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
                  <td>Program Studi</td>
                  <td>
                    <select class="form-control" name="prodi">
                      <option></option>
                      <option value="1" <?php if($prodi=="1") echo "selected"; ?>>Informatika</option>
                      <option value="2" <?php if($prodi=="2") echo "selected"; ?>>Arsitektur</option>
                      <option value="3" <?php if($prodi=="3") echo "selected"; ?>>Ilmu Lingkungan</option>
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
