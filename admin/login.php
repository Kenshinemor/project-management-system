<?php
session_start();
include "koneksi.php";


	if((!isset($_POST['usernames'])) || (!isset($_POST['passwords'])))
	{
		?>
			<script type="text/javascript">
				window.location.href = "loginform.php";
			</script>
			<?php
	}

	$username = $_POST['usernames']; 
	$password = $_POST['passwords'];

	$username = addslashes($username);
	$username = stripslashes($username); 
	$username = mysqli_real_escape_string($con, $username); 
	$username = htmlspecialchars($username); 
	$username = mysqli_escape_string($con, $username);

	$password = addslashes($password);
	$password = stripslashes($password); 
	$password = mysqli_real_escape_string($con, $password); 
	$password = htmlspecialchars($password); 
	$hashpass = mysqli_escape_string($con, hash("sha256",$password));

	$sqlx = "SELECT count(id_admin) as cek FROM admin WHERE password_admin = '$hashpass' AND username_admin = '$username'";
	$hasilx = mysqli_query($con, $sqlx);
	$datax = mysqli_fetch_array($hasilx);

	$sqlxs = "SELECT count(id_pengguna) as cek FROM pengguna WHERE password_pengguna = '$hashpass' AND username_pengguna = '$username'";
	$hasilxs = mysqli_query($con, $sqlxs);
	$dataxs = mysqli_fetch_array($hasilxs);
	
	//kalau ada yang satu baris hasil, berarti valid
	if($datax['cek']!=0) 
	{


			$sqlxx = "SELECT * FROM admin WHERE password_admin = '$hashpass' AND username_admin = '$username'";
			$hasilxx = mysqli_query($con, $sqlxx);
			$dataxx = mysqli_fetch_array($hasilxx);

			$_SESSION['idper'] = $dataxx['id_admin'];
			$_SESSION['loginper'] = true;
			$_SESSION['tipeper'] = "admin";
			$_SESSION['passper'] = $password;	
			$_SESSION['userper'] = $username;				
			?>
			<script type="text/javascript">
				window.location.href = "index.php";
			</script>
			<?php
		
	}elseif($dataxs['cek']!=0) 
	{


			$sqlxx = "SELECT * FROM pengguna WHERE password_pengguna = '$hashpass' AND username_pengguna = '$username'";
			$hasilxx = mysqli_query($con, $sqlxx);
			$dataxx = mysqli_fetch_array($hasilxx);

			$_SESSION['idper'] = $dataxx['id_pengguna'];
			$_SESSION['loginper'] = true;
			$_SESSION['tipeper'] = "pengguna";
			$_SESSION['passper'] = $password;	
			$_SESSION['userper'] = $username;				
			?>
			<script type="text/javascript">
				window.location.href = "index.php";
			</script>
			<?php
		
	}else{
		?>
			<script type="text/javascript">
				window.alert("Username/Password Incorrect!");		
			</script>
			<script type="text/javascript">
				window.location.href = "loginform.php";
			</script>
		<?php
	}

?>


	
