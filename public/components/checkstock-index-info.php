<?php
$upc = trim($_GET["upc"]);
$sql = "SELECT * FROM product_info WHERE product_upc = '$upc'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
if (!mysqli_num_rows($result))
{
    echo "<script> window.location='?page=checkstock&alert=Not found $upc.'; </script>";
}
else
{
    $row = mysqli_fetch_array($result);
    $product_keyid = $row['product_keyid'];
    $product_name = $row['product_name'];
    $product_detail = $row['product_detail'];
    $product_price = $row['product_price'];
    $product_inventory = $row['product_inventory'];
    $product_seller_keyid = $row['product_seller_keyid'];
    
    $sql2 = "SELECT SUM(product_qty) FROM product_shelf WHERE product_keyid = '$product_keyid'";
    $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
    $row2 = mysqli_fetch_array($result2);
    $product_qtyonshelf = $row2['SUM(product_qty)'];
    $product_qtyall = $product_qtyonshelf + $product_inventory;

    $sql3 = "SELECT * FROM user_seller WHERE seller_keyid = '$product_seller_keyid'";
    $result3 = mysqli_query($connect, $sql3) or die(mysqli_error($connect));
    $row3 = mysqli_fetch_array($result3);
    $seller_shopname = $row3['seller_shopname'];
    $seller_firstname = $row3['seller_firstname'];
    $seller_lastname = $row3['seller_lastname'];
    $seller_tel = $row3['seller_tel'];
}

?>

<!-- Page content-->
<div class="container">
    <div class="row">
        <div class="col-lg-2">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 text-center">
                            <form>
                                <div class="mb-3">
                                    <input type="hidden" name="page" value="checkstock">
                                    <input type="text" class="form-control" id="upc" name="upc" placeholder="Input UPC" autofocus>
                                </div>
                                <button type="submit" class="btn btn-outline-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header"><b><?php echo "$upc : $product_name" ;?></b>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <p><?php echo $product_detail ;?></p>
                            <p><i class="bi bi-tag"></i> ฿<?php echo number_format($product_price, 2) ;?>
                            <br><i class="bi bi-shop"></i> <?php echo $seller_shopname ;?>
                            <br><i class="bi bi-person"></i> <?php echo "$seller_firstname $seller_lastname" ;?>
                            <br><i class="bi bi-phone"></i> <?php echo $seller_tel ;?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Available in all <b><?php echo $product_qtyall ;?></b> pcs.
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <p><i class="bi bi-house"></i> <b><?php echo $product_inventory ;?></b> in storehouse
                            <?php
                                $sql4 = "SELECT * FROM product_shelf WHERE product_keyid = '$product_keyid' ORDER BY product_qty DESC";
                                $result4 = mysqli_query($connect, $sql4) or die(mysqli_error($connect));
                                while($row4 = mysqli_fetch_array($result4))
                                {
                                    $shelf_keyid = $row4['shelf_keyid'];
                                    $sql5 = "SELECT * FROM branch_info as br, product_shelf as ps, shelf_info as si
                                        WHERE ps.shelf_keyid = '$shelf_keyid' and ps.shelf_keyid = si.shelf_keyid and si.shelf_branch_keyid = br.branch_keyid";
                                    $result5 = mysqli_query($connect, $sql5) or die(mysqli_error($connect));
                                    $row5 = mysqli_fetch_array($result5);
                                    $branch_name = $row5['branch_name'];

                                    echo '<br><i class="bi bi-shop"></i> <b>'.$row4['product_qty'].'</b> in '.$branch_name;
                                }
                            ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
