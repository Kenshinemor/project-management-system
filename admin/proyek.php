<?php 
    session_start(); 
    $master="Proyek";
    $link="proyek";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title></title>
<link rel="icon" href="favicon.ico" type="image/x-icon">

<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
<link href="assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />

<link  rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/color_skins.css">
</head>
<body class="theme-black">
<!-- loading -->
<div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="assets/images/logo1.png" width="48" height="48" alt="cleverlabs"></div>
        <p>Mohon Menunggu...</p>        
    </div>
</div>

<?php 
    include "header.php"; 
    include "koneksi.php";

    if(isset($_POST['proses'])){
                
        $sqlgsf = "UPDATE proyek SET status_pro = '1', projectmanager_pro = '$_POST[pm]', catatan_pro = '$_POST[catatan]' WHERE id_pro = '$_POST[id]'";
        $ceks = mysqli_query($con, $sqlgsf);
    
        if($ceks){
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

    if(isset($_GET['hapus'])){
        $sqlgsf = "DELETE FROM proyek WHERE id_pro = '$_GET[id]'";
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
                        <li class="breadcrumb-item active">Proyek</li>
                    </ul>
                </div>            
                
            </div>
        </div>
        
        
        
       
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>Data</strong> <?php echo $master; ?> Baru</h2>
                        
                    </div>
                    <div class="body">


                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Proyek</th>
                                        <th>Platform</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Lama Pembuatan</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                        $no=0;
                                        $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan WHERE id_permintaan = idp_permintaan AND status_pro = '0' ORDER BY id_pro ASC");
                                        while($datax = mysqli_fetch_array($sqlx)){
                                            $no++;
                                    ?>
                                    <tr>
                                        <td width="30px" align="center"><?php echo $no; ?> </td>
                                        <td><b><?php echo $datax['namaaplikasi_pelanggan']; ?></b></td>
                                        <td><?php echo $datax['platform_pelanggan']; ?></td>
                                        <td><?php echo $datax['tanggalmulai_pro']; ?></td>
                                        <td><?php echo $datax['lamapembuatan_pro']; ?> Hari</td>
                                        <td><?php echo $datax['deadline_pro']; ?></td>
                                        <td width="20px" align="center">
                                            
                                            <a href="#" data-toggle="modal" data-target="#prosesModal<?php echo $datax['id_pro']; ?>" class="button button-small" title="Proses">
                                                <font color="red"><i class="zmdi zmdi-forward"></i></font>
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
                                        <th>Nama Proyek</th>
                                        <th>Project Manager</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Lama Pembuatan</th>                                    
                                        <th>Tanggal Selesai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                    <tbody>
                                        <?php
                                            $noc=0;
                                            $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan AND status_pro = '1' ORDER BY id_pro ASC");
                                            while($datax = mysqli_fetch_array($sqlx)){
                                                $noc++;
                                        ?>
                                        <tr>
                                            <td width="10px">
                                                <h6><?php echo $noc; ?></h6>
                                                </td>
                                            <td>
                                                <h6><?php echo $datax['nama_pro']; ?></h6>
                                                <span><?php echo $datax['platform_pelanggan']; ?></span>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled team-info">
                                                    <li><img src="images/pengguna/<?php echo $datax['foto_pengguna']; ?>" alt="Avatar" style="width:40px; height: 40px;"> &nbsp;<?php echo $datax['nama_pengguna']; ?></li>
                                                </ul>
                                            </td>
                                            <td width="10px">
                                                <div class="sparkline text-left" data-type="line" data-width="8em" data-height="20px" data-line-Width="1.5" data-line-Color="#00c5dc"
                                                data-fill-Color="transparent"><?php echo $datax['tanggalmulai_pro']; ?></div>
                                            </td>
                                            <td width="10px"><?php echo $datax['lamapembuatan_pro']; ?> Hari</td>
                                            <td width="10px"><?php echo $datax['deadline_pro']; ?></td>
                                            <td width="10px" align="center">
                                                <a href="#" data-toggle="modal" data-target="#detailModal<?php echo $datax['id_pro']; ?>" class="button button-small" title="Detail">
                                                <font color="red"><i class="zmdi zmdi-search"></i></font>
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






<?php
    $sqlxb = mysqli_query($con, "SELECT * FROM proyek, permintaan WHERE id_permintaan = idp_permintaan AND status_pro = '0' ORDER BY id_pro ASC");
    while($dataxb = mysqli_fetch_array($sqlxb)){
?>
<!-- detail -->
<div class="modal fade" id="prosesModal<?php echo $dataxb['id_pro']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">Proses <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" action="proyek.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $dataxb['id_pro']; ?>" required/>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Nama Pelanggan</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['nama_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Nama Aplikasi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['nama_pro']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Platform</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['platform_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Manfaat Aplikasi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['tujuan_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Pengguna Aplikasi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['pengguna_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Fitur</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['fitur_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">  
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Deskripsi</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['deskripsi_pelanggan']; ?>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Tanggal Mulai</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['tanggalmulai_pro']; ?>
                        </div>
                    </div>
                </div>
                
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Lama Pembuatan</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['lamapembuatan_pro']; ?> Hari
                        </div>
                    </div>
                </div>
                                   
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2">Tanggal Selesai</label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            : &nbsp;<?php echo $dataxb['deadline_pro']; ?>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2"><b>Project Manager</b></label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-groups">
                            <select class="form-control" name="pm" required/>
                                <option form disabled selected value>- Pilih -</option>
                                    <?php
                                        $sqlxf = mysqli_query($con, "SELECT * FROM pengguna, keahlian WHERE id_keahlian = idp_keahlian AND nama_keahlian = 'Project Manager' ORDER BY nama_pengguna ASC");
                                        while($dataf = mysqli_fetch_array($sqlxf)){
                                    ?>
                                    
                                <option value="<?php echo $dataf['id_pengguna']; ?>"><?php echo $dataf['nama_pengguna']; ?></option>
                                    <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-md-3 col-sm-4 form-control-label">
                        <label for="email_address_2"><b>Catatan</b></label>
                    </div>
                    <div class="col-md-9 col-sm-8">
                        <div class="form-group">
                            <textarea id="catatan" name="catatan" class="form-control" placeholder="Catatan"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="proses" class="btn btn-primary btn-round waves-effect">SIMPAN</button>
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<?php
    $sqlx = mysqli_query($con, "SELECT * FROM permintaan, proyek, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan ORDER BY id_pro ASC");
    while($datax = mysqli_fetch_array($sqlx)){
?>
<!-- detail -->
<div class="modal fade" id="detailModal<?php echo $datax['id_pro']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">Proses <?php echo $master; ?></b></h4>
            </div>
                <div class="modal-body">
                    
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Pelanggan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['nama_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Nama Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['nama_pro']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Platform</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['platform_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Manfaat Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['tujuan_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Pengguna Aplikasi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['pengguna_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Fitur</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['fitur_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">  
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Deskripsi</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['deskripsi_pelanggan']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tanggal Mulai</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['tanggalmulai_pro']; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Lama Pembuatan</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['lamapembuatan_pro']; ?> Hari
                            </div>
                        </div>
                    </div>
                                       
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Tanggal Selesai</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['deadline_pro']; ?>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2"><b>Project Manager</b></label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['nama_pengguna']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2"><b>Catatan</b></label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                : <?php echo $datax['catatan_pro']; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="modal-footer">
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