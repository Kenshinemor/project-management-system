<?php 
    session_start(); 
    $master="Permintaan Aplikasi";
    $link="permintaan";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>Permintaan Aplikasi</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="assets/plugins/multi-select/css/multi-select.css">
<link rel="stylesheet" href="assets/plugins/bootstrap-select/css/bootstrap-select.css" />

<link  rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/color_skins.css">

</head>
<body class="theme-black">
<!-- loading -->
<div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="assets/images/logo1.png" width="48" height="48" alt="Cleverlabs"></div>
        <p>Mohon Menunggu...</p>        
    </div>
</div>

<?php 
    include "header.php"; 
    include "koneksi.php";

    if(isset($_POST['proses'])){


                
        $sqlgsf = "UPDATE permintaan SET status_pelanggan = '1' WHERE id_permintaan = '$_POST[id]'";
        $ceks = mysqli_query($con, $sqlgsf);
    
        $sqlgsfh = "INSERT INTO proyek VALUES(null, '$_POST[id]', '$_POST[namaaplikasi]', '$_POST[tanggalmulai]', '$_POST[lama]', '$_POST[deadline]', '$_POST[harga]', null, null, '0')";
        $cek = mysqli_query($con, $sqlgsfh);

        if($cek && $ceks){
        ?>
            <script type="text/javascript">
                window.location.href = "<?php echo $link; ?>.php?sukses=Ditambah";
            </script>
        <?php
        }else{
        ?>
            <script type="text/javascript">
                window.location.href = "<?php echo $link; ?>.php?gagal=Ditambah";
            </script>
        <?php
        }
        	
    }

    if(isset($_POST['tambah'])){
                
            $platform = implode(',', $_POST['platform']);

            $namafolder="images/KTP/"; //tempat menyimpan file

            $gambar = $namafolder . basename($_FILES['nama_file']['name']);
            $gambarx = basename($_FILES['nama_file']['name']);

            if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)){

                $sqlgsf = "INSERT INTO permintaan VALUES(null,  '$_POST[nama]', '$_POST[hp]', '$_POST[email]', '$_POST[alamat]', '$gambarx' , '$_POST[namaaplikasi]', '$platform', '$_POST[tujuan]', '$_POST[pengguna]',  '$_POST[fitur]',  '$_POST[deskripsi]', '0')";
                $cek = mysqli_query($con, $sqlgsf);
                if($cek){
                ?>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?sukses=Ditambah";
                    </script>
                <?php
                }else{
                ?>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?gagal=Ditambah";
                    </script>
                <?php
                }
        	}
    }

    if(isset($_POST['ubah'])){

    	$platform = implode(',', $_POST['platform']);

        $namafolder="images/pengguna/"; //tempat menyimpan file

        $gambar = $namafolder . basename($_FILES['nama_file']['name']);
        $gambarx = basename($_FILES['nama_file']['name']);
        $password = hash("sha256", $_POST['password']);
        
            if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)){
                    $sqlgsf = "UPDATE permintaan SET nama_pelanggan = '$_POST[nama]', hp_pelanggan = '$_POST[hp]', email_pelanggan = '$_POST[email]', alamat_pelanggan = '$_POST[alamat]', ktp_pelanggan = '$gambarx', namaaplikasi_pelanggan = '$_POST[namaaplikasi]', platform_pelanggan = '$platform', tujuan_pelanggan = '$_POST[tujuan]' , pengguna_pelanggan = '$_POST[pengguna]', fitur_pelanggan = '$_POST[fitur]', deskripsi_pelanggan = '$_POST[deskripsi]' WHERE id_permintaan = '$_POST[id]'";
                    $cek = mysqli_query($con, $sqlgsf);
                    if($cek){
                    ?>
                        <script type="text/javascript">
                            window.location.href = "<?php echo $link; ?>.php?sukses=Dirubah";
                        </script>
                    <?php
                    }else{
                    ?>
                        <script type="text/javascript">
                            window.location.href = "<?php echo $link; ?>.php?gagal=Dirubah";
                        </script>  
                    <?php
                    }
        
            }else {
                $sqlgsf = "UPDATE permintaan SET nama_pelanggan = '$_POST[nama]', hp_pelanggan = '$_POST[hp]', email_pelanggan = '$_POST[email]', alamat_pelanggan = '$_POST[alamat]', namaaplikasi_pelanggan = '$_POST[namaaplikasi]', tujuan_pelanggan = '$_POST[tujuan]', platform_pelanggan = '$platform', pengguna_pelanggan = '$_POST[pengguna]', fitur_pelanggan = '$_POST[fitur]', deskripsi_pelanggan = '$_POST[deskripsi]' WHERE id_permintaan = '$_POST[id]'";
                $cek = mysqli_query($con, $sqlgsf);
                if($cek){
                ?>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?sukses=Dirubah";
                    </script>
                <?php
                }else{
                ?>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?gagal=Dirubah";
                    </script>  
                <?php
                }
            }
    }
    if(isset($_GET['hapus'])){
        $sqlgsf = "DELETE FROM permintaan WHERE id_permintaan = '$_GET[id]'";
        $cek = mysqli_query($con, $sqlgsf);
        if($cek){
        ?>
            <script type="text/javascript">
                window.location.href = "<?php echo $link; ?>.php?sukses=Dihapus";
            </script>
        <?php
        }else{
        ?>
            <script type="text/javascript">
                window.location.href = "<?php echo $link; ?>.php?gagal=Dihapus";
            </script> 
        <?php
        }
    }
