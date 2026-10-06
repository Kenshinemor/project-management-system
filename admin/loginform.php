<!doctype html>
<html class="no-js " lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

<title>Login</title>

<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">


<link rel="stylesheet" href="assets/css/main.css">    
<link rel="stylesheet" href="assets/css/color_skins.css">
</head>
<body class="theme-black">
<div class="authentication">
    <div class="container">
        <div class="col-md-12 content-center">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="company_detail">
                        <h4 class="logo"><img src="assets/images/logo1.svg" alt=""> Cleverlabs</h4>
                        <h3>Cleverlabs Teknologi Indonesia</h3>
                        <p>Menawarkan jasa konsultan IT dan Digital Marketing dalam berbagai platform layanan.</p>                        
                        <div class="footer">
                            <ul  class="social_link list-unstyled">
                                <li><a href="https://cleverlabs.id/" title="google"><i class="zmdi zmdi-globe"></i></a></li>
                                <li><a href="https://www.instagram.com/cleverlabs.id/" title="Instagram"><i class="zmdi zmdi-instagram"></i></a></li>
                                <li><a href="https://www.linkedin.com/company/cleverlabsindonesia/" title="LinkedIn"><i class="zmdi zmdi-linkedin"></i></a></li>
                                <li><a href="https://web.facebook.com/cleverlabsindonesia/" title="Facebook"><i class="zmdi zmdi-facebook"></i></a></li>
                            </ul>
                            <hr>
                            <ul>
                                <li><a href="../pelanggan.php#kontak" target="_blank">Kontak</a></li>
                                <li><a href="../pelanggan.php#tentang" target="_blank">Tentang</a></li>
                                <li><a href="../pelanggan.php#pelayanan" target="_blank">Pelayanan</a></li>
                            </ul>
                        </div>
                    </div>                    
                </div>
                <div class="col-lg-5 col-md-12 offset-lg-1">
                    <div class="card-plain">
                        <div class="header">
                            <h5>LOGIN</h5>
                        </div>
                        <form class="form" action="login.php" method="POST">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Nama Pengguna" name="usernames" required/>
                                <span class="input-group-addon"><i class="zmdi zmdi-account-circle"></i></span>
                            </div> 
                            <div class="input-group">
                                <input type="password" placeholder="Kata Sandi" class="form-control" name="passwords" required/>
                                <span class="input-group-addon"><i class="zmdi zmdi-lock"></i></span>
                            </div>                            
                        <div class="footer">
                            <button type="submit" class="btn btn-primary btn-round btn-block">MASUK</button>
                        </div>
                        </form>
                        <!-- <a href="forgot-password.html" class="link">Lupa Kata Sandi?</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="assets/bundles/libscripts.bundle.js"></script>
<script src="assets/bundles/vendorscripts.bundle.js"></script> 
</body>
</html>