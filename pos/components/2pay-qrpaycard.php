<?php
    $resultshelfinfo = mysqli_query($connect, $sqlshelfinfo) or die(mysqli_error($connect));
    $row = mysqli_fetch_array($resultshelfinfo);
    $shelfcart_promptpay_code = $row['shelfcart_promptpay_code'];

    $amount = number_format($sumtotal,2,".","");
    $amountlength = strlen($amount);
    $pptag54 = "54".sprintf('%02d', $amountlength).$amount ;
    $ppcode = $shelfcart_promptpay_code.$pptag54 ;

?>
<!-- Side widgets-->
<div class="col-lg-4">
    <!-- Scan widget-->
    <div class="card mb-4">
        <!-- <div class="card-header">Scan
        </div> -->
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 text-center">
                    <img src="./assets/PromptPay-logo.png">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $ppcode.crc6304($ppcode); ?>">
                    <h5>Shelf number <span class="badge bg-warning text-dark"><?php echo $shelf_number ?></span></h5>
                    <h4><span class="badge bg-dark">฿ <?php echo number_format($sumtotal,2) ?></span></h4>
                </div>
                <div class="col-4">
                    <img src="./assets/exminiqr.png">
                </div>
                <div class="col-8">
                    <form action="" method="post">
                    <label for="miniqr" class="form-label">After completing the payment, Please scan the mini qr at the QR code scanner.</label>
                    <input type="text" class="form-control" id="miniqr" name="miniqr" placeholder="Scan Mini QR Code" autofocus>
                    <input type="hidden" name="shelf_number" value="<?php echo $shelf_number; ?>">
                    <input type="hidden" name="action" value="submitminiqr">
                    </form>
                </div>
                <div class="col-12 text-end">
                    <form action="" method="post">
                    Don't have a mini QR? 
                    <input type="hidden" name="shelf_number" value="<?php echo $shelf_number; ?>">
                    <button type="submit" class="btn btn-outline-secondary btn-sm" name="action" value="skipminiqr" >Skip</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
