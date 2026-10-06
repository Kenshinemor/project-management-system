<?php 
    session_start(); 
    $master="Portofolio";
    $link="portofolio";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>Portofolio</title>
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

        $namafolder="images/portofolio/"; //tempat menyimpan file

        $gambar = $namafolder . basename($_FILES['nama_file']['name']);
        $gambarx = basename($_FILES['nama_file']['name']);
        
        if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)) {

                $sqlgsf = "INSERT INTO portofolio VALUES(null, '$_POST[nama]', '$gambarx', '$_POST[kategori]', '$_POST[keterangan]')";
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

        $namafolder="images/portofolio/"; //tempat menyimpan file

        $gambar = $namafolder . basename($_FILES['nama_file']['name']);
        $gambarx = basename($_FILES['nama_file']['name']);
        $password = hash("sha256", $_POST['password']);
        
        if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)) {
        
                $sqlgsf = "UPDATE portofolio SET nama_portofolio = '$_POST[nama]', icon_portofolio = '$gambarx', idp_kategori = '$_POST[kategori]', keterangan_portofolio = '$_POST[keterangan]' WHERE id_portofolio = '$_POST[id]'";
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
                $sqlgsf = "UPDATE portofolio SET nama_portofolio = '$_POST[nama]', idp_kategori = '$_POST[kategori]', keterangan_portofolio = '$_POST[keterangan]' WHERE id_portofolio = '$_POST[id]'";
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
        $sqlgsf = "DELETE FROM portofolio WHERE id_portofolio = '$_GET[id]'";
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
                        <li class="breadcrumb-item active">Portofolio</li>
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
                                        <th width="30px">No.</th>
                                        <th colspan="2">Nama Portofolio</th>
                                        <th>Kategori</th>
                                        <th>Link</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $no=0;
                                        $sqlx = mysqli_query($con, "SELECT * FROM portofolio, kategori WHERE id_kategori = idp_kategori ORDER BY id_portofolio DESC");
                                        while($datax = mysqli_fetch_array($sqlx)){
                                            $no++;
                                    ?>
                                    <tr>
                                        <td width="30px" align="center"><?php echo $no; ?></td>
                                        <td width="35px"><div class="media-object"><img src="images/portofolio/<?php echo $datax['icon_portofolio']; ?>" alt="" width="35px" height="35px" class="rounded-circle"></div></td>
                                        <td><?php echo $datax['nama_portofolio']; ?></td>
                                        <td><?php echo $datax['nama_kategori']; ?></td>
                                        <td><?php echo $datax['keterangan_portofolio']; ?></td>
                                       <td width="70px">
                                            <a href="#" data-toggle="modal" data-target="#largeModal<?php echo $datax['id_portofolio']; ?>" class="button button-small" title="Edit">
                                                <font color="black"><i class="zmdi zmdi-edit"></i></font>
                                            </a>&nbsp;
                                            <a href="<?php echo $link; ?>.php?hapus=&id=<?php echo $datax['id_portofolio']; ?>" class="button button-small" title="Delete" onClick="javascript: return confirm('Apakah Anda Yakin?');">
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
                            <label for="email_address_2">Nama Protofolio</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama Portofolio" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Kategori</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="kategori" required/>
                                        <?php
                                            $sqlx = mysqli_query($con, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                            while($data = mysqli_fetch_array($sqlx)){
                                        ?>
                                        
                                    <option value="<?php echo $data['id_kategori']; ?>"><?php echo $data['nama_kategori']; ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Link</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Masukkan Link" required/></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Foto Portofolio</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg" class="form-control" required/>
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
    $sqlx = mysqli_query($con, "SELECT * FROM portofolio ORDER BY id_portofolio DESC");
    while($datax = mysqli_fetch_array($sqlx)){
?>
<div class="modal fade" id="largeModal<?php echo $datax['id_portofolio']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">TAMBAH <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" accept="#" enctype="multipart/form-data">
                    <input type="hidden" id="id" name="id" value="<?php echo $datax['id_portofolio']; ?>" required/>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Portofolio</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama portofolio" value="<?php echo $datax['nama_portofolio']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Kategori</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-groups">
                                <select class="form-control" name="kategori" multiple required/>
                                        <?php
                                            $sql = mysqli_query($con, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                            while($data = mysqli_fetch_array($sql)){
                                        ?>
                                    <option value="<?php echo $data['id_kategori']; ?>"><?php echo $data['nama_kategori']; ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Link</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Masukkan Link" required/><?php echo $datax['keterangan_portofolio']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Foto Portofolio</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="file" id="nama_file" name="nama_file" accept=".jpg,.jpeg" class="form-control">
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