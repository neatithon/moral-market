<?php
  if (isset($_POST["action"]))
  {
    if ($_POST["action"]=="addproduct")
    {
      $upc = trim($_POST["upc"]);
      $qty = trim($_POST["qty"]);
      $sql = "SELECT * FROM product_info WHERE product_seller_keyid = '$session_seller_keyid' and product_upc = '$upc'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        $row = mysqli_fetch_array($result);
        $product_keyid = $row["product_keyid"];
        $sql = "SELECT * FROM product_shelf as ps , shelf_info as si
          WHERE ps.product_keyid = '$product_keyid' and si.shelf_keyid = ps.shelf_keyid and si.shelf_branch_keyid = '$shelf_branch_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          jsalert("มีสินค้า UPC: $upc บนชั้นวางนี้หรือสาขานี้แล้ว");
        }
        else
        {
          $sql = "SELECT * FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $row = mysqli_fetch_array($result);
          if($row['shelf_promptpay_keyid']!=0)
          {
            $sql = "INSERT INTO product_shelf (product_keyid,	shelf_keyid, product_qty) VALUES ($product_keyid, $shelf_keyid, $qty)";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            jsalert("วางสินค้า UPC: $upc บนชั้นวางนี้สำเร็จ");
          }
          else jsalert("ต้องผูกบัญชี QR Code Promptpay ก่อนวางสินค้า"); 
        }
      }
      else jsalert("ไม่มีสินค้า UPC: $upc ในคลังของท่าน");
    }

    if ($_POST["action"]=="savelinenotifytoken")
    {
      $linenotifytoken = trim($_POST["linenotifytoken"]);
      $linenotifymessage = $timenow->format(DateTime::RFC3339).
        "\nตั้งค่าการแจ้งเตือนชั้นวางสำเร็จ".
        "\nBranch ID: ".$shelf_branch_keyid.
        "\nShelf No.: ".$shelf_number.

        "\n\nBy Seller";
      list($linenotifyStatusReturn, $linenotifyMessageReturn) = linenotify($linenotifytoken,$linenotifymessage);
      if($linenotifyStatusReturn == 200)
      {
        $sql = "UPDATE shelf_info SET shelf_linenotifytoken = '$linenotifytoken' WHERE shelf_keyid = '$shelf_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $shelf_linenotifytoken = $linenotifytoken;
        jsalert("ตั้งค่าการแจ้งเตือนชั้นวางสำเร็จ");
      }
      else
      {
        jsalert("$linenotifyStatusReturn : $linenotifyMessageReturn");
      }
    }

    if ($_POST["action"]=="offlinenotifytoken")
    {
      $sql = "UPDATE shelf_info SET shelf_linenotifytoken = '' WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $shelf_linenotifytoken = '';
      jsalert("ยกเลิกการแจ้งเตือนชั้นวางสำเร็จ");
    }

    if ($_POST["action"]=="save")
    {
      $product_shelf_keyid = $_POST["product_shelf_keyid"];
      $product_qty = $_POST["product_qty"];
      $sql = "UPDATE product_shelf SET product_qty = '$product_qty' WHERE product_shelf_keyid = '$product_shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      jsalert("แก้ไขจำนวนสินค้าสำเร็จ");
    }

    if ($_POST["action"]=="delete")
    {
      $product_shelf_keyid = $_POST["product_shelf_keyid"];
      $product_qty = $_POST["product_qty"];
      if($product_qty == 0)
      {
        $sql = "DELETE FROM product_shelf WHERE product_shelf_keyid = '$product_shelf_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("นำสินค้าออกจากชั้นวางสำเร็จ");
      }
      else
      {
        jsalert("ต้องไม่มีสินค้าชิ้นนี้บนชั้นวางจึงจะสามารถนำสินค้าออกได้");
      }
    }

    if ($_POST["action"]=="savepp")
    {
      $shelf_promptpay_keyid = $_POST["promptpay_keyid"];
      $sql = "UPDATE shelf_info SET shelf_promptpay_keyid = '$shelf_promptpay_keyid' WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      jsalert("บันทึกการเปลี่ยนแปลงบัญชี QR Code Promptpay ชั้นวางนี้สำเร็จ");
    }

    if ($_POST["action"]=="unlinkpp")
    {
      $sql = "SELECT * FROM product_shelf WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        jsalert("ต้องไม่มีสินค้าบนชั้นวางก่อนยกเลิกผูก QR Code Promptpay");
      }
      else
      {
        $sql = "UPDATE shelf_info SET shelf_promptpay_keyid = '0' WHERE shelf_keyid = '$shelf_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("ยกเลิกผูกบัญชี QR Code Promptpay ชั้นวางนี้สำเร็จ");
      }
    }
  }
