<?php

$receiptref = trim($_GET["ref"]);

$sqlreceiptshelf = "SELECT * FROM receipt
    WHERE receipt_ref = '$receiptref'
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
                require_once "receipt-common-title.php";
                $resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
                while ($rowreceiptshelf = mysqli_fetch_array($resultreceiptshelf))
                {
                    $shelf_number = $rowreceiptshelf['receipt_shelf_number'];
                    require "receipt-common-detail.php";
                }
            }
            else
            {
                echo "<script> window.location='receipt.php?alert=Receipt not found $receiptref.'; </script>";
            }
        ?>
    </div>
</div>
