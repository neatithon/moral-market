<?php

if (!empty($_GET['receiptref']))
{
    $receiptref = $_GET['receiptref'];
}
else
{
    echo "<script> window.location='clear.php'; </script>";
}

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
                require_once "3receipt-title.php";
                $resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
                while ($rowreceiptshelf = mysqli_fetch_array($resultreceiptshelf))
                {
                    $shelf_number = $rowreceiptshelf['receipt_shelf_number'];
                    require "3receipt-detail.php";
                }
            }
            else
            {
                echo "<script> window.location='clear.php'; </script>";
            }
        ?>
    </div>
</div>
