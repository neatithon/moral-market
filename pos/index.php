<?php
require_once "components/func.php";
session_start();
require_once "config.php";

if(empty($_SESSION['branch_keyid']))
{
  header( "location: logout.php" ); exit(0);
}
else
{
  $session_branch_keyid = $_SESSION['branch_keyid'];
  $sql = "SELECT * FROM branch_info WHERE branch_keyid = '$session_branch_keyid'";
  $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
  $row = mysqli_fetch_array($result);
  $branch_name = $row["branch_name"];
}

$timenow = new DateTime();
$timenow->setTimezone(new DateTimeZone('Asia/Bangkok'));

// กันไม่ให้กลับมาเพิ่มสินค้าทีหลัง
$sql = "SELECT * FROM shelfcart
    WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'Y'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
if(mysqli_num_rows($result))
{
    $sql = "SELECT * FROM shelfcart
        WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'N'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    if(mysqli_num_rows($result))
    {
        $_GET['page'] = "pay";
    }
    else
    {
        $_GET['page'] = "receipt";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>ตลาดนัดคุณธรรม CAMT</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">
    </head>
    <body>
        <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href=".">CAMT Moral Market | Branch : <?php echo $branch_name?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <!-- <li class="nav-item"><a class="nav-link active" href="?page=cart">POS</a></li> -->
                        <li class="nav-item"><a class="nav-link" href="?page=cart">POS</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=checkstock">Check stock</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=apply">สมัครร้านค้า</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Page header with logo and tagline-->
        <header class="py-3 bg-light border-bottom mb-4">
            <div class="container">
                <?php
                    if(isset($_GET['page']) && $_GET['page']=="cart") require_once "components/header-icon-cart.php";
                    else if(isset($_GET['page']) && $_GET['page']=="pay") require_once "components/header-icon-pay.php";
                    else if(isset($_GET['page']) && $_GET['page']=="receipt") require_once "components/header-icon-receipt.php";
                    else if(isset($_GET['page']) && $_GET['page']=="checkstock") require_once "components/header-checkstock.php";
                    else if(isset($_GET['page']) && $_GET['page']=="apply") require_once "components/header-applyseller.php";
                    else require_once "components/header-icon-else.php";
                ?>
            </div>
        </header>
        <?php
            // require_once "components/nav.php";

            if(isset($_GET['page']))
            {
            if($_GET['page']=="cart") require_once "components/1cart.php";
            else if($_GET['page']=="pay") require_once "components/2pay.php";
            else if($_GET['page']=="receipt") require_once "components/3receipt.php";
            else if($_GET['page']=="checkstock") require_once "components/checkstock-index.php";
            else if($_GET['page']=="apply") require_once "components/applyseller-index.php";
            else if($_GET["page"]=="logout") require_once "components/logout.php";
            else require_once "components/1cart.php";
            }
            else require_once "components/1cart.php";
            
        ?>
        <!-- Footer-->
        <footer class="bg-dark fixed-bottom">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; 2022 CAMT Moral Market – Powered by Neatithon Phumeim. <a href="logout.php"><i class="bi bi-power"></i></a></p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>

        <script src="https://unpkg.com/feather-icons"></script>
        <script>feather.replace()</script>

        <script>
            document.getElementById('timer').innerHTML =
            05 + ":" + 01;
            startTimer();


            function startTimer() {
            var presentTime = document.getElementById('timer').innerHTML;
            var timeArray = presentTime.split(/[:]+/);
            var m = timeArray[0];
            var s = checkSecond((timeArray[1] - 1));
            if(s==59){m=m-1}
            if(m<0){
                return window.location='clear.php';
            }
            
            document.getElementById('timer').innerHTML =
                m + ":" + s;
            console.log(m)
            setTimeout(startTimer, 1000);
            
            }

            function checkSecond(sec) {
            if (sec < 10 && sec >= 0) {sec = "0" + sec}; // add zero in front of numbers < 10
            if (sec < 0) {sec = "59"};
            return sec;
            }
        </script>


    </body>
</html>
