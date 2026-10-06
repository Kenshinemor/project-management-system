<?php 
    session_start(); 
    $master="Monitoring";
?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>Monitoring</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">

<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
<link href="assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />

<link  rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/color_skins.css">
</head>
<body class="theme-black">

<div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30"><img src="assets/images/logo1.png" width="48" height="48" alt="cleverlabs"></div>
        <p>Mohon Menunggu...</p>        
    </div>
</div>

<?php 
    include "header.php"; 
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
                        <li class="breadcrumb-item active">Monitoring Proyek</li>
                    </ul>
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
                                        <th>NO</th>                                  
                                        <th>Nama Proyek</th>
                                        <th>Kontributor</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Waktu Pengerjaan</th>
                                        <th>Tingkat Kemajuan</th> 
                                        <th>Aktivitas</th>  
                                    </tr>
                                </thead>
                                    <tbody>
                                        <?php
                                            $noc=0;
                                            if(isset($_GET['cari'])){
                                                $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan AND nama_pro LIKE '%$_GET[cari]%' ORDER BY id_pro ASC");
                                            }else{
                                                $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan ORDER BY id_pro ASC");
                                            }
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
                                            <td align="center" width="5px">
                                                <h6><?php echo $noc; ?></h6>
                                            </td>
                                            <td>
                                                <h6><?php echo $datax['nama_pro']; ?></h6>
                                                <span><?php echo $datax['platform_pelanggan']; ?></span>
                                            </td>

                                            <td width="200px">
                                                <ul class="list-unstyled team-info">
                                                    <li><img src="images/pengguna/<?php echo $datax['foto_pengguna']; ?>" alt="Avatar" style="width:50px; height: 50px;"> &nbsp;</li>
                                                    <?php
                                                        $sqlxa = mysqli_query($con, "SELECT * FROM pengguna, proyek_tim WHERE idp_pengguna = id_pengguna AND idp_pro = '$datax[id_pro]' ORDER BY idp_pengguna ASC");
                                                        while($dataxa = mysqli_fetch_array($sqlxa)){
                                                            $noc++;
                                                    ?>
                                                    <li><img src="images/pengguna/<?php echo $dataxa['foto_pengguna']; ?>" alt="Avatar" style="width:40px; height: 40px;"></li>
                                                    <?php } ?>
                                                    
                                                </ul>
                                            </td>
                                            
                                            <td width="10px">
                                                <?php echo date("d M Y", strtotime($datax['tanggalmulai_pro'])); ?>
                                            </td>
                                            <td width="10px">
                                                <?php
                                                $tgl1 = strtotime(date("Y-m-d", strtotime($datax['tanggalmulai_pro']))); 
                                                $tgl2 = strtotime(date("Y-m-d")); 

                                                $jarak = $tgl2 - $tgl1;

                                                $hari = $jarak / 60 / 60 / 24; 

                                                echo $hari;
                                               
                                                ?> hari
                                            </td>
                                            <td width="10px">
                                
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
                                            <td width="10px">
                                                <h6><button type="button" class="btn btn-danger btn-sm waves-effect waves-light" data-toggle="modal" data-target="#largeModal<?php echo $datax['id_pro']; ?>"><i class="zmdi zmdi-search"></i> Lihat</button></h6>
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
    $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan ORDER BY id_pro ASC");
    while($datax = mysqli_fetch_array($sqlx)){
        
?>
<div class="modal fade" id="largeModal<?php echo $datax['id_pro']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel"><b style="text-transform:uppercase;">PROGRES AKTIVITAS</b></h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Aktivitas</th>
                                <th>Job</th>
                                <th>Kontributor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                                $no=0;
                                $sqlxh = mysqli_query($con, "SELECT * FROM aktivitas, proyek_tim, pengguna WHERE id_tim = idp_tim AND id_pengguna = idp_pengguna AND aktivitas.idp_pro = '$datax[id_pro]' ORDER BY id_aktivitas ASC");
                                while($dataxh = mysqli_fetch_array($sqlxh)){
                                    $no++;
                            ?>
                            <tr>
                                <td width="10px" align="center"><?php echo $no; ?></td>
                                <td><b><?php echo $dataxh['nama_aktivitas']; ?></b></td>
                                <td><?php echo $dataxh['job_tim']; ?></td>
                                <td><?php echo $dataxh['nama_pengguna']; ?></td>
                                <td width="10px" align="center"><?php if($dataxh['status_aktivitas']==0){ ?> <button class="btn btn-danger btn-sm waves-effect waves-light">Belum</button> <?php }else{ ?> <button class="btn btn-success btn-sm waves-effect waves-light">Selesai</button> <?php } ?>
                            </td>
                                
                            </tr>
                            <?php } ?>
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-simple btn-round waves-effect" data-dismiss="modal">TUTUP</button>
                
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