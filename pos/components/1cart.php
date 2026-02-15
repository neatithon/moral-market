<?php

if (isset($_POST["action"]))
{
    if ($_POST["action"]=="pickout")
    {
        $shelfcart_keyid = $_POST["shelfcart_keyid"];
        $sql = "DELETE FROM shelfcart WHERE shelfcart_keyid = $shelfcart_keyid";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }

    if ($_POST["action"]=="pickoutall")
    {
        $sql = "DELETE FROM shelfcart WHERE shelfcart_branch_keyid = $session_branch_keyid";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }

    if ($_POST["action"]=="updatecart")
    {
        $upc = trim($_POST["upc"]);
        $qty = trim($_POST["qty"]);

        if($upc=="!@#$%^&*(action)_+")
        {
            echo "<script> window.location='?page=pay'; </script>";
        }

        // ใน cart มี UPC นี้หรือไม่
        $sql = "SELECT * FROM shelfcart
            WHERE shelfcart_product_upc = '$upc' and shelfcart_branch_keyid = '$session_branch_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result)) // ถ้ามี
        {
            $row = mysqli_fetch_array($result);
            $shelfcart_qty = $row['shelfcart_qty'];
            $qty = $shelfcart_qty + $qty;
            if ($qty >= 1)
            {
                $sql = "UPDATE shelfcart SET shelfcart_qty = '$qty'
                    WHERE shelfcart_product_upc = '$upc' and shelfcart_branch_keyid = '$session_branch_keyid'";
                $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            }
            else
            {
                $sql = "DELETE FROM shelfcart WHERE shelfcart_product_upc = '$upc' and shelfcart_branch_keyid = '$session_branch_keyid'";
                $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            }
        }
        else
        {
            $sql = "SELECT * FROM product_info as pdi , product_shelf as ps , shelf_info as si , user_seller as us , promptpay_info as ppi
                WHERE pdi.product_upc = '$upc' and pdi.product_keyid = ps.product_keyid and ps.shelf_keyid = si.shelf_keyid and pdi.product_seller_keyid = us.seller_keyid
                and si.shelf_promptpay_keyid = ppi.promptpay_keyid and si.shelf_branch_keyid = '$session_branch_keyid'";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            if ($row = mysqli_fetch_array($result))
            {
                if ($qty >= 1)
                {
                    $shelf_keyid = $row['shelf_keyid'];
                    $shelf_number = $row['shelf_number'];
                    $product_keyid = $row['product_keyid'];
                    $product_name = $row['product_name'];
                    $product_price = $row['product_price'];
                    $promptpay_keyid = $row['promptpay_keyid'];
                    $promptpay_alias = $row['promptpay_alias'];
                    $promptpay_code = $row['promptpay_code'];
                    $seller_keyid = $row['seller_keyid'];
                    $seller_shopname = $row['seller_shopname'];
                    $seller_firstname = $row['seller_firstname'];
                    $seller_lastname = $row['seller_lastname'];
                    $seller_tel = $row['seller_tel'];

                    $sqlinsert = "INSERT INTO shelfcart (shelfcart_branch_keyid, shelfcart_shelf_keyid, shelfcart_shelf_number, shelfcart_product_upc, shelfcart_product_keyid,
                        shelfcart_name, shelfcart_qty, shelfcart_price, shelfcart_promptpay_keyid, shelfcart_promptpay_alias, shelfcart_promptpay_code, shelfcart_seller_keyid,
                        shelfcart_seller_shopname, shelfcart_seller_firstname, shelfcart_seller_lastname, shelfcart_seller_tel)
                        VALUES ('$session_branch_keyid', '$shelf_keyid', '$shelf_number', '$upc', '$product_keyid',
                        '$product_name', '$qty', '$product_price', '$promptpay_keyid', '$promptpay_alias', '$promptpay_code', '$seller_keyid',
                        '$seller_shopname', '$seller_firstname', '$seller_lastname', '$seller_tel')";
                    $resultinsert = mysqli_query($connect, $sqlinsert) or die(mysqli_error($connect));
                }
                else
                {
                    jsalert("The operation is not correct. The quantity of goods should not be less than 0.");
                }
            }
            else
            {
                jsalert("An error occurred. This may be because this product does not exist in the system.");
            }
        }
    }
}

?>

        <!-- Page content-->
        <div class="container">
            <div class="row">
                <!-- Blog entries-->
                <div class="col-lg-8">
                    <!-- Featured blog post-->
                    <?php
                        if (isset($_GET['page']) && $_GET['page'] == "cart")
                        {
                            require_once "1cart-invoicecard.php";
                        }
                        else
                        {
                            require_once "1cart-slideshowcard.php";
                        }
                    ?>
                </div>
                <!-- Side widgets-->
                <div class="col-lg-4">
                    <?php
                        if (isset($nextstep))
                        {
                            require_once "1cart-paymethodcard.php";
                        }
                    ?>
                    <!-- Scan widget-->
                    <div class="card mb-4">
                        <div class="card-header">Scan Universal Product Code
                        </div>
                        <div class="card-body">
                            <form action="?page=cart" method="post" class="row g-3">
                                <?php
                                    if (isset($nextstep))
                                    {
                                        echo '<div class="col-12">
                                            You can reduce the quantity of a product by entering a negative number such as -1.
                                            </div>';
                                    }
                                ?>
                                <div class="col-4">
                                    <label for="qty" class="form-label">Pick Qty</label>
                                    <input type="number" class="form-control" id="qty" name="qty" value="1" required>
                                </div>
                                <div class="col-8">
                                    <label for="upc" class="form-label">Universal Product Code</label>
                                    <input type="text" class="form-control" id="upc" name="upc" placeholder="Barcode or QR Code" autofocus required>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-outline-primary btn-sm" name="action" value="updatecart" >Update cart</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
