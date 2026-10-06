    <?php 

        include "koneksi.php"; 

        if($_SESSION['loginper'] == false)
        { 
        ?>
        <script type="text/javascript">
            window.location.href = "loginform.php";
        </script>
        
    <?php } ?>
    <?php
        $iduser=$_SESSION['idper'];
        $password=$_SESSION['passper'];
        $hashpass = hash("sha256",$password);
        $username=$_SESSION['userper'];
        $tipe=$_SESSION['tipeper'];

        if($tipe=="admin"){
            $sql = mysqli_query($con, "SELECT * FROM admin WHERE password_admin = '$hashpass' AND username_admin = '$username'");
            $data = mysqli_fetch_array($sql);
            $nama=$data['nama_admin'];
            $foto=$data['foto_admin'];
            $email=$data['email_admin'];
            $username=$data['username_admin'];
            $password=$data['password_admin'];
            $kategori="Admin";
        }else{
            $sql = mysqli_query($con, "SELECT * FROM pengguna, keahlian WHERE id_keahlian = idp_keahlian AND password_pengguna = '$hashpass' AND username_pengguna = '$username'");
            $data = mysqli_fetch_array($sql);
            $nama=$data['nama_pengguna'];
            $foto=$data['foto_pengguna'];
            $email=$data['email_pengguna'];
            $username=$data['username_pengguna'];
            $password=$data['password_pengguna'];
            $kategori=$data['nama_keahlian'];
        }
    ?>



<!-- Left Sidebar -->
<aside id="minileftbar" class="minileftbar">
    <ul class="menu_list">
        <li>
            <a href="javascript:void(0);" class="bars"></a>
            <a class="navbar-brand" href="index.php"><img src="assets/images/logo1.png" alt="Cleverlabs"></a>
        </li>
        <li><a href="javascript:void(0);" class="menu-sm"><i class="zmdi zmdi-swap"></i></a></li>
        <li class="notifications badgebit"> 
            <a href="javascript:void(0);">
                <i class="zmdi zmdi-notifications"></i>
                <div class="notify">
                    <span class="heartbit"></span>
                    <span class="point"></span>
                </div>
            </a>
        </li> 
        <li class="task badgebit">
            <a href="javascript:void(0);">
                <i class="zmdi zmdi-flag"></i>
                <div class="notify">
                    <span class="heartbit"></span>
                    <span class="point"></span>
                </div>
            </a>
        </li>
        <li class="power">
                   
            <a href="logout.php" class="mega-menu"><i class="zmdi zmdi-power"></i></a>
        </li>
    </ul>    
</aside>