?>

<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-5 col-md-5 col-sm-12">
                    <h2><b style="text-transform:uppercase;"><?php echo $master; ?></b></h2>
                    <ul class="breadcrumb padding-0">
                        <li class="breadcrumb-item"><a href="index.php"><i class="zmdi zmdi-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Data</a></li>
                        <li class="breadcrumb-item active">Permintaan Aplikasi</li>
                    </ul>
                </div>            
                
            </div>
        </div>
        
        <button class="btn btn-danger btn-round" type="button" data-toggle="modal" data-target="#largeModal">
            <i class="zmdi zmdi-plus"></i> &nbsp;<b style="text-transform:uppercase;">TAMBAH PERMINTAAN</b>
        </button>
        
        
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>Data</strong> <?php echo $master; ?> </h2>
                        
                    </div>
                    <div class="body">


                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>KTP</th>
                                        <th>Nama Pelanggan</th>
                                        <th>No HP</th>
                                        <th>Email</th>
                                        <th>Alamat</th>
                                        <th>Nama Aplikasi</th>
                                        <th>Platform</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <?php
                                        $no=0;
                                        $sqlx = mysqli_query($con, "SELECT * FROM permintaan WHERE status_pelanggan = '0' ORDER BY id_permintaan ASC");
                                        while($datax = mysqli_fetch_array($sqlx)){
                                            $no++;
                                    ?>
                                    <tr>
                                        <td width="30px" align="center"><?php echo $no; ?></td>
                                        <td width="50px"><div class="media-object"><img src="images/KTP/<?php echo $datax['ktp_pelanggan']; ?>" alt="" width="50px" height="50px" class="rounded-square"></div></td>
                                        <td><?php echo $datax['nama_pelanggan']; ?></td>
                                        <td><?php echo $datax['hp_pelanggan']; ?></td>
                                        <td><?php echo $datax['email_pelanggan']; ?></td>
                                        <td><?php echo $datax['alamat_pelanggan']; ?></td>
                                        <td><?php echo $datax['namaaplikasi_pelanggan']; ?></td>
                                        <td><?php echo $datax['platform_pelanggan']; ?></td>
                                        <td width="70px">
                                            <a href="#" data-toggle="modal" data-target="#largeModal<?php echo $datax['id_permintaan']; ?>" class="button button-small" title="Edit">
                                                <font color="black"><i class="zmdi zmdi-edit"></i></font>
                                            </a>&nbsp;
                                            <a href="<?php echo $link; ?>.php?hapus=&id=<?php echo $datax['id_permintaan']; ?>" class="button button-small" title="Delete" onClick="javascript: return confirm('Apakah Anda Yakin?');">
                                                <font color="black"><i class="zmdi zmdi-delete"></i></font>
                                            </a>&nbsp;
                                            <a href="#" data-toggle="modal" data-target="#detailModal<?php echo $datax['id_permintaan']; ?>" class="button button-small" title="Proses">
                                                <font color="red"><i class="zmdi zmdi-forward"></i></font>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                <tbody>
                                    
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- Tambah -->
<div class="modal fade" id="largeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">TAMBAH <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" action="permintaan.php" method="POST" enctype="multipart/form-data">
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Pelanggan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Pelanggan" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">HP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="hp" name="hp" class="form-control" placeholder="Masukkan Nomor HP" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Email</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Email" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Alamat</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan Alamat" required/></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">KTP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg" class="form-control" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="namaaplikasi" name="namaaplikasi" class="form-control" placeholder="Masukan Nama Aplikasi" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Platform</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="platform[]" multiple required/>
                                    <option>Website</option>
                                    <option>Mobile</option>
                                    <option>Desktop</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tujuan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="tujuan" name="tujuan" class="form-control" placeholder="Masukkan Tujuan pembuatan aplikasi" required/></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Pengguna</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="pengguna" name="pengguna" class="form-control" placeholder="Masukkan Pengguna aplikasi" required/></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Fitur</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="fitur" name="fitur" class="form-control" placeholder="Masukkan fitur yang dibutuhkan" required/></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">  
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Deskripsi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="deskripsi" name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi Aplikasi" required/></textarea>
                            </div>
                        </div>
                    </div>
                    
                    
            </div>
            <div class="modal-footer">
                <button type="submit" name="tambah" class="btn btn-primary btn-round waves-effect">SIMPAN</button>
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Ubah -->
<?php
    $sqlx = mysqli_query($con, "SELECT * FROM permintaan ORDER BY id_permintaan DESC");
    while($datax = mysqli_fetch_array($sqlx)){
?>

<div class="modal fade" id="largeModal<?php echo $datax['id_permintaan']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">Ubah <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
            	<form class="form-horizontal" action="permintaan.php" method="POST" enctype="multipart/form-data">
            		<input type="hidden" id="id" name="id" class="form-control" value="<?php echo $datax['id_permintaan']; ?>" required/>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Nama Pelanggan</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Pelanggan" value="<?php echo $datax['nama_pelanggan']; ?>" required/>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">HP</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <input type="text" id="hp" name="hp" class="form-control" placeholder="Masukkan Nomor HP" value="<?php echo $datax['hp_pelanggan']; ?>" required/>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Email</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Email" value="<?php echo $datax['email_pelanggan']; ?>" required/>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Alamat</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan Alamat" required/><?php echo $datax['alamat_pelanggan']; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">KTP</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg,.png" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Nama Aplikasi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <input type="text" id="namaaplikasi" name="namaaplikasi" class="form-control" placeholder="Masukan Nama Aplikasi" value="<?php echo $datax['namaaplikasi_pelanggan']; ?>" required/>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Platform</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-groups">
                          <select class="form-control" name="platform[]" multiple required/>
							<option value="Website" <?php if(preg_match('/\bWebsite\b/i', $datax['platform_pelanggan'])){ echo "selected"; } ?>>Website</option>
							<option value="Mobile" <?php if(preg_match('/\bMobile\b/i', $datax['platform_pelanggan'])){ echo "selected"; } ?>>Mobile</option>
							<option value="Desktop" <?php if(preg_match('/\bDesktop\b/i', $datax['platform_pelanggan'])){ echo "selected"; } ?>>Desktop</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Tujuan</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea type="email" id="tujuan" name="tujuan" class="form-control" placeholder="Masukkan Tujuan pembuatan aplikasi" required/><?php echo $datax['tujuan_pelanggan']; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Pengguna</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea type="email" id="pengguna" name="pengguna" class="form-control" placeholder="Masukkan Pengguna aplikasi" required/><?php echo $datax['pengguna_pelanggan']; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Fitur</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea type="email" id="fitur" name="fitur" class="form-control" placeholder="Masukkan fitur yang dibutuhkan" required/><?php echo $datax['fitur_pelanggan']; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">  
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Deskripsi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea type="email" id="deskripsi" name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi Aplikasi" required/><?php echo $datax['deskripsi_pelanggan']; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="ubah" class="btn btn-primary btn-round waves-effect">SIMPAN</button>
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>


<!-- detail -->
<?php
    $sqlx = mysqli_query($con, "SELECT * FROM permintaan ORDER BY id_permintaan DESC");
    while($datax = mysqli_fetch_array($sqlx)){
?>

<div class="modal fade" id="detailModal<?php echo $datax['id_permintaan']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">Detail <?php echo $master; ?></b></h4>
            </div>
                <div class="modal-body">
                	<form class="form-horizontal" action="permintaan.php" method="POST" enctype="multipart/form-data">
                		<input type="hidden" id="id" name="id" value="<?php echo $datax['id_permintaan']; ?>" required/>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Pelanggan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" value="<?php echo $datax['nama_pelanggan']; ?>" disabled/>
                                
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">HP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="hp" name="hp" class="form-control" placeholder="Masukkan Nomor HP" value="<?php echo $datax['hp_pelanggan']; ?>" disabled/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Email</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Email" value="<?php echo $datax['email_pelanggan']; ?>" disabled/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Alamat</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan Alamat" disabled/><?php echo $datax['alamat_pelanggan']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">KTP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <img src="images/KTP/<?php echo $datax['ktp_pelanggan']?>" style='width:200px; height:100px;'>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="namaaplikasi" name="namaaplikasi" class="form-control" placeholder="Masukan Nama Aplikasi" value="<?php echo $datax['namaaplikasi_pelanggan']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Platform</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="platform[]" multiple disabled/>
                                   <?php 
                                        $array = explode(',', $datax['platform_pelanggan']);
                                        foreach($array as $valued){
                                            echo "<option value='".$valued."' selected>".$valued."</option>";
                                        }
                                    ?>
                                    <option>Andoid</option>
                                    <option>Website</option>
                                    <option>Ios</option>
                                    <option>Desktop</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tujuan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="tujuan" name="tujuan" class="form-control" placeholder="Masukkan Tujuan pembuatan aplikasi" disabled/><?php echo $datax['tujuan_pelanggan']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Pengguna</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="pengguna" name="pengguna" class="form-control" placeholder="Masukkan Pengguna aplikasi" disabled/><?php echo $datax['pengguna_pelanggan']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Fitur</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="fitur" name="fitur" class="form-control" placeholder="Masukkan fitur yang dibutuhkan" disabled/><?php echo $datax['fitur_pelanggan']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">  
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Deskripsi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea type="email" id="deskripsi" name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi Aplikasi" disabled/><?php echo $datax['deskripsi_pelanggan']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tanggal Mulai</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="date" id="tanggalmulai" name="tanggalmulai" class="form-control" placeholder="Masukkan Tanggal Mulai"  value="" required/>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Lama Pembuatan (Hari)</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="number" id="lama" name="lama" class="form-control" placeholder="Masukkan Lama Pembuatan" value="" required/>
                            </div>
                        </div>
                    </div>
                   
                    
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tanggal Selesai</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="date" id="deadline" name="deadline" class="form-control" placeholder="Masukkan tanggal selesai" value="" required/>
                            </div>
                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Harga Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="harga" name="harga" class="form-control" placeholder="Masukkan Harga" required/>
                            </div>
                        </div>
                    </div>
                    
            </div>
            <div class="modal-footer">
                <button type="submit" name="proses" class="btn btn-danger btn-round waves-effect">PROSES</button>
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<script src="assets/bundles/libscripts.bundle.js"></script> 
<script src="assets/bundles/vendorscripts.bundle.js"></script> 

<script src="assets/bundles/datatablescripts.bundle.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="assets/plugins/multi-select/js/jquery.multi-select.js"></script>  



<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/tables/jquery-datatable.js"></script>
<script src="assets/js/pages/forms/advanced-form-elements.js"></script> 
</body>
</html>