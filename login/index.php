<?php
ob_start();
session_start();
require_once "components/func.php";
require_once "config.php";
$timenow = new DateTime();
$timenow->setTimezone(new DateTimeZone('Asia/Bangkok'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>ตลาดนัดคุณธรรม CAMT - Sign in</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
</head>
<body>
	
	
	<div class="container-login100" style="background-image: url('images/bg-01.jpg');">
		<div class="wrap-login100 p-l-55 p-r-55 p-t-80 p-b-30">
			<?php
if (!empty($_GET["r"]) || !empty($_POST["r"])) {
	if (!empty($_POST["r"])) {
		$_GET["r"] = $_POST["r"];
	}
	if ($_GET["r"] == "seller")
		require_once "components/seller-getlogin.php";
	else if ($_GET["r"] == "seller-login")
		require_once "components/seller-login.php";
	else if ($_GET["r"] == "seller-reset")
		require_once "components/seller-reset.php";
	else if ($_GET["r"] == "manager")
		require_once "components/manager-getlogin.php";
	else if ($_GET["r"] == "manager-login")
		require_once "components/manager-login.php";
	else if ($_GET["r"] == "manager-reset")
		require_once "components/manager-reset.php";
	else if ($_GET["r"] == "pos")
		require_once "components/pos-getlogin.php";
	else if ($_GET["r"] == "pos-login")
		require_once "components/pos-login.php";
	else
		gotoindex();
}
else {
	gotoindex();
}
function gotoindex()
{
	require_once "components/select-r.php";
}
?>
		</div>
	</div>
	
	

	<div id="dropDownSelect1"></div>
	
<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>
