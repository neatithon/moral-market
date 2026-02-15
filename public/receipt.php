<?php
require_once "components/func.php";
require_once "config.php";

$timenow = new DateTime();
$timenow->setTimezone(new DateTimeZone('Asia/Bangkok'));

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
                <a class="navbar-brand" href="#!">CAMT Moral Market</a>
            </div>
        </nav>
        <!-- Page header with logo and tagline-->
        <header class="py-3 bg-light border-bottom mb-4">
            <div class="container">
                <h2 class="text-center">Receipt</h2>
            </div>
        </header>
        <?php

            if(!empty($_GET["ref"]))
            {
                if(!empty($_GET["shelf"]) || !empty($_GET["promptpay"]) || !empty($_GET["seller"]))
                {
                    require_once "components/receipt-specific-index.php";
                }
                else
                {
                    require_once "components/receipt-common-index.php";
                }
            }
            else
            {
                require_once "components/receipt-form-index.php";
            }
        ?>
        <!-- Footer-->
        <footer class="bg-dark fixed-bottom">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; 2022 CAMT Moral Market – Powered by Neatithon Phumeim.</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>

        <script src="https://unpkg.com/feather-icons"></script>
        <script>feather.replace()</script>
    </body>
</html>
