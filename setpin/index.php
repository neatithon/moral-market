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
	<title>ตลาดนัดคุณธรรม CAMT</title>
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


	<div class="container-contact100">
		<!-- <div class="contact100-map" id="google_map" data-map-x="40.722047" data-map-y="-73.986422" data-pin="images/icons/map-marker.png" data-scrollwhell="0" data-draggable="1"></div> -->

		<?php
if (!empty($_GET["r"]) || !empty($_POST["r"])) {
	if (!empty($_GET["keyid"]) || !empty($_POST["keyid"])) {
		if (!empty($_POST["r"])) {
			$_GET["r"] = $_POST["r"];
		}
		if (!empty($_POST["keyid"])) {
			$_GET["keyid"] = $_POST["keyid"];
		}
		$r = $_GET["r"];
		$keyid = $_GET["keyid"];

		if ($r == "seller") {
			$sql = "SELECT * FROM user_seller WHERE seller_keyid = '$keyid'";
			$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
			if (mysqli_num_rows($result)) {
				$row = mysqli_fetch_array($result);
				$userid = $row['seller_id'];
				$fname = $row['seller_firstname'];
				$lname = $row['seller_lastname'];
				$birthday = $row['seller_birthday'];
				$tel = $row['seller_tel'];
				$pin = $row['seller_pin'];
				$linenotifytoken = $row['seller_linenotifytoken'];
			}
			else
				gotoindex();
		}
		else if ($r == "manager") {
			$sql = "SELECT * FROM user_manager WHERE manager_keyid = '$keyid'";
			$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
			if (mysqli_num_rows($result)) {
				$row = mysqli_fetch_array($result);
				$userid = $row['manager_id'];
				$fname = $row['manager_firstname'];
				$lname = $row['manager_lastname'];
				$birthday = $row['manager_birthday'];
				$tel = $row['manager_tel'];
				$pin = $row['manager_pin'];
				$linenotifytoken = $row['manager_linenotifytoken'];
			}
			else
				gotoindex();
		}
		else
			gotoindex();

		if (empty($pin)) {
			require_once "components/setpin-form.php";
		}
		else
			gotoindex();
	}
	else
		gotoindex();
}
else
	gotoindex();

function gotoindex()
{
	header("Location: ../login");
}
?>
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
	<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE"></script>
	<script src="js/map-custom.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-23581568-13');
</script>

</body>
</html>
