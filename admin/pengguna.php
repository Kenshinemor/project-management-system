<?php 
    session_start(); 
    $master="Pengguna";
    $link="pengguna";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>Pengguna</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">

<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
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

    if(isset($_POST['tambah'])){

        $namafolder="images/pengguna/"; //tempat menyimpan file

        $gambar = $namafolder . basename($_FILES['nama_file']['name']);
        $gambarx = basename($_FILES['nama_file']['name']);
        $password = hash("sha256", $_POST['password']);
        
        if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)) {

                $sqlgsf = "INSERT INTO pengguna VALUES(null,  '$_POST[nama]', '$_POST[nik]', '$_POST[keahlian]', '$_POST[alamat]', '$_POST[hp]', '$_POST[email]', '$gambarx', '$_POST[username]', '$password', '$_POST[tahun]')";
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

        $namafolder="images/pengguna/"; //tempat menyimpan file

        $gambar = $namafolder . basename($_FILES['nama_file']['name']);
        $gambarx = basename($_FILES['nama_file']['name']);
        $password = hash("sha256", $_POST['password']);
        
        if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)) {
        
                $sqlgsf = "UPDATE pengguna SET nik_pengguna = '$_POST[nik]', nama_pengguna = '$_POST[nama]', idp_keahlian = '$_POST[keahlian]', foto_pengguna = '$gambarx', tahunmasuk_pengguna = '$_POST[tahun]', username_pengguna = '$_POST[username]', password_pengguna = '$password', alamat_pengguna = '$_POST[alamat]', hp_pengguna = '$_POST[hp]' WHERE id_pengguna = '$_POST[id]'";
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
        }else{
                $sqlgsf = "UPDATE pengguna SET nik_pengguna = '$_POST[nik]', nama_pengguna = '$_POST[nama]', idp_keahlian = '$_POST[keahlian]', tahunmasuk_pengguna = '$_POST[tahun]', username_pengguna = '$_POST[username]', password_pengguna = '$password', alamat_pengguna = '$_POST[alamat]', hp_pengguna = '$_POST[hp]' WHERE id_pengguna = '$_POST[id]'";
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
        $sqlgsf = "DELETE FROM pengguna WHERE id_pengguna = '$_GET[id]'";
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
                        <li class="breadcrumb-item active">pengguna</li>
                    </ul>
                </div>            
                
            </div>
        </div>
        
        <button class="btn btn-primary btn-round" type="button" data-toggle="modal" data-target="#largeModal">
            <i class="zmdi zmdi-plus"></i> &nbsp;<b style="text-transform:uppercase;">TAMBAH <?php echo $master; ?></b>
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
                                        <th colspan="2">Nama</th>
                                        <th>Keahlian</th>
                                        <th>HP</th>
                                        <th>Email</th>
                                        <th>Alamat</th>
                                        <th>Tahun Masuk</th>
                                        <th>username</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                               
                                <tbody>
                                    <?php
                                        $no=0;
                                        $sqlx = mysqli_query($con, "SELECT * FROM pengguna, keahlian WHERE id_keahlian = idp_keahlian ORDER BY id_pengguna DESC");
                                        while($datax = mysqli_fetch_array($sqlx)){
                                            $no++;
                                    ?>
                                    <tr>
                                        <td width="30px" align="center"><?php echo $no; ?></td>
                                        <td width="50px"><div class="media-object"><img src="images/pengguna/<?php echo $datax['foto_pengguna']; ?>" alt="" width="50px" height="50px" class="rounded-circle"></div></td>
                                        <td><b><?php echo $datax['nama_pengguna']; ?></b><br><?php echo $datax['nik_pengguna']; ?></td>
                                        <td><?php echo $datax['nama_keahlian']; ?></td>
                                        <td><?php echo $datax['hp_pengguna']; ?></td>
                                        <td><?php echo $datax['email_pengguna']; ?></td>
                                        <td><?php echo $datax['alamat_pengguna']; ?></td>
                                        <td><?php echo $datax['tahunmasuk_pengguna']; ?></td>
                                        <td><?php echo $datax['username_pengguna']; ?></td>
                                        <td width="70px">
                                            <a href="#" data-toggle="modal" data-target="#largeModal<?php echo $datax['id_pengguna']; ?>" class="button button-small" title="Edit">
                                                <font color="black"><i class="zmdi zmdi-edit"></i></font>
                                            </a>&nbsp;
                                            <a href="<?php echo $link; ?>.php?hapus=&id=<?php echo $datax['id_pengguna']; ?>" class="button button-small" title="Delete" onClick="javascript: return confirm('Apakah Anda Yakin?');">
                                                <font color="black"><i class="zmdi zmdi-delete"></i></font>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
    </div>
</section>
<div class="modal fade" id="largeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">TAMBAH <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" action="#" method="POST" enctype="multipart/form-data">
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">NIK</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan NIK" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Pengguna</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama Pengguna" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Keahlian</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="keahlian" required/>
                                        <?php
                                            $sqlx = mysqli_query($con, "SELECT * FROM keahlian ORDER BY nama_keahlian ASC");
                                            while($data = mysqli_fetch_array($sqlx)){
                                        ?>
                                        
                                    <option value="<?php echo $data['id_keahlian']; ?>"><?php echo $data['nama_keahlian']; ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">HP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input  type="tel" pattern='^\+?\d{0,13}' id="hp"  name="hp" class="form-control" placeholder="Masukkan Nomor HP" required/>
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
                            <label for="email_address_2">Foto</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg" value="default.png" class="form-control" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tahun Masuk</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="tahun" name="tahun" class="form-control" placeholder="Masukkan Tahun Masuk" required/>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Username</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="password_2">Password</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Passowrd" required/>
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

<?php
    $sqlxz = mysqli_query($con, "SELECT * FROM pengguna, keahlian WHERE id_keahlian = idp_keahlian ORDER BY id_pengguna DESC");
    while($dataxz = mysqli_fetch_array($sqlxz)){
?>
<div class="modal fade" id="largeModal<?php echo $dataxz['id_pengguna']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">UBAH <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" accept="#" enctype="multipart/form-data">
                    <input type="hidden" id="id" name="id" value="<?php echo $dataxz['id_pengguna']; ?>" required/>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">NIK</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input  type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan NIK" value="<?php echo $dataxz['nik_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Pengguna</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama Pengguna" value="<?php echo $dataxz['nama_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Keahlian</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="keahlian" required/>
                                        <?php
                                            $sqlxd = mysqli_query($con, "SELECT * FROM keahlian ORDER BY nama_keahlian ASC");
                                            while($dataxd = mysqli_fetch_array($sqlxd)){
                                        ?>
                                        
                                    <option value="<?php echo $dataxd['id_keahlian']; ?>"><?php echo $dataxd['nama_keahlian']; ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">HP</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="tel" pattern='^\+?\d{0,13}' id="hp" name="hp" class="form-control" placeholder="Masukkan Nomor HP" value="<?php echo $dataxz['hp_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Email</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Email" value="<?php echo $dataxz['email_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Alamat</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan Alamat" required/><?php echo $dataxz['alamat_pengguna']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Foto</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tahun Masuk</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="tahun" name="tahun" class="form-control" placeholder="Masukkan Tahun Masuk" value="<?php echo $dataxz['tahunmasuk_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Username</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username" value="<?php echo $dataxz['username_pengguna']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="password_2">Password</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Passowrd" required/>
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


<script src="assets/bundles/libscripts.bundle.js"></script> 
<script src="assets/bundles/vendorscripts.bundle.js"></script> 

 
<script src="assets/bundles/datatablescripts.bundle.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>

<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/tables/jquery-datatable.js"></script>
</body>
</html>