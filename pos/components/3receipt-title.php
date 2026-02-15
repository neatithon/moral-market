<?php
$resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
?>
<div class="col-lg-6">
    <div class="card mb-4">
        <div class="card-header bg-success text-light">
            <h4><i class="bi bi-receipt"></i> Receipt ref. <b><?php echo $receiptref; ?></b></h4>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-5 text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=https://<?php echo $_SERVER['HTTP_HOST'].'/'.$dirapp ; ?>public/receipt.php?ref=<?php echo $receiptref ;?>">
                </div>
                <div class="col-7">
                    <?php
                        $numshelf = mysqli_num_rows($resultreceiptshelf);
                        $rowreceiptshelf = mysqli_fetch_array($resultreceiptshelf);
                        $branch_keyid = $rowreceiptshelf['receipt_branch_keyid'];

                        $sqlbranch = "SELECT * FROM branch_info WHERE branch_keyid = '$branch_keyid'";
                        $resultbranch = mysqli_query($connect, $sqlbranch) or die(mysqli_error($connect));
                        $rowbranch = mysqli_fetch_array($resultbranch);
                        $branch_name = $rowbranch['branch_name'];
                        
                    ?>
                    <h5><?php echo $rowreceiptshelf['receipt_inserttimestamp'];?></h5>
                    <h5>Branch <b><?php echo $branch_keyid." : ".$branch_name?></b></h5>
                    <h5><i class="bi bi-shop"></i><b> <?php echo $numshelf;?></b> shop </h5>
                    <h5><i class="bi bi-bag"></i><b id="qty"> 0</b> pcs. </h5>
                    <h5><i class="bi bi-credit-card"></i><b id="amount"> ฿0.00</b></h5>
                </div>
                <div class="col-12 text-center">
                    Please take a photo of this QR code to keep as an online receipt.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 text-center">
                    <h1>Thank You.</h1>
                    <p>Please help answer the questionnaire about this program by scanning the QR code below.</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://www.google.com">
                    <br><br><button type="button" class="btn btn-outline-primary btn-sm" onClick="window.location='clear.php';">Go to homepage</button>
                </div>
            </div>
        </div>
    </div>
</div>
