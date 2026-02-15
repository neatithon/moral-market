<?php
    $resultshelfinfo = mysqli_query($connect, $sqlshelfinfo) or die(mysqli_error($connect));
    $row = mysqli_fetch_array($resultshelfinfo);
    $shelfcart_promptpay_code = $row['shelfcart_promptpay_code'];
    $bankid = $row['shelfcart_miniqrbankid'];
    $transref = $row['shelfcart_miniqrtransref'];

    $amount = number_format($sumtotal,2,".","");
    $amountlength = strlen($amount);
    $pptag54 = "54".sprintf('%02d', $amountlength).$amount ;
    $ppcode = $shelfcart_promptpay_code.$pptag54 ;
    // function submitminiqrform($a)
    //                     {
    //                         echo '<form action="" method="post">'.
    //                             '<input type="text" class="form-control" id="miniqr" name="miniqr" placeholder="Click & Scan Mini QR to update" autofocus>'.
    //                             '<input type="hidden" name="shelf_number" value="'.$a.'">'.
    //                             '<input type="hidden" name="action" value="submitminiqr">'.
    //                             '</form>';
    //                     }

?>
<!-- Side widgets-->
<div class="col-lg-4">
    <!-- Scan widget-->
    <div class="card mb-4">
        <div class="card-header bg-success text-light">
            <div class="row g-3">
                <div class="col-8">
                    <i class="bi bi-check-circle-fill"></i> Payment has been made
                </div>
                <div class="col-4 text-end">
                    <form action="" method="post">
                    <input type="hidden" name="shelf_number" value="<?php echo $shelf_number; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm" name="action" value="cancelpay" >Pay Again</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-4 text-center">
                    <img src="./assets/exminiqr.png">
                    <h6>Shelf no. <span class="badge bg-warning text-dark"><?php echo $shelf_number; ?></span></h6>
                </div>
                <div class="col-8">
                    <?php
                        if (!empty($bankid) && !empty($transref))
                        {
                            $sql = "SELECT * FROM banklist WHERE banklist_id = '$bankid'";
                            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                            $row = mysqli_fetch_array($result);
                            $banklist_enname = $row['banklist_enname'];
                            echo '<p><b>'.$banklist_enname.'</b></p>'.
                                '<p>Transaction Ref.<br><b>'.$transref.'</b></p>';
                            
                            echo '<form action="" method="post">'.
                                '<input type="hidden" name="shelf_number" value="'.$shelf_number.'">'.
                                '<button type="submit" class="btn btn-outline-secondary btn-sm" name="action" value="skipminiqr" >Remove data</button>'.
                                '</form><br>';
                        }
                        else
                        {
                            echo 'This transaction has a status of Pay without adding a Mini QR code. If you have not paid for this transaction, please click "Pay Again".';
                        }
                    ?>
                </div>
                <div class="col-12">

                </div>
            </div>
        </div>
    </div>
</div>
