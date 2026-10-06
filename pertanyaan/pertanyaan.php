<?php 
    $link="pertanyaan";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Form Pertanyaan</title>

    
    <link rel="shortcut icon" href="" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="img/apple-touch-icon-144x144-precomposed.png">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/menu.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
	<link href="css/vendors.css" rel="stylesheet">

    <link href="css/custom.css" rel="stylesheet">
	
	<script src="js/modernizr.js"></script>

</head>

<body class="page-loader-wrapper" >
	
	<div id="preloader">
		<div data-loader="circle-side"></div>
	</div>
	
	<div id="loader_form">
		<div data-loader="circle-side-2"></div>
	</div>
	

    <?php 
    include "../admin/koneksi.php";

	if(isset($_POST['tambah'])){
                
		$platform = implode(',', $_POST['availability']);

		$namafolder="../admin/images/KTP/"; //tempat menyimpan file

		$gambar = $namafolder . basename($_FILES['nama_file']['name']);
		$gambarx = basename($_FILES['nama_file']['name']);

		if (move_uploaded_file($_FILES['nama_file']['tmp_name'], $gambar)){

			$sqlgsf = "INSERT INTO permintaan VALUES(null,  '$_POST[nama]', '$_POST[hp]', '$_POST[email]', '$_POST[alamat]', '$gambarx' , '$_POST[namaaplikasi]', '$platform', '$_POST[tujuan]', '$_POST[pengguna]', '$_POST[fitur]',  '$_POST[deskripsi]', '0')";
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
?>
	
	<div class="container-fluid">
	    <div class="row row-height">
	        <div class="col-xl-4 col-lg-4 content-left">
	            <div class="content-left-wrapper">
	                <a href="../pelanggan.php" id="logo"><img src="../admin/assets/images/logo2.png" alt="" width="45" height="45"></a>
	                <div id="social">
	                    <ul>
	                        <li><a href="https://web.facebook.com/cleverlabsindonesia/"><i class="icon-facebook"></i></a></li>
	                        <li><a href="https://www.instagram.com/cleverlabs.id/"><i class="icon-instagram"></i></a></li>
	                        <li><a href="https://cleverlabs.id/"><i class="icon-google"></i></a></li>
	                        <li><a href="https://www.linkedin.com/company/cleverlabsindonesia/"><i class="icon-linkedin"></i></a></li>
	                    </ul>
	                </div>
	                <div>
	                    <figure><img src="../admin/assets/images/logo ver putih.png" alt="" class="img-fluid" width="200" height="200"></figure>
	                    <h2>Form Pembuatan Aplikasi</h2>
	                </div>
	                <div class="copy">© 2021 Cleverlabs</div>
	            </div>
	        </div>

	        <div class="col-xl-8 col-lg-8 content-right" id="start">
	            <div id="wizard_container">
	                <div id="top-wizard">
	                    <span id="location"></span>
	                    <div id="progressbar"></div>
	                </div>
					<form class="form-horizontal" action="pertanyaan.php" method="POST" enctype="multipart/form-data">
	             
	                    <input id="website" name="website" type="text" value="">
	                    <div id="middle-wizard">
							<!-- STEP 1 -->
	                        <div class="step">
	                            <h2 class="section_title">Form Pertanyaan</h2>
	                            <h3 class="main_question">Biodata Diri</h3>
	                            <div class="form-group add_top_30">
	                                <label for="name">Nama Lengkap</label>
	                                <input type="text" name="nama" id="nama" class="form-control required" >
	                            </div>
	                            
	                            <div class="form-group">
	                                <label for="phone">No Telepon</label>
	                                <input type="text" name="hp" id="hp" class="form-control required">
	                            </div>
								<div class="form-group">
	                                <label for="email">Email</label>
	                                <input type="email" name="email" id="email" class="form-control required" >
	                            </div>
								<div class="form-group">
	                                <label for="alamat">Alamat</label>
	                                <input type="text" name="alamat" id="alamat" class="form-control required">
	                            </div>
	                            <div class="form-group add_bottom_30 add_top_20">
	                                <label>Unggah Foto KTP<br><small>(File yang diterima: .jpg & .jpeg)</small></label>
	                                <div class="fileupload">
                                    <input type="file" id="" name="nama_file" accept=".jpg,.jpeg" class="form-control" required/>
	                                </div>
	                            </div>
	                        </div>

	                        <!-- STEP 2 -->
	                        <div class="step" data-state="branchtype">
	                            <h2 class="section_title">Tentang Aplikasi</h2>
								<div class="form-group add_bottom_30">
	                                    <div class="form-group add_top_30">
											<label for="name">Nama Aplikasi</label>
											<input type="text" name="namaaplikasi" id="namaaplikasi" class="form-control required" >
										</div>
	                            </div>
								<label for="name">Platform Apa Yang Dinginkan ?</label>
								
	                            <div class="checkbox">
	                                <label class="container_radio version_2">Website
	                                    <input type="checkbox" name="availability[]" value="Website" class="required">
	                                    <span class="checkmark"></span>
	                                </label>
	                                <label class="container_radio version_2">Mobile
	                                    <input type="checkbox" name="availability[]" value="Mobile" class="required">
	                                    <span class="checkmark"></span>
	                                </label>
	                                <label class="container_radio version_2">Desktop
	                                    <input type="checkbox" name="availability[]" value="Desktop" class="required">
	                                    <span class="checkmark"></span>
	                                </label>
	                            </div>
								<div class="form-group add_bottom_30">
	                                    <div class="form-group add_top_30">
											<label for="name">Siapa Saja Pengguna Aplikasi?</label>
											<input type="text" name="pengguna" id="" class="form-control required" >
										</div>
	                            </div>
	                            
	                        </div>

	                        <!-- STEP 3-->
	                        <div class="branch" id="Website">
	                            <div class="step" data-state="end">
	                                <h2 class="section_title">Tentang Aplikasi</h2>
	                                
									<div class="form-group add_bottom_30">
	                                    <div class="form-group add_top_30">
											<label for="name">Apa Tujuan Pembuatan Aplikasi diinginkan?</label>
											<textarea name="tujuan" id="" cols="10" rows="2" type="text" name="tujuan" id="tujuan" class="form-control required"></textarea>  
										</div>
	                                </div>
									<div class="form-group add_bottom_30">
	                                    <div class="form-group add_top_30">
											<label for="name">Fitur Apa Saja Yang Dibutuhkan?</label>
											<textarea name="fitur" id="" cols="10" rows="2" type="text" name="fitur" id="fitur" class="form-control required"></textarea>  
										</div>
	                                </div>
									<div class="form-group add_bottom_30">
	                                    <div class="form-group add_top_30">
											<label for="name">Deskripsikan Mengenai Aplikasi Yang diinginkan!</label>
											<textarea name="deskripsi" id="" cols="10" rows="2" type="text" name="fitur" id="fitur" class="form-control required"></textarea>  
										</div>
	                                </div>
	                                
	                            </div>
	                        </div>
	                       

	                        <div class="submit step" id="end">
	                            <div class="summary">
	                                <div class="wrapper">
	                                    <h3>Terima Kasih Atas Waktu Anda <br><span id="nama"></span>!</h3>
	                                    <p>Kami akan menghubungi Anda segera di alamat email anda atau di nomor telepon anda <strong id="email"></strong></p>
	                                </div>
	                                <div class="text-center">
	                                    <div class="form-group terms">
	                                        <label class="container_check">Harap setujui <a href="#" data-toggle="modal" data-target="#terms-txt">Syarat dan Ketentuan</a> Sebelum Kirim
	                                            <input type="checkbox" name="terms" value="Yes" class="required">
	                                            <span class="checkmark"></span>
	                                        </label>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>

	                    </div>
	                    <div id="bottom-wizard">
	                        <button type="button" name="backward" class="backward">Kembali</button>
	                        <button type="button" name="forward" class="forward">Selanjutnya</button>
	                        <button type="submit" name="tambah" class="submit"></button>
	                    </div>
	                </form>
	            </div>
	        </div>
	    </div>
	</div>

	<div class="cd-overlay-nav">
		<span></span>
	</div>

	<div class="cd-overlay-content">
		<span></span>
	</div>

	
	<!-- Modal terms -->
	<div class="modal fade" id="terms-txt" tabindex="-1" role="dialog" aria-labelledby="termsLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="termsLabel">Syarat dan Ketentuan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">
					<p>Terima kasih telah memilih Cleverlabs Teknologi Indonesia sebagai layanan konsultasi anda. Cleverlabs Teknologi Indonesia akan terus berusaha memberikan pelayanan yang terbaik demi terciptanya kepuasan pelanggan. 
						Untuk menghindari kesalahpahaman dan perselisihan dikemudian hari maka Cleverlabs Teknologi Indonesia membuat peraturan dan ketentuan layanan sebagai perjanjian yang mengikat antara para pelanggan dengan Cleverlabs Teknologi Indonesia .</p>
					<p> 
						<li>
							Cleverlabs Teknologi Indonesia dapat mengubah Ketentuan Penggunaan Layanan dari waktu ke waktu, dan Cleverlabs Teknologi Indonesia akan memberitahukan mengenai perubahan tersebut kepada PELANGGAN melalui email atau dengan memberikan pesan tertulis pada saat PELANGGAN menggunakan Layanan. 
							Apabila PELANGGAN terus menggunakan Layanan setelah menerima pesan tersebut, maka PELANGGAN setuju untuk tunduk pada perubahan Ketentuan Penggunaan tersebut.
						</li>
						<li>
							Dari waktu ke waktu, Cleverlabs Teknologi Indonesia dapat menambah, merubah atau menghilangkan seluruh atau sebagian fitur atau fungsi dalam Layanan. PELANGGAN dapat melakukan instalasi atas versi terbaru untuk menerima perubahan-perubahan tersebut. Cloud Teknologi Indonesia juga dapat memutuskan untuk berhenti menyediakan seluruh atau sebagian dari Layanan pada setiap waktu, 
							dan tidak ada di dalam Syarat Ketentuan yang dapat dijadikan sebagai jaminan bahwa aplikasi Android atau bagian dari Layanan manapun untuk selalu tersedia, baik pada bentuk saat ini atau bentuk lainnya, atau dimana Cleverlabs Teknologi Indonesia akan terus mendukung, menjaga, atau meneruskan untuk menawarkan Layanan.
						</li> 
					</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn_1" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
	
	<script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/common_scripts.min.js"></script>
	<script src="js/velocity.min.js"></script>
	<script src="js/common_functions.js"></script>
	<script src="js/file-validator.js"></script>

	<script src="js/func_1.js"></script>

</body>
</html>