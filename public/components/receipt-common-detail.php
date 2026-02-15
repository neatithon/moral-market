<?php
    $sqlshelfinfo = "SELECT * FROM receipt
        WHERE receipt_ref = '$receiptref' and receipt_shelf_number = '$shelf_number'
        ORDER BY receipt_product_upc";
?>
<div class="col-lg-8">
    <div class="card mb-4">
        <div class="card-header">
            <?php
                echo 'Shelf number <span class="badge bg-warning text-dark">'.$shelf_number.'</span>';
            ?>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                    <th scope="col">UPC</th>
                    <th scope="col">Product name</th>
                    <th scope="col" class="text-end">Price</th>
                    <th scope="col" class="text-end">Qty</th>
                    <th scope="col" class="text-end">Total</th>
                    <th scope="col" class="text-center"><i class="bi bi-credit-card-fill"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 0;
                        $pcs = 0;
                        $sumtotal = 0;
                        $resultshelfinfo = mysqli_query($connect, $sqlshelfinfo) or die(mysqli_error($connect));
                        while($row = mysqli_fetch_array($resultshelfinfo))
                        {
                            echo '<tr>';
                            echo '<td>'.$row['receipt_product_upc'].'</td>';
                            echo '<td>'.$row['receipt_product_name'].'</td>';
                            echo '<td class="text-end">'.number_format($row['receipt_product_price'], 2).'</td>';
                            echo '<td class="text-end">'.$row['receipt_product_qty'].'</td>';
                            $total = $row['receipt_product_qty']*$row['receipt_product_price'];
                            echo '<th class="text-end">'.number_format($total, 2).'</th>';
                            echo '<td class="text-center"><i class="bi bi-check-circle-fill text-success"></i></td>';
                            echo '</tr>';
                            $i++;
                            $pcs = $pcs + $row['receipt_product_qty'];
                            $sumtotal = $sumtotal + $total;
                            $bankid = $row['receipt_miniqrbankid'];
                            $transref = $row['receipt_miniqrtransref'];
                            $seller_keyid = $row['receipt_seller_keyid'];
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-end" colspan="2"><?php echo $i;?> UPC in total</th>
                        <th class="text-end" colspan="2"><?php echo $pcs;?> pcs.</th>
                        <th class="text-end">฿<?php echo number_format($sumtotal, 2);?></th>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="col-lg-4">
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 text-center">
                <div class="col-12">
                    <?php
                        if (!empty($bankid) && !empty($transref))
                        {
                            $sql = "SELECT * FROM banklist WHERE banklist_id = '$bankid'";
                            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                            $row = mysqli_fetch_array($result);
                            $banklist_enname = $row['banklist_enname'];
                            echo '<p><b>'.$banklist_enname.'</b></p>'.
                                '<p>Transaction Ref.<br><b>'.$transref.'</b></p>';
                        }
                        else
                        {
                            echo '<p><b>Pay without adding a Mini QR code.</b></p>';
                        }

                        $sql = "SELECT * FROM user_seller WHERE seller_keyid = '$seller_keyid'";
                        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                        $row = mysqli_fetch_array($result);
                        $seller_shopname = $row['seller_shopname'];
                        $seller_firstname = $row['seller_firstname'];
                        $seller_lastname = $row['seller_lastname'];
                        $seller_tel = $row['seller_tel'];
                    ?>
                </div>
                <div class="col-12">

                Shop : <b><?php echo $seller_shopname ; ?></b><br>
                Seller : <b><?php echo $seller_firstname." ".$seller_lastname ; ?></b><br>
                Tel. : <b><?php echo $seller_tel ; ?></b>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    if (!isset($amounttotal) || !isset($pcstotal))
    {
        $pcstotal = 0;
        $amounttotal = 0;
    }
    $amounttotal = $amounttotal+$sumtotal;
    $pcstotal = $pcstotal+$pcs;
?>
<script>
document.getElementById("qty").innerHTML = " <?php echo $pcstotal ;?>";
document.getElementById("amount").innerHTML = " <?php echo '฿'.number_format($amounttotal, 2) ;?>";
</script>
