<?php session_start(); ?>
<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">
<title>admin</title>
<link rel="icon" href="favicon.ico" type="image/x-icon"> 
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/plugins/morrisjs/morris.css" />
<link rel="stylesheet" href="assets/plugins/jvectormap/jquery-jvectormap-2.0.3.min.css"/>

<link rel="stylesheet" href="assets/css/main.css">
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

<?php include "header.php"; ?>

<?php

    $sql1 = mysqli_query($con, "SELECT count(id_permintaan) as jum FROM permintaan");
    $data1 = mysqli_fetch_array($sql1);
    $permintaan = $data1['jum'];

    $sql2 = mysqli_query($con, "SELECT count(id_pro) as jum FROM proyek");
    $data2 = mysqli_fetch_array($sql2);
    $proyekbaru = $data2['jum'];

    $sql3 = mysqli_query($con, "SELECT count(id_pro) as jum FROM proyek WHERE status_pro = '1'  ");
    $data3 = mysqli_fetch_array($sql3);
    $pengembangan = $data3['jum'];

    $sql4 = mysqli_query($con, "SELECT count(id_pro) as jum FROM proyek WHERE status_pro = '2'  ");
    $data4 = mysqli_fetch_array($sql4);
    $selesai = $data4['jum'];
?>

<section class="content home">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-5 col-md-5 col-sm-12">
                    <h2>Beranda</h2>
                    <ul class="breadcrumb padding-0">
                        <li class="breadcrumb-item"><a href="index.php"><i class="zmdi zmdi-home"></i></a></li>
                        <li class="breadcrumb-item active">Beranda</li>
                    </ul>
                </div>  
                             
                <div class="col-lg-7 col-md-7 col-sm-12">
                    <form action="Monitoring.php" method="GET">
                    <div class="input-group m-b-0">   
                                  
                        <input type="text" class="form-control" name="cari" placeholder="Cari...">
                        
                        <span class="input-group-addon">
                            <i class="zmdi zmdi-search"></i>
                        </span>
                    </div>
                    </form>
                </div>
                
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="body">
                        <p class="m-b-20"><i class="zmdi zmdi-balance zmdi-hc-3x col-amber"></i></p>
                        <span>Permintaan</span>
                        <h3 class="m-b-10"><span class="number count-to" data-from="0" data-to="<?php echo $permintaan; ?>" data-speed="2000" data-fresh-interval="700"><?php echo $permintaan; ?></span></h3>
                        <small class="text-muted">Permintaan Pembuatan Apps</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="body">
                        <p class="m-b-20"><i class="zmdi zmdi-assignment zmdi-hc-3x col-blue"></i></p>
                        <span>Proyek Baru</span>
                        <h3 class="m-b-10 number count-to" data-from="0" data-to="<?php echo $proyekbaru; ?>" data-speed="2000" data-fresh-interval="700"></h3>
                        <small class="text-muted">Permintaan Apps yang disetujui</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="body">
                        <p class="m-b-20"><i class="zmdi zmdi-shopping-basket zmdi-hc-3x"></i></p>
                        <span>Pengembangan</span>
                        <h3 class="m-b-10 number count-to" data-from="0" data-to="<?php echo $pengembangan; ?>" data-speed="2000" data-fresh-interval="700"></h3>
                        <small class="text-muted">Apps dalam kembangkan</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="body">
                        <p class="m-b-20"><i class="zmdi zmdi-account-box zmdi-hc-3x col-green"></i></p>
                        <span>Selesai</span>
                        <h3 class="m-b-10 number count-to" data-from="0" data-to="<?php echo $selesai; ?>" data-speed="2000" data-fresh-interval="700"></h3>
                        <small class="text-muted">Apps yang sudah selesai</small>
                    </div>
                </div>
            </div>
        </div>        
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        
                        <h2><strong>Proses</strong> Aplikasi </h2>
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
                                    $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan ORDER BY id_pro ASC");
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

                                    <td width="250px" align="center">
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


        <?php
    $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan ORDER BY id_pro ASC");
    while($datax = mysqli_fetch_array($sqlx)){
        
?>

        
</section>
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
                                <th>Profesi</th>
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

<script src="assets/bundles/knob.bundle.js"></script> 
<script src="assets/bundles/jvectormap.bundle.js"></script> 
<script src="assets/bundles/morrisscripts.bundle.js"></script> 
<script src="assets/bundles/sparkline.bundle.js"></script> 
<script src="assets/bundles/doughnut.bundle.js"></script>

<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/pages/index.js "></script>
</body>
</html>