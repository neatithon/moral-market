<?php

$receiptref = trim($_GET["ref"]);

if(!empty($_GET["shelf"]))
{
    $shelf = $_GET["shelf"];
    $shelfcondition = "AND receipt_shelf_keyid = '$shelf'";
}
else $shelfcondition = "";

if(!empty($_GET["promptpay"]))
{
    $promptpay = $_GET["promptpay"];
    $promptpaycondition = "AND receipt_promptpay_keyid = '$promptpay'";
}
else $promptpaycondition = "";

if(!empty($_GET["seller"]))
{
    $seller = $_GET["seller"];
    $sellercondition = "AND receipt_seller_keyid = '$seller'";
}
else $sellercondition = "";

$sqlreceiptshelf = "SELECT * FROM receipt
    WHERE receipt_ref = '$receiptref' $shelfcondition $promptpaycondition $sellercondition
    GROUP BY receipt_shelf_number
    ORDER BY receipt_shelf_number";
$resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
?>

<!-- Page content-->
<div class="container">
    <div class="row">
        <?php
            if (mysqli_num_rows($resultreceiptshelf))
            {
                require_once "receipt-specific-title.php";
                $resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
                while ($rowreceiptshelf = mysqli_fetch_array($resultreceiptshelf))
                {
                    $shelf_number = $rowreceiptshelf['receipt_shelf_number'];
                    require "receipt-common-detail.php";
                }
            }
            else
            {
                echo "<script> window.location='receipt.php?alert=Something went wrong.'; </script>";
            }
        ?>
    </div>
</div>
