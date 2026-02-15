<div class="card mb-4">
    <div class="card-header">Item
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
                <th scope="col" class="text-center"><i class="bi bi-trash"></i></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT * FROM shelfcart as s , product_info as p
                        WHERE s.shelfcart_product_upc = p.product_upc and s.shelfcart_branch_keyid = '$session_branch_keyid'
                        Order by s.shelfcart_updatetimestamp desc";
                    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                    $i = 0;
                    $pcs = 0;
                    $sumtotal = 0;
                    if (!mysqli_num_rows($result)) echo "<script> window.location='?'; </script>";
                    while($row = mysqli_fetch_array($result))
                    {
                        echo '<tr><form class="form-group" action="" method="post">';
                        echo '<td>'.$row['product_upc'].'</td>';
                        echo '<td>'.$row['product_name'].'</td>';
                        echo '<td class="text-end">'.number_format($row['product_price'], 2).'</td>';
                        echo '<td class="text-end">'.$row['shelfcart_qty'].'</td>';
                        $total = $row['shelfcart_qty']*$row['product_price'];
                        echo '<th class="text-end">'.number_format($total, 2).'</th>';
                        ?>
                        <input type="hidden" name="shelfcart_keyid" value="<?php echo $row['shelfcart_keyid']; ?>">
                        <?php
                        echo '<td class="text-center"><button type="submit" name="action" value="pickout" class="btn btn-warning btn-sm"><i class="bi bi-trash"></i></button></td>';
                        echo '</tr></form>';
                        $i++;
                        $pcs = $pcs + $row['shelfcart_qty'];
                        $sumtotal = $sumtotal + $total;
                        $nextstep = 1;
                    }
                ?>
            </tbody>
            <tfoot>
                <tr><form class="form-group" action="" method="post">
                    <th class="text-end" colspan="2"><?php echo $i;?> UPC in total</th>
                    <th class="text-end" colspan="2"><?php echo $pcs;?> pcs.</th>
                    <th class="text-end">฿<?php echo number_format($sumtotal, 2);?></th>
                    <td class="text-center"><button type="submit" name="action" value="pickoutall" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></td>
                </tr></form>
            </tfoot>
        </table>
    </div>
</div>