<aside class="right_menu">
    <div class="notif-menu">
        <div class="slim_scroll">
            <div class="card">
                <div class="header">
                    <h2><strong>Aktivitas</strong></h2>
                </div>
                <div class="body">
                    <ul class="messages list-unstyled">
                        <?php
                            $sqlxd = mysqli_query($con, "SELECT * FROM notifikasi, aktivitas, pengguna WHERE id_aktivitas = idn_aktivitas AND id_pengguna = idn_pengguna AND status_notifikasi = '0' GROUP BY id_notifikasi ORDER BY id_notifikasi DESC");
                            while($dataxd = mysqli_fetch_array($sqlxd)){
                        ?>
                        <li>
                            <a href="">
                                <div class="media">
                                    <img class="media-object rounded-circle" src="images/pengguna/<?php echo $dataxd['foto_pengguna']; ?>" alt="" style="height: 40px; width: 40px">
                                    <div class="media-body">
                                        <span class="name"><?php echo $dataxd['nama_pengguna']; ?><small class="time"><font size = "1"><?php echo $dataxd['waktu_notifikasi']; ?> </font></small></span><br>
                                        <font size="1"><?php echo $dataxd['isi_notifikasi']; ?></font>                                        
                                    </div>
                                </div>
                            </a>
                        </li>
                        <?php } ?>        
                    </ul>
                    
                </div>
            </div>
            
        </div>
    </div> 
    <div class="task-menu">
        <div class="slim_scroll">
            <div class="card tasks">
                <div class="header">
                    <h2><strong>Proyek</strong> Status</h2>
                </div>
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
                <div class="body m-b-10">
                    <a href="javascript:void(0);">
                        <span class="text-muted"><?php echo $datax['nama_pro']; ?> <span class="float-right"><?php echo $kemajuan; ?>%</span></span>
                        <div class="progress">
                            <div class="progress-bar l-turquoise" role="progressbar" aria-valuenow="<?php echo $kemajuan; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $kemajuan; ?>%;"></div>
                        </div>
                        <ul class="list-unstyled team-info">
                            <li class="m-r-15"><small class="text-muted"><font size="2">Tim</font></small></li>
                            <li><img src="images/pengguna/<?php echo $datax['foto_pengguna']; ?>" alt="Avatar" style="width:30px; height: 30px;"></li>
                            <?php
                                $sqlxa = mysqli_query($con, "SELECT * FROM pengguna, proyek_tim WHERE idp_pengguna = id_pengguna AND idp_pro = '$datax[id_pro]' ORDER BY idp_pengguna ASC");
                                while($dataxa = mysqli_fetch_array($sqlxa)){
                                    $noc++;
                            ?>
                            <li><img src="images/pengguna/<?php echo $dataxa['foto_pengguna']; ?>" alt="Avatar" style="width:30px; height: 30px;"></li>
                            <?php } ?>
                            
                        </ul>
                    </a>
                </div>
                <?php } ?>

               
            </div>
        </div>
    </div> 
   
    <div id="leftsidebar" class="sidebar">
        <div class="menu">
            <ul class="list">
                <li>
                    <div class="user-info m-b-20">
                        
                    <?php if($tipe=="admin"){ ?>
                        <div class="image">
                            <a href=""><img src="images/admin/<?php echo $foto; ?> " alt="User" style="width: 100px; height: 100px;"></a>
                        </div>
                    <?php } ?>

                    <?php if($tipe=="pengguna"){ ?>
                        <div class="image">
                            <a href=""><img src="images/pengguna/<?php echo $foto; ?> " alt="User" style="width: 100px; height: 100px;"></a>
                        </div>
                    <?php } ?>

                        <div class="detail">
                            <h6><?php echo $nama; ?></h6>
                            <p class="m-b-0"><?php echo $kategori; ?></p>
                            <a href="https://web.facebook.com/cleverlabsindonesia/" title="" class=" waves-effect waves-block"><i class="zmdi zmdi-facebook-box"></i></a>
                            <a href="https://www.linkedin.com/company/cleverlabsindonesia/" title="" class=" waves-effect waves-block"><i class="zmdi zmdi-linkedin-box"></i></a>
                            <a href="https://www.instagram.com/cleverlabs.id/" title="" class=" waves-effect waves-block"><i class="zmdi zmdi-instagram"></i></a>                   
                        </div>
                    </div>
                </li>
                <li class="header">UTAMA</li>
                <li class="active open"> <a href="index.php"><i class="zmdi zmdi-home"></i><span>Beranda</span></a></li>
                
                <li class="header">PROYEK</li>
                <?php if($tipe=="admin"){ ?>
                    <li class="active"> <a href="konsultasi.php"><i class="zmdi zmdi-book"></i><span>Konsultasi</span></a></li> 
                    <li class="active"> <a href="permintaan.php"><i class="zmdi zmdi-book"></i><span>Permintaan Aplikasi</span></a></li>
                <?php } ?>

                <?php if($tipe=="pengguna" && $kategori=="Direktur"){ ?>
                    <li class="active"> <a href="proyek.php"><i class="zmdi zmdi-book"></i><span>Proyek Baru</span></a></li>
                <?php } ?>
                
                <?php if($tipe=="pengguna" && $kategori=="Project Manager"){ ?>
                    <li class="active"> <a href="ManajemenProyek.php"><i class="zmdi zmdi-book"></i><span>Manajemen Tim</span></a></li>
                    <li class="active"> <a href="pembuatanproyek.php"><i class="zmdi zmdi-book"></i><span>Manajemen Aktivitas</span></a></li> 
                <?php } ?>

                
                <?php if($tipe=="pengguna" && $kategori <> 'Direktur' && $kategori <> 'Project Manager'){ ?>
                <li class="active"> <a href="kontributorproyek.php"><i class="zmdi zmdi-book"></i><span>Manajemen Aktivitas</span></a></li> 
                <?php } ?>
                <li class="active"> <a href="Monitoring.php"><i class="zmdi zmdi-book"></i><span>Monitoring Proyek</span></a></li> 


                <?php if($tipe=="admin"){ ?>
                <li class="header">DATA</li>
                <li class="active"> <a href="kategori.php"><i class="zmdi zmdi-bookmark-outline"></i><span>Kategori</span></a></li>
                <li class="active"> <a href="keahlian.php"><i class="zmdi zmdi-bookmark-outline"></i><span>Keahlian</span></a></li>
                <li class="active"> <a href="portofolio.php"><i class="zmdi zmdi-bookmark-outline"></i><span>Portopolio</span></a></li>
                <li class="active"> <a href="pengguna.php"><i class="zmdi zmdi-accounts-alt"></i><span>Pengguna</span></a></li>
                <li class="active"> <a href="admin.php"><i class="zmdi zmdi-account"></i><span>Admin</span></a></li>
                <?php } ?>
                              
            </ul>
        </div>
    </div>
</aside>