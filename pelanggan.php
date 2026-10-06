<?php 
    $link="pelanggan";
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="utf-8" />
    <title>Cleverlabs Indonesia</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="keywords" />
    <meta content="" name="author" />

    <link href="admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/jpreloader.css" rel="stylesheet" type="text/css">
    <link href="admin/css/animate.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/owl.carousel.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/owl.theme.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/owl.transitions.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/magnific-popup.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/jquery.countdown.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/style.css" rel="stylesheet" type="text/css" />
    
    <link id="colors" href="admin/css/colors/scheme-01.css" rel="stylesheet" type="text/css" />
    <link href="admin/css/coloring.css" rel="stylesheet" type="text/css" />
</head>

<body>

<?php 
    include "admin/koneksi.php";

    if(isset($_POST['tambah'])){


                $sqlgsf = "INSERT INTO konsultasi VALUES(null, '$_POST[nama]', '$_POST[email]', '$_POST[hp]', '$_POST[pesan]')";
                $cek = mysqli_query($con, $sqlgsf);
                if($cek){
                ?>
                    <script type="text/javascript">
                        window.alert("Pesan Anda telah berhasil dikirim.");		
                    </script>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?sukses=Dikirim";
                    </script>
                <?php
                }else{
                ?>
                    <script type="text/javascript">
                        window.alert("Maaf, terjadi kesalahan saat mengirim pesan Anda.");		
                    </script>
                    <script type="text/javascript">
                        window.location.href = "<?php echo $link; ?>.php?gagal=Dikirim";
                    </script>
                <?php
                }
        }

?>

