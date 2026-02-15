<div class="table-responsive">
  <table class="table table-striped table-sm">
    <thead>
      <tr>
        <th>ลำดับ</th>
        <th>UPC</th>
        <th>ชื่อสินค้า</th>
        <th class="text-right">จำนวน</th>
        <th class="text-right">ยอดขาย</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $startdate = $_GET["startdate"];
        $enddate = $_GET["enddate"];
        $shelf = $_GET["shelf"];
        $orderby = $_GET["orderby"];
        if($shelf=="*") $shelfcondition = "receipt_shelf_keyid";
        else $shelfcondition = $shelf;
        $sql = "SELECT *, SUM(receipt_product_qty) as qty, SUM(receipt_product_qty*receipt_product_price) as amount FROM receipt WHERE receipt_seller_keyid = '$session_seller_keyid' AND receipt_shelf_keyid = $shelfcondition AND receipt_inserttimestamp BETWEEN '$startdate' AND '$enddate'
          GROUP BY receipt_product_upc ORDER BY $orderby DESC, receipt_product_upc";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $i=0;
        while($row = mysqli_fetch_array($result))
        {
          $i+=1;
          echo '<tr>';
          echo '<td>'.$i.'</td>';
          echo '<td>'.$row['receipt_product_upc'].'</td>';
          echo '<td>'.$row['receipt_product_name'].'</td>';
          echo '<td class="text-right">'.$row['qty'].'</td>';
          echo '<td class="text-right">'.number_format($row['amount'],2).'</td>';
          echo "</tr>";
          
        }
      ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="5" >ทั้งหมด <?php echo $i;?> รายการ</th>
      </tr>
    </tfoot>
  </table>
</div>