?>
<div>
  <br>
  <div class="row">
    <?php
      $sql = "SELECT * FROM branch_info WHERE branch_keyid = '$shelf_branch_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      echo '<div class="col">';
      echo '<h4>สาขา : (#BR'.$row['branch_keyid'].') '.$row['branch_name'].'</h4>';
      echo '<h4>หมายเลขชั้นวาง : '.$shelf_number.'</h4>';
      echo '</div>';
      $sql = "SELECT * FROM shelf_info as s , promptpay_info as p
        WHERE shelf_keyid = '$shelf_keyid' and s.shelf_promptpay_keyid = p.promptpay_keyid and p.promptpay_alias != ''";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      while($row = mysqli_fetch_array($result))
      {
        echo '<div class="col">';
        echo '<img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data='.$row['promptpay_code'].crc6304($row['promptpay_code']).'">';
        echo ' #PP'.$row['promptpay_keyid'].' : '.$row['promptpay_alias'];
        echo '</div>';
      }
    ?>
  </div>

  <!-- เลือกบัญชี Promptpay -->
  <div>
    <div class="row">
      <div class="col">
        <form action="" method="post" class="form-inline">
          <select style="width: 70%" class="custom-select" name="promptpay_keyid" required>
            <option selected disabled hidden>เลือกบัญชี Promptpay</option>
            <?php
              $sql = "SELECT * FROM promptpay_info as p , shelf_info as s
                WHERE s.shelf_keyid = '$shelf_keyid' and p.promptpay_seller_keyid = '$session_seller_keyid' and p.promptpay_alias != ''";
              $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
              while($row = mysqli_fetch_array($result))
              {
                echo '<option value="'.$row["promptpay_keyid"].'">#PP'.$row["promptpay_keyid"].' : '.$row["promptpay_alias"].'</option>';
              }
            ?>
          </select>
          <input type="hidden" name="page" value="shelf">
          <input type="hidden" name="shelf_keyid" value="<?php echo $shelf_keyid; ?>">
          <button type="submit" class="btn btn-primary" name="action" value="savepp" ><span data-feather="save"></span></button>
          <button type="submit" class="btn btn-warning" name="action" value="unlinkpp" ><span data-feather="trash-2"></span></button>
        </form>
      </div>
    </div>
  </div>
  
  <div>
    <div class="row">
      <div class="col">
        <form action="" method="post" class="form-inline">
          <label for="upc">วางสินค้า : </label>
          <input style="width: 50%"type="text" class="form-control" name="upc" id="upc" placeholder="Universal Product Code" required>
          <input style="width: 20%"type="number" class="form-control" name="qty" id="qty" placeholder="จำนวน" min=0 required>
          <input type="hidden" name="page" value="shelf">
          <input type="hidden" name="shelf_keyid" value="<?php echo $shelf_keyid; ?>">
          <button type="submit" class="btn btn-primary" name="action" value="addproduct" ><span data-feather="plus"></span></button>
        </form>
      </div>
      
    </div>
  </div>

  <div>
    <div class="row">
      <div class="col">
        <form action="" method="post" class="form-inline">
          <label for="linenotifytoken">LINE Notify Token : </label>
          <input style="width: 60%" type="text" class="form-control" name="linenotifytoken" id="linenotifytoken" placeholder="LINE Notify Token" value="<?php echo $shelf_linenotifytoken; ?>">
          <input type="hidden" name="page" value="shelf">
          <input type="hidden" name="shelf_keyid" value="<?php echo $shelf_keyid; ?>">
          <button type="submit" class="btn btn-primary" name="action" value="savelinenotifytoken" ><span data-feather="bell"></span></button>
          <button type="submit" class="btn btn-warning" name="action" value="offlinenotifytoken" ><span data-feather="bell-off"></span></button>
        </form>
      </div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>UPC</th>
          <th>ชื่อสินค้า</th>
          <th>รายละเอียดสินค้า</th>
          <th>ราคา</th>
          <th>ในคลัง</th>
          <th style="width: 8%">ชั้นวาง</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM product_info as i, product_shelf as s
          WHERE i.product_keyid = s.product_keyid and product_seller_keyid = '$session_seller_keyid' and shelf_keyid = '$shelf_keyid'
          order by product_upc";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            echo '<form class="form-group" action="" method="post"><tr>';
            echo "<td>".$row['product_upc']."</td>";
            echo "<td>".$row['product_name']."</td>";
            echo "<td>".$row['product_detail']."</td>";
            echo "<td>".$row['product_price']."</td>";
            echo "<td>".$row['product_inventory']."</td>";
            echo "<td>";?><input type="number" min="0" class="form-control" id="product_qty" name="product_qty" value="<?php echo $row['product_qty'];?>" required></td>
            <td>
              <input type="hidden" id="product_shelf_keyid" name="product_shelf_keyid" value="<?php echo $row['product_shelf_keyid'];?>">
              <input type="hidden" name="page" value="shelf">
              <input type="hidden" name="shelf_keyid" value="<?php echo $shelf_keyid; ?>">
              <button type="submit" name="action" value="save" class="btn btn-primary"><span data-feather="save"></span></button>
              <button type="submit" name="action" value="delete" class="btn btn-danger"><span data-feather="trash-2"></span></button></form>
            </td>
            <?php
            echo "</tr>";
            $i+=1;
          }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="7" >ทั้งหมด <?php echo $i;?> ID</th>
        </tr>
      </tfoot>
    </table>
    <br>
  </div>
</div>
