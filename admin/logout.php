<?php
    session_start();
?>
<html>
    <head>
        <title></title>
    </head>
    <body>  
        <?php
            $_SESSION['idper'] = 0;
        	$_SESSION['loginper'] = false;
        	$_SESSION['userper'] = 0;
        	$_SESSION['passper'] = 0;
        ?>
        <script type="text/javascript">
          window.location.href = "../pelanggan.php";
        </script>
    </body>
</html>


		