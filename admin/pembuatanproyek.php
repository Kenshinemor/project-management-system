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
       
        
       
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <br><h2><strong>Pilih</strong> Proyek </h2>
                        
                    </div>
                    <div class="body sales_report">
                        <div class="table-responsive">
                            <table class="table m-b-0 table-hover">
                                <thead>
                                    <tr>  
                                        <th>NO</th>                                  
                                        <th>Aktifitas</th>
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
                                            $sqlx = mysqli_query($con, "SELECT * FROM proyek, permintaan, pengguna WHERE projectmanager_pro = id_pengguna AND id_permintaan = idp_permintaan AND projectmanager_pro = '$iduser' AND status_pro = '2' ORDER BY id_pro ASC");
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
                                                <h6><a href="aktivitasproyek.php?id=<?php echo $datax['id_pro']; ?>"><button class="btn btn-danger btn-sm waves-effect waves-light">Manajemen Aktifitas</button></a></h6>
                                            </td>
                                            <td>
                                                <h6><?php echo $datax['nama_pro']; ?></h6>
                                                <span><?php echo $datax['platform_pelanggan']; ?></span>
                                            </td>

                                            <td>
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
        
        
        
    </div>
</section>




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