<?php 
    session_start(); 
    $master="Manajemen Aktivitas";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>halaman</title>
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

    if(isset($_POST['proses'])){
                
        $sqlx = "INSERT INTO aktivitas VALUES(null, '$_POST[pro]', '$_POST[kontributor]', '$_POST[aktivitas]', null, null, '0')";
        $cekx = mysqli_query($con, $sqlx);
    
        if($cekx){
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?sukses=Ditambah&id=<?php echo $_POST['pro']; ?>";
            </script>
        <?php
        }else{
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?gagal=Ditambah&id=<?php echo $_POST['pro']; ?>";
            </script>
        <?php
        }
            
    }
    if(isset($_POST['ubah'])){
        
        $sqlgsf = "UPDATE aktivitas SET idp_tim = '$_POST[kontributor]', nama_aktivitas = '$_POST[aktivitas]' WHERE id_aktivitas = '$_POST[id]'";
        $cek = mysqli_query($con, $sqlgsf);
        if($cek){
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?sukses=Dirubah&id=<?php echo $_POST['pro']; ?>";
            </script>
        <?php
        }else{
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?gagal=Dirubah&id=<?php echo $_POST['pro']; ?>";
            </script>  
        <?php
        }
    }  
    if(isset($_GET['hapus'])){
        $sqlgsf = "DELETE FROM aktivitas WHERE id_aktivitas = '$_GET[idp]'";
        $cek = mysqli_query($con, $sqlgsf);
        if($cek){
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?sukses=Dihapus&id=<?php echo $_GET['id']; ?>";
            </script>
        <?php
        }else{
        ?>
            <script type="text/javascript">
                window.location.href = "aktivitasproyek.php?gagal=Dihapus&id=<?php echo $_GET['id']; ?>";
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
                        <li class="breadcrumb-item active">Manajemen Aktivitas</li>
                    </ul>
                </div>            
                
            </div>
        </div>
       
       <a href="pembuatanproyek.php"><button class="btn btn-primary btn-round" type="button">
            <i class="zmdi zmdi-arrow-left"></i> &nbsp;<b style="text-transform:uppercase;">Kembali</b>
        </button></a>
        <button class="btn btn-danger btn-round" type="button" data-toggle="modal" data-target="#largeModal">
            <i class="zmdi zmdi-plus"></i> &nbsp;<b style="text-transform:uppercase;">Tambah Aktivitas</b>
        </button>
        
       
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        
                    </div>
                    <div class="body sales_report">
                        <div class="table-responsive">
                            <table class="table m-b-0 table-hover">
                                <thead>
                                    <tr>  
                                        <th>NO</th>                                  
                                        <th>Nama Proyek</th>
                                        <th>Kontributor</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Waktu Pengerjaan</th>
                                        <th>Tingkat Kemajuan</th>  
                                    </tr>
                                </thead>
                                    <tbody>
                                        <?php
                                            $noc=0;
                                            $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan AND id_pro = '$_GET[id]' ORDER BY id_pro ASC");
                                            while($datax = mysqli_fetch_array($sqlx)){
                                                $noc++;

                                                $sqlxs = mysqli_query($con, "SELECT count(id_aktivitas) as jum FROM proyek, aktivitas WHERE id_pro = idp_pro AND idp_pro = '$datax[id_pro]'");
                                                $dataxs = mysqli_fetch_array($sqlxs);

                                                $sqlxsa = mysqli_query($con, "SELECT count(id_aktivitas) as jum FROM proyek, aktivitas WHERE id_pro = idp_pro AND idp_pro = '$datax[id_pro]' AND status_aktivitas = '1'");
                                                $dataxsa = mysqli_fetch_array($sqlxsa);

                                                if($dataxs['jum']==0){
                                                    $kemajuan = 0;
                                                }else{
                                                    $kemajuan = ($dataxsa['jum']/$dataxs['jum'])*100;
                                                }
                                        ?>
                                        <tr>
                                            <td>
                                                <h6><?php echo $noc; ?></h6>
                                            </td>
                                            <td>
                                                <h6><?php echo $datax['nama_pro']; ?></h6>
                                                <span><?php echo $datax['platform_pelanggan']; ?></span>
                                            </td>

                                            <td>
                                                <ul class="list-unstyled team-info">
                                                    <li><img src="images/pengguna/<?php echo $datax['foto_pengguna']; ?>" alt="Avatar" style="width:50px; height: 50px;"> &nbsp;</li>
                                                    <?php
                                                        $sqlxa = mysqli_query($con, "SELECT * FROM pengguna, proyek_tim WHERE idp_pengguna = id_pengguna AND idp_pro = '$_GET[id]' ORDER BY idp_pengguna ASC");
                                                        while($dataxa = mysqli_fetch_array($sqlxa)){
                                                            $noc++;
                                                    ?>
                                                    <li><img src="images/pengguna/<?php echo $dataxa['foto_pengguna']; ?>" alt="Avatar" style="width:40px; height: 40px;"></li>
                                                    <?php } ?>
                                                    
                                                </ul>
                                            </td>
                                            
                                            <td width="10px">
                                                <div class="sparkline text-left" data-type="line" data-width="8em" data-height="20px" data-line-Width="1.5" data-line-Color="#00c5dc"
                                                data-fill-Color="transparent"><?php echo $datax['deadline_pro']; ?></div>
                                            </td>
                                            <td>
                                                <?php
                                                $tgl1 = strtotime(date("Y-m-d", strtotime($datax['tanggalmulai_pro']))); 
                                                $tgl2 = strtotime(date("Y-m-d")); 

                                                $jarak = $tgl2 - $tgl1;

                                                $hari = $jarak / 60 / 60 / 24; 

                                                echo $hari;
                                               
                                                ?> hari
                                            </td>
                                            <td>
                                            <?php if($kemajuan==100){ ?>

                                                <div class="progress" style="height: 30px;">
                                                    <div class="progress-bar progress-bar-success" role="progressbar" style="width: <?php echo $kemajuan; ?>%" aria-valuenow="<?php echo $kemajuan; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $kemajuan; ?>%</div>
                                                </div>

                                                <?php }elseif($kemajuan>=50){ ?>

                                                <div class="progress" style="height: 30px;">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated progress-bar-primary" role="progressbar" style="width: <?php echo $kemajuan; ?>%" aria-valuenow="<?php echo $kemajuan; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $kemajuan; ?>%</div>
                                                </div>

                                                <?php }else{ ?>

                                                <div class="progress" style="height: 30px;">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated progress-bar-danger" role="progressbar" style="width: <?php echo $kemajuan; ?>%" aria-valuenow="<?php echo $kemajuan; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $kemajuan; ?>%</div>
                                                </div>

                                                <?php } ?>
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
                                        <th>Aktivitas</th>
                                        <th>Job</th>
                                        <th>Kontributor</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                        $no=0;
                                        $sqlx = mysqli_query($con, "SELECT * FROM aktivitas, proyek_tim, pengguna WHERE id_tim = idp_tim AND id_pengguna = idp_pengguna AND aktivitas.idp_pro = '$_GET[id]' ORDER BY id_aktivitas ASC");
                                        while($datax = mysqli_fetch_array($sqlx)){
                                            $no++;
                                    ?>
                                    <tr>
                                        <td width="30px" align="center"><?php echo $no; ?></td>
                                        <td><b><?php echo $datax['nama_aktivitas']; ?></b></td>
                                        <td><?php echo $datax['job_tim']; ?></td>
                                        <td><?php echo $datax['nama_pengguna']; ?></td>
                                        <td width="50px"><?php if($datax['status_aktivitas']==0){ ?> <button class="btn btn-danger btn-sm waves-effect waves-light">Belum</button> <?php }else{ ?> <button class="btn btn-success btn-sm waves-effect waves-light">Selesai</button> <?php } ?>
                                    </td>
                                        <td width="20px" align="center">
                                            <a href="#" data-toggle="modal" data-target="#largeModal<?php echo $datax['id_aktivitas']; ?>" class="button button-small" title="Edit">
                                                <font color="black"><i class="zmdi zmdi-edit"></i></font>
                                            </a>&nbsp;
                                            <a href="aktivitasproyek.php?hapus=&idp=<?php echo $datax['id_aktivitas']; ?>&id=<?php echo $_GET['id']; ?>" class="button button-small" title="Delete" onClick="javascript: return confirm('Apakah Anda Yakin?');">
                                                <font color="black"><i class="zmdi zmdi-delete"></i></font>
                                            </a>&nbsp;
                                            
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
                <form class="form-horizontal" action="aktivitasproyek.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="pro" value="<?php echo $_GET['id']; ?>" required/>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Aktivitas</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="aktivitas" name="aktivitas" class="form-control" placeholder="Masukkan Aktivitas" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Kontributor</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            
                                <select class="form-control" name="kontributor" id="kontributor" required/>
                                    <option form disabled selected value>- Pilih -</option>
                                        <?php
                                            $sqlx = mysqli_query($con, "SELECT * FROM pengguna, proyek_tim WHERE id_pengguna = idp_pengguna AND idp_pro = '$_GET[id]' ORDER BY idp_pengguna ASC");
                                            while($data = mysqli_fetch_array($sqlx)){
                                        ?>
                                        
                                    <option value="<?php echo $data['id_tim']; ?>"><?php echo $data['job_tim']; ?></option>
                                        <?php } ?>
                                </select>
                            
                        </div>
                    </div>
                    
                    
                    
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-round waves-effect" name="proses">TAMBAH</button>
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
    $sqlxg = mysqli_query($con, "SELECT * FROM aktivitas, proyek_tim WHERE id_tim = idp_tim ORDER BY id_aktivitas DESC");
    while($datax = mysqli_fetch_array($sqlxg)){
?>
<!-- Ubah -->
<div class="modal fade" id="largeModal<?php echo $datax['id_aktivitas']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">TAMBAH <?php echo $master; ?></b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" action="aktivitasproyek.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="pro" value="<?php echo $datax['idp_pro']; ?>" required/>
                    <input type="hidden" name="id" value="<?php echo $datax['id_aktivitas']; ?>" required/>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Aktivitas</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            <div class="form-group">
                                <input type="text" id="aktivitas" name="aktivitas" class="form-control" placeholder="Masukkan Aktivitas" value="<?php echo $datax['nama_aktivitas']; ?>" required/>
                            </div>
                        </div>
                    </div>
                    <div class="row clearfix">
                        <div class="col-md-3 col-sm-4 form-control-label">
                            <label for="email_address_2">Kontributor</label>
                        </div>
                        <div class="col-md-9 col-sm-8">
                            
                                <select class="form-control" name="kontributor" id="kontributor" required/>
                                    <option value="<?php echo $datax['idp_tim']; ?>"><?php echo $datax['job_tim']; ?></option>
                                        <?php
                                            $sqlx = mysqli_query($con, "SELECT * FROM pengguna, proyek_tim WHERE id_pengguna = idp_pengguna AND idp_pro = '$_GET[id]' ORDER BY idp_pengguna ASC");
                                            while($data = mysqli_fetch_array($sqlx)){
                                        ?>
                                        
                                    <option value="<?php echo $data['id_tim']; ?>"><?php echo $data['job_tim']; ?></option>
                                        <?php } ?>
                                </select>
                            
                        </div>
                    </div>
                    
                    
                    
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-round waves-effect" name="ubah">UBAH</button>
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