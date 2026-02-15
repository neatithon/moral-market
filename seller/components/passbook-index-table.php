<div class="table-responsive">
  <table class="table table-striped table-sm">
    <thead>
      <tr>
        <th class="text-center">วันที่</th>
        <th class="text-center">รายการ</th>
        <th class="text-right">จำนวนเงิน</th>
        <th class="text-right">ยอดคงเหลือ</th>
        <th class="text-center" colspan="2">หมายเหตุ</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $startdate = $_GET["startdate"];
        $enddate = $_GET["enddate"];
        $ppid = $_GET["ppid"];
        $sql = "SELECT * FROM promptpay_txn WHERE promptpay_txn_promptpay_keyid = '$ppid' AND promptpay_txn_timestamp BETWEEN '$startdate' AND '$enddate' Order by promptpay_txn_timestamp";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $i=0;
        while($row = mysqli_fetch_array($result))
        {
          echo '<form class="form-group" action="" method="post"><tr>';
          echo '<td>'.$row['promptpay_txn_timestamp'].'</td>';
          echo '<td class="text-center">'.$row['promptpay_txn_detail'].'</td>';
          echo '<td class="text-right">'.number_format($row['promptpay_txn_amount'],2).'</td>';
          echo '<td class="text-right">'.number_format($row['promptpay_txn_balance'],2).'</td>';
          echo "<td>";?>
          <input type="text" class="form-control" id="memo" name="memo" value="<?php echo $row['promptpay_txn_memo'];?>">
          <input type="hidden" name="promptpay_txn_keyid" value="<?php echo $row['promptpay_txn_keyid'];?>">
          <td><button type="submit" name="action" value="savememo" class="btn btn-primary"><span data-feather="save"></span></button></td>
          <?php echo "</td>";
          echo "</tr></form>";
          $i+=1;
        }
      ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="6" >ทั้งหมด <?php echo $i;?> รายการ</th>
      </tr>
    </tfoot>
  </table>
</div>
