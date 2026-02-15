<div class="table-responsive">
  <table class="table table-striped table-sm">
    <thead>
      <tr>
        <th>วันที่</th>
        <th>Receipt Ref.</th>
        <th class="text-center" colspan="2">จำนวนสินค้า</th>
        <th class="text-center">ยอดสุทธิ</th>
        <th>ธนาคารผู้โอน</th>
        <th>Transaction Ref.</th>
        <th>Mini QR</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $startdate = $_GET["startdate"];
        $enddate = $_GET["enddate"];
        $shelf = $_GET["shelf"];
        $sql = "SELECT * FROM receipt WHERE receipt_seller_keyid = '$session_seller_keyid' AND receipt_shelf_keyid = '$shelf' AND receipt_inserttimestamp BETWEEN '$startdate' AND '$enddate' Group by receipt_ref Order by receipt_inserttimestamp";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $i=0;
        while($row = mysqli_fetch_array($result))
        {
          echo '<tr>';
          echo '<td>'.$row['receipt_inserttimestamp'].'</td>';
          echo '<td><a href="https://'.$_SERVER['HTTP_HOST'].'/'.$dirapp.'public/receipt.php?ref='.$row['receipt_ref'].'&shelf='.$row['receipt_shelf_keyid'].'" target="_blank">'.$row['receipt_ref'].'</a></td>';

          $receipt_ref = $row['receipt_ref'];
          $sqlqty = "SELECT COUNT(receipt_product_upc), SUM(receipt_product_qty), SUM(receipt_product_qty*receipt_product_price) FROM receipt WHERE receipt_ref = '$receipt_ref' AND receipt_shelf_keyid = '$shelf'";
          $resultqty = mysqli_query($connect, $sqlqty) or die(mysqli_error($connect));
          $rowqty = mysqli_fetch_array($resultqty);

          echo '<td class="text-right">'.$rowqty['COUNT(receipt_product_upc)'].' UPC </td>';
          echo '<td class="text-right">'.$rowqty['SUM(receipt_product_qty)'].' pcs.</td>';
          echo '<td class="text-right">'.number_format($rowqty['SUM(receipt_product_qty*receipt_product_price)'],2).'</td>';

          if(!empty($row['receipt_miniqrbankid']))
          {
            $receipt_miniqrbankid = $row['receipt_miniqrbankid'];
            $sqlbanklist = "SELECT * FROM banklist WHERE banklist_id = '$receipt_miniqrbankid'";
            $resultbanklist = mysqli_query($connect, $sqlbanklist) or die(mysqli_error($connect));
            $rowbanklist = mysqli_fetch_array($resultbanklist);
            $banklist_thname = $rowbanklist['banklist_thname'];
          }
          else $banklist_thname = "";

          
          
          echo '<td>'.$banklist_thname.'</td>';
          echo '<td>'.$row['receipt_miniqrtransref'].'</td>';
          ?>
          <td>
            <?php
            if(!empty($row['receipt_miniqr']))
            {
              echo '<a class="btn btn-primary" href="https://api.qrserver.com/v1/create-qr-code/?data='.$row['receipt_miniqr'].'" role="button" target="_blank"><i class="bi bi-qr-code"></i></a>';
            }
            ?>
          </td>
          <?php
          echo "</tr>";
          $i+=1;
        }
      ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="8" >ทั้งหมด <?php echo $i;?> รายการ</th>
      </tr>
    </tfoot>
  </table>
</div>
