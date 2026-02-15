<?php
    $sqlshelfinfo = "SELECT * FROM shelfcart
        WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_shelf_number = '$shelf_number'
        ORDER BY shelfcart_product_upc";
?>
<!-- Blog entries-->
<div class="col-lg-8">
    <!-- Featured blog post-->
    <?php
        $sql = "SELECT * FROM shelfcart
        WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'Y'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if(!mysqli_num_rows($result))
        {
            require_once "2pay-backtocartcard.php";
        }
    ?>
    <div class="card mb-4">
        <div class="card-header bg-secondary text-light">
            <?php
                $resultshelfinfo = mysqli_query($connect, $sqlshelfinfo) or die(mysqli_error($connect));
                $row = mysqli_fetch_array($resultshelfinfo);
                echo 'Shelf number '.$shelf_number.' : '.$row['shelfcart_seller_shopname'];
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
                            echo '<td>'.$row['shelfcart_product_upc'].'</td>';
                            echo '<td>'.$row['shelfcart_name'].'</td>';
                            echo '<td class="text-end">'.number_format($row['shelfcart_price'], 2).'</td>';
                            echo '<td class="text-end">'.$row['shelfcart_qty'].'</td>';
                            $total = $row['shelfcart_qty']*$row['shelfcart_price'];
                            echo '<th class="text-end">'.number_format($total, 2).'</th>';
                            echo '<td class="text-center"><i class="bi bi-clock-fill text-secondary"></i></td>';
                            echo '</tr>';
                            $i++;
                            $pcs = $pcs + $row['shelfcart_qty'];
                            $sumtotal = $sumtotal + $total;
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

<?php
    require_once "2pay-qrpaycard.php";
?>
