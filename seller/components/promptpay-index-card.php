<div class="col mb-4">
  <div class="card h-100">
    <a target="_blank" href="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo $promptpay_code.crc6304($promptpay_code); ?>">
      <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo $promptpay_code.crc6304($promptpay_code); ?>" class="card-img-top">
    </a>
    <div class="card-body">
      <h4 class="card-title"><?php echo "#PP".$promptpay_keyid." : ".$promptpay_alias ;?></h4>
      <?php
      $sqlpp = "SELECT * FROM promptpay_txn WHERE promptpay_txn_promptpay_keyid = '$promptpay_keyid' ORDER BY promptpay_txn_timestamp DESC";
      $resultpp = mysqli_query($connect, $sqlpp) or die(mysqli_error($connect));
      $rowpp = mysqli_fetch_array($resultpp);
      $balance = 0;
      if(!empty($rowpp['promptpay_txn_balance'])) $balance = $rowpp['promptpay_txn_balance'];
      ?>

      <h5 class="card-text">
        <span class="badge badge-success"><?php echo number_format($balance, 2)." ฿"; ?></span>
      </h5>

      <?php
      $sqlshelf = "SELECT * FROM shelf_info WHERE shelf_promptpay_keyid = '$promptpay_keyid' ORDER BY shelf_branch_keyid, shelf_number";
      $resultshelf = mysqli_query($connect, $sqlshelf) or die(mysqli_error($connect));
      while($rowshelf = mysqli_fetch_array($resultshelf))
      {
        $branch_keyid = $rowshelf['shelf_branch_keyid'];
        $sqlbranch = "SELECT * FROM branch_info WHERE branch_keyid = $branch_keyid";
        $resultbranch = mysqli_query($connect, $sqlbranch) or die(mysqli_error($connect));
        $rowbranch = mysqli_fetch_array($resultbranch);
        echo '<h6><a href="?page=shelf&shelf_keyid='.$rowshelf['shelf_keyid'].'" class="badge badge-secondary">ชั้นวางที่ '.$rowshelf['shelf_number'].' | สาขา(#BR'.$rowshelf['shelf_branch_keyid'].') '.$rowbranch['branch_name'].'</a></h6>';
      }
      ?>
    </div>
    <div class="card-footer">
      <form action="" method="post">
        <input type="text" class="form-control" id="promptpay_alias" name="promptpay_alias" placeholder="แก้ไขชื่อเรียกบัญชี"><br>
        <input type="hidden" id="promptpay_keyid" name="promptpay_keyid" value="<?php echo $promptpay_keyid;?>">
        <button type="submit" name="action" value="save" class="btn btn-primary"><span data-feather="save"></span></button>
        <button type="submit" name="action" value="delete" class="btn btn-danger"><span data-feather="trash-2"></span></button>
        <button type="submit" name="action" value="reset" class="btn btn-warning"><span data-feather="dollar-sign"></span><span data-feather="rotate-cw"></span></button>
      </form>
    </div>
  </div>
</div>