<!-- test-->


    <div id="wrapper">
        <!-- TOMBOL EXIT -->
        <div id="btn-exit">
            <div class="line-1"></div>
            <div class="line-2"></div>
        </div>
        <!-- PERPINDAHAAN SESI -->
        <div class="transition"></div>
        <!-- TAMPILAN UTAMA -->
        <header class="header-bottom transparent">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between">
                            <div class="align-self-center header-col-left">
                                
                                <div id="logo">
                                        Cleverlabs Indonesia
                                    </a>
                                </div>
                            </div>
                            <div class="align-self-center ml-auto header-col-mid">
                                <!-- MENU -->
                                <ul id="mainmenu" class="scrollnav">
                                    <li><a href="#tentang">Tentang</a></li>
                                    <li></li>
                                    <li><a href="#pelayanan">Pelayanan</a></li>
                                    <li></li>
                                    <li><a href="#portofolio">Portofolio</a></li>
                                    <li></li>
                                    <li><a href="#kontak">Kontak</a></li>
                                    <li></li>
                                </ul>
                            </div>
                            <div class="align-self-center ml-auto header-col-right">
                                <a href="admin/index.php" class="btn-custom sm-hide">MASUK</a>
                                <span id="menu-btn"></span>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- PENUTUP TAMPILAN -->
        
        <!-- PEMBUKAAN SESI -->
        <div class="no-bottom no-top dark">
            <div id="top"></div>
            <!-- SESI 1 -->
            <section id="section-main" class="vertical-center" data-bgimage="url(admin/images/images1/background/4.jpg) top" data-stellar-background-ratio=".5">
                <!-- TAMPILAN BERGERAK -->
                <div id="particles-js"></div>
                <!-- <div id="v-wrap">
                    <div class="vw-inner">
                        <div class="vw-col"><i class="fa fa-mobile id-color"></i> +62 811 5223 488</div>
                    </div>
                </div> -->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 wow fadeIn" data-wow-delay=".25s">
                            <h1 class="big text-light"><img src="admin/images/images1/logo ver putih.png" width="150"></h1><br>
                            <div class="spacer-half"></div>
                            <div class="typed-words">
                                Bikin
                                <div class="typed-strings">
                                	<p>Aplikasi Android</p>
									<p>Aplikasi iOS</p>
									<p>Website</p>
									<p>Desain Grafis</p>
									<p>Video</p>
									<p>Desain UX</p>
                                </div>
                                <div class="typed"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- PENUTUP SESI 1 -->
            
            <!-- SESI 2 -->
            <section id="tentang" class="dark" data-bgimage="url(admin/images/images1/background/4-blur.jpg) top fixed">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 wow fadeInRight">
                            <h2 class="title">Tentang Cleverlabs</h2>
                            <div class="title-underline"></div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-lg-6 mb-sm-30 text-center">
                            <div class="de-images">                                
                                <div class="d-hover-zoom wow fadeInRight">
                                    <a class="image-popup" href="admin/images/images1/misc/fotobersama1.jpeg">
                                        <img class="img-fluid" src="admin/images/images1/misc/fotobersama1.jpeg" alt="" />
                                    </a>
                                </div>
                                <div class="d-hover-zoom di-small-2 wow fadeInLeft">
                                    <a class="image-popup" href="admin/images/images1/misc/fotobersama.jpg">
                                        <img src="admin/images/images1/misc/fotobersama.jpg" alt="" />
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 offset-md-1 wow fadeInRight" data-wow-delay=".5s">
                            <h2>Cleverlabs <span class="id-color">Indonesia</span></h2>
                            <p align="justify" >
                                &emsp;&emsp; Cleverlabs adalah perusahaan yang notabene menawarkan jasa konsultasi IT dan Digital Marketing dalam berbagai platform layanan.
                                Loncatan teknologi yang semakin cepat tentu tak bisa kita elakan lagi.
                                Hal ini yang kemudian melatarbelakangi kami untuk membangun CLEVERLABS.
                                Dengan dukungan tenaga yang professional dan berpengalaman di bidangnya, kami hadir guna memenuhi segala kebutuhan
                                dan mengatasi segala permasalahan sesuai spektrum atau platform bisnis yang kami tawarkan. 
                            </p>
                            
                            <ul class="info-list text-white">
                                <li><span class="d_title">Residence</span><span class="d_value">Indonesia</span></li>
                                <li><span class="d_title">Address</span><span class="d_value">Jalan Toar. No.18A, Wenang, Kota Manado, Sulawesi Utara</span></li>
                                <li><span class="d_title">Email</span><span class="d_value">CleverlabsIndonesia@gmail.com</span></li>
                                <li><span class="d_title">Phone</span><span class="d_value">+62 811 5223 488</span></li>
                            </ul>
                        </div>
                        <div class="spacer-100"></div>
                        <div class="row">
                            <div align="center" class="col-md-12">
                                <h3 class="s_border">Visi dan Misi</h3>
                            </div>
                            <div class="col-lg-6 col-md-6 mb30">
                                <div class="f-box f-icon-left f-icon-box">
                                    <div class="fb-text">
                                        <h3 align="center" >Visi</h3>
                                        <p>Menjadikan perusahaan konsultan IT lewat integrasi sistem dan digital marketing berbasis teknologi informasi di Indonesia.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb30 wow fadeInRight" data-wow-delay=".25s">
                                <div class="f-box f-icon-left f-icon-box">
                                    <div class="fb-text">
                                        <h3 align="center">Misi</h3>
                                        <p>
                                            
                                            <li>Mengedepankan profesionalisme, kemampuan individu, dan tim dalam menghasilkan produk-produk unggulan.</li>
                                            <li>Menyediakan layanan sistem integrasi infrastruktur teknologi informasi meliputi implementasi infrastruktur teknologi maupun pengembangan perangkat lunak dengan fokus pada solusi yang inovatif dan kreatif untuk memenuhi kebutuhan pelanggan.</li>
                                            <li>Melatyani jasa konsultasi bidang manajemen teknologi informasi sehingga meningkatkan efektifitas, efisiensi, dan produktivitas infrastruktur TI yang dimiliki oleh pelanggan.</li>
                                            <li>Memberikan layanan dan produk yang berkualitas dengan konsepsi purna jual yang maksimal kepada setiap pelanggan.</li>
                                            <li>Memberikan solusi yang tepat sasaran dalam rangka memberikan image positif terhadap company/personal brand.</li>
                                        
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <div class="spacer-100"></div>
                        <div class="col-md-6 wow fadeInRight" data-wow-delay=".25s">
                            <h3 class="s_border" >Daftar Proyek</h3>
                            <ul class="d_timeline">
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Des 2020</h3>
                                    <p class="d_timeline-text"><span class="d_title">APLIKASI ODSK-SOS DINAS SOSIAL<span>Dinas Sosial Prov. Sulut</span></span>Aplikasi Operasi Data Sistem Kesejahteraan Sosial oleh Dinas Sosial Prov. Sulut berbasis Website.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Des 2020</h3>
                                    <p class="d_timeline-text"><span class="d_title">e-KASDA BADAN PENGELOLA KEUANGAN DAN ASET<span>BPKAD Prov. Sulut</span></span>Aplikasi Elektronik Kas Daerah yang dikelola oleh BPKAD Prov. Sulut besbasis Website.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Des 2020</h3>
                                    <p class="d_timeline-text"><span class="d_title">WEBSITE DPRD MINAHASA<span>DPRD Minahasa</span></span>Website Resmi DPRD Minahasa dikelola oleh DPRD Minahasa.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Mei 2021</h3>
                                    <p class="d_timeline-text"><span class="d_title">ALIKASI MANJO KA SULUT<span>Biro Administrasi Pimpinan Setda Prov. Sulut</span></span>Aplikasi yang digunakan untuk Akses berita dan kegiatan pimpinan Sulawesi Utara, melihat potensi dan tempat wisata.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Mei 2021</h3>
                                    <p class="d_timeline-text"><span class="d_title">AKSES BANG DALI<span>Biro Administrasi Pimpinan Setda Prov. Sulut</span></span>Akses Bang Dali mampu menjadi sarana penyampaian informasi bagi masyarakat dan stakholders dalam rangka pelaksanaan pengendalian pembangunan di  Provinsi Sulawesi Utara.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Juni 2021</h3>
                                    <p class="d_timeline-text"><span class="d_title">SI TALI MERAH<span>Dinas Energi dan Sumber Daya Mineral Prov. Sulut</span></span>Aplikasi untuk pendataan wilayah tambang rakyat dan menyajikan informasi terkait.</p>
                                </li>
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Agus 2021</h3>
                                    <p class="d_timeline-text"><span class="d_title">APLIKASI BUKU TAMU (GB-ULA)<span>Provinsi Sulawesi Utara</span></span>Pimpinan pejabat dan asisten pribadi dapat melakukan pemantauan tamu yang akan bertemu lewat smartphone mereka dimanapun mereka berada. aplikasi ini berbasis mobile.</p>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6 wow fadeInRight" data-wow-delay=".5s">
                            <h3 class="s_border">Penghargaan</h3> 
                            <ul class="d_timeline">
                                <li class="d_timeline-item">
                                    <h3 class="d_timeline-title">Agus 2021</h3>
                                    <p class="d_timeline-text"><span class="d_title">APLIKASI BUKU TAMU (GB-ULA)<span>Pringkat 1</span></span>Aplikasi ini mendapat Peringkat 1 dalam Inovasi Pelayanan Publik di lingkungan Pemerintah Provinsi Sulawesi Utara.</p>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                   
                </div>
            </section>
            <!-- PENUTTUP SESI 2 -->

            

            <!-- SESI 3 -->
            <section id="pelayanan" class="dark" data-bgimage="url(admin/images/images1/background/4-blur.jpg) top fixed">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 wow fadeInRight">
                            <h2 class="title">Pelayanan Cleverlabs</h2>
                            <div class="title-underline"></div>
                        </div>
                    </div>
                    
                    <div class="spacer-80"></div>
                    <div class="row">
                        <div class="col-md-12">
                            <h3 class="s_border">Pelayanan</h3>
                        </div>
                        <div class="col-lg-4 col-md-6 mb30">
                            <div class="f-box f-icon-left f-icon-box">
                                <i class="fa fa-laptop id-color"></i>
                                <div class="fb-text">
                                    <h4>Aplikasi Website</h4>
                                    <p>membuat berbagai aplikasi dan website untuk klien dan perusahaan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb30 wow fadeInRight" data-wow-delay=".25s">
                            <div class="f-box f-icon-left f-icon-box">
                                <i class="fa fa-mobile-phone id-color"></i>
                                <div class="fb-text">
                                    <h4>Aplikasi Mobile</h4>
                                    <p>pengembangan aplikasi untuk smartphone atau tablet dan membuat aplikasi yang Anda gunakan di smartphone.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-sm-30 wow fadeInRight" data-wow-delay="0s">
                            <div class="f-box f-icon-left f-icon-box">
                                <i class="fa fa-object-group id-color"></i>
                                <div class="fb-text">
                                    <h4>Aplikasi Desktop</h4>
                                    <p>pengembangan aplikasi atau software yang beroperasi secara lokal di perangkat Anda.</p>
                                </div>
                            </div>
                        </div>
    </div>
                        <div class="container">
                        <div class="spacer-80"></div>
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="s_border">Keahlian Pemrograman</h3>
                                <div class="skill-bar">
                                    <h5>HTML &amp; CSS</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="95%"></div>
                                    </div>
                                </div>
                                <div class="skill-bar">
                                    <h5>Javascript</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="75%"></div>
                                    </div>
                                </div>
                                <div class="skill-bar">
                                    <h5>PHP</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="85%"></div>
                                    </div>
                                </div>
                                <div class="skill-bar">
                                    <h5>Flutter</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="65%"></div>
                                    </div>
                                </div>
                                
                            </div> 
                            <div class="col-md-6">
                                <h3 class="s_border">Keahlian Lainnya</h3>
                                <div class="skill-bar">
                                    <h5>Design grafis</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="75%"></div>
                                    </div>
                                </div>
                                <div class="skill-bar">
                                    <h5>Videografi</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="90%"></div>
                                    </div>
                                </div>
                                <div class="skill-bar">
                                    <h5>Art</h5>
                                    <div class="de-progress">
                                        <div class="value"></div>
                                        <div class="progress-bar" data-value="70%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="spacer-80"></div>
                   
                </div>
            </section>

            <section id="portofolio" class="dark" data-bgimage="url(admin/images/images1/background/4-blur.jpg) top fixed">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 wow fadeInRight">
                            <h2 class="title">Cleverlabs Portofolio</h2>
                            <div class="title-underline"></div>
                        </div>
                        <div class="col-md-12 text-center wow fadeInRight" data-wow-delay=".25s">
                            <ul id="filters">
                                <li><a href="#" data-filter="*" id="btn_all" class="selected">Semua</a></li>
                                <li><a href="#" data-filter=".Website">Website</a></li>
                                <li><a href="#" data-filter=".Desktop">Desktop</a></li>
                                <li><a href="#" data-filter=".Mobile">Mobile</a></li>
                            </ul>
                            <div id="gallery" class="gallery full-gallery de-gallery zoom-gallery row sequence wow fadeInRight" data-wow-delay=".5s">
                                
                            <?php
                                    
                                    $sqlx = mysqli_query($con, "SELECT * FROM portofolio, kategori WHERE id_kategori = idp_kategori ORDER BY id_portofolio DESC");
                                    while($datax = mysqli_fetch_array($sqlx)){
                                        
                                ?>
                                <div class="item col-md-4 mb30 gallery-item <?php echo $datax['nama_kategori']; ?>">
                                    <a class="picframe" href="admin/images/portofolio/<?php echo $datax['icon_portofolio']; ?>" title="<?php echo $datax['nama_portofolio']; ?>" data-source="<?php echo $datax['keterangan_portofolio']; ?>">
                                        <span class="overlay">
                                            <span class="d-title"><?php echo $datax['nama_portofolio']; ?></span>
                                        </span>
                                        <img src="admin/images/portofolio/<?php echo $datax['icon_portofolio']; ?>" alt="" />
                                    </a>
                                </div>
                                <?php } ?>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- PENUTUP SESI 3 -->

            
            
            <!-- SESI 4 -->
            <section id="kontak" class="dark" data-bgimage="url(admin/images/images1/background/4-blur.jpg) top fixed">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 wow fadeInRight">
                            <h2 class="title">Kontak Cleverlabs</h2>
                            <div class="title-underline"></div>
                        </div>
                    </div>
                    <form name="contactForm" id="contact_form" class="row form-default form-dark wow fadeInRight" data-wow-delay=".25s" method="post" action="pelanggan.php">
                        <div class="col-md-6">
                            <div class="field-set">
                                <input type="text" name="nama" id="name" class="form-control" placeholder="Nama Lengkap"  required/> 
                                <div class="line-fx"></div>
                            </div>
                            <div class="field-set">
                                <input type="text" name="email" id="email" class="form-control" placeholder="Email" required/>
                                <div class="line-fx"></div>
                            </div>
                            <div class="field-set">
                                <input type="text" name="hp" id="phone" class="form-control" placeholder="No Hp" required/>
                                <div class="line-fx"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-set">
                                <textarea name="pesan" id="message" class="form-control" placeholder="Pesan" required></textarea>
                                <div class="line-fx"></div>
                            </div>
                        </div>
                        <div class="spacer-single"></div>
                        <div class="col-md-12 text-center">
                            <div id="submit">
                                <input type="submit" id="" name="tambah" value="KIRIM" class="btn btn-custom color-2" />
                            </div>
                        </div>
                        <div class="col-md-12 text-center">
                            <br>
                                <a href="pertanyaan/pertanyaan.php" class="btn-custom sm-hide">BUAT PERMINTAAN</a>
                                <span id="menu-btn"></span>
                        </div>
                        
                        
                    </form>
                </div>
            </section>
        </div>
        <!-- PENUTUP SESI 4 -->
    </div>
    
    <script src="admin/js/jquery.min.js"></script>
    <script src="admin/js/jpreLoader.min.js"></script>
    <script src="admin/js/bootstrap.min.js"></script>
    <script src="admin/js/wow.min.js"></script>
    <script src="admin/js/jquery.isotope.min.js"></script>
    <script src="admin/js/easing.js"></script>
    <script src="admin/js/owl.carousel.js"></script>
    <script src="admin/js/validation.js"></script>
    <script src="admin/js/jquery.magnific-popup.min.js"></script>
    <script src="admin/js/enquire.min.js"></script>
    <script src="admin/js/jquery.stellar.min.js"></script>
    <script src="admin/js/jquery.plugin.js"></script>
    <script src="admin/js/typed.js"></script>
    <script src="admin/js/typed-custom.js"></script>
    <script src="admin/js/particles.js"></script>
    <script src="admin/js/app.js"></script>
    <script src="admin/js/designesia.js"></script>
    
</body>

</html>