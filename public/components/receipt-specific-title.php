<?php
$resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
?>
<div class="col-lg-12">
    <div class="card mb-4">
        <div class="card-header bg-success text-light text-center">
            <h4><i class="bi bi-receipt"></i> Reference<br><b><?php echo $receiptref; ?></b></h4>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 text-center">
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
                    <h5><i class="bi bi-shop"></i><b> <?php echo $numshelf;?></b> shop 
                    <i class="bi bi-bag"></i><b id="qty"> 0</b> pcs. 
                    <i class="bi bi-credit-card"></i><b id="amount"> ฿0.00</b></h5>
                    <h6>(Have filter conditions.)</h6>
                </div>
            </div>
        </div>
    </div>
</div>
