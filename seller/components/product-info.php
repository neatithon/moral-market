<?php
  if (isset($_POST["action"]))
  {
    if ($_POST["action"]=="save")
    {
      $product_keyid = $_POST["product_keyid"];
      $product_upc = trim($_POST["product_upc"]);
      $product_name = trim($_POST["product_name"]);
      $product_detail = trim($_POST["product_detail"]);
      $product_price = trim($_POST["product_price"]);
      $product_inventory = trim($_POST["product_inventory"]);
      $sql = "UPDATE product_info SET product_upc = '$product_upc', product_name = '$product_name', product_detail = '$product_detail', product_price = '$product_price', product_inventory = '$product_inventory' WHERE product_keyid = '$product_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      jsalert("แก้ไขสินค้าแล้ว $product_upc : $product_name");
      echo "<script> window.location='?page=product'; </script>";
    }

    if ($_POST["action"]=="delete")
    {
      $product_keyid = $_POST["product_keyid"];
      $product_inventory = $_POST["product_inventory"];
      $product_qty = $_POST["product_qty"];
      if($product_inventory <= 0 && $product_qty <= 0)
      {
        $sql = "DELETE FROM product_shelf WHERE product_keyid = '$product_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $sql = "UPDATE product_info SET product_upc = '' WHERE product_keyid = '$product_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("ลบสินค้าสำเร็จ");
        echo "<script> window.location='?page=product'; </script>";
      }
      else
      {
        jsalert("ต้องไม่มีสินค้าชิ้นนี้ในคลังและบนชั้นวางจึงจะสามารถลบสินค้าได้");
        echo "<script> window.location='?page=product'; </script>";
      }
    }
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">สินค้าของฉัน</h1>
  </div>

  <a href="?page=addproduct"><button type="button" class="btn btn-success">เพิ่มสินค้า</button></a><br><br>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th style="width: 10%">UPC</th>
          <th>ชื่อสินค้า</th>
          <th>รายละเอียดสินค้า</th>
          <th style="width: 10%">ราคา</th>
          <th style="width: 8%">ในคลัง</th>
          <th>ชั้นวาง</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM product_info WHERE product_upc != '' and product_seller_keyid = '$session_seller_keyid' Order by product_upc";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            echo '<form class="form-group" action="" method="post"><tr>';
            echo '<td>'.$row['product_upc'].'</td>';
            ?><input type="hidden" class="form-control" id="product_upc" name="product_upc" value="<?php echo $row['product_upc'];?>" required><?php
            echo "<td>";?><input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo $row['product_name'];?>" required><?php echo "</td>";
            echo "<td>"?><textarea class="form-control" name="product_detail" id="product_detail" rows="1"><?php echo $row['product_detail'];?></textarea><?php echo "</td>";
            echo "<td>";?><input type="number" step="0.01" min="0.00" class="form-control" id="product_price" name="product_price" value="<?php echo $row['product_price'];?>" required><?php echo "</td>";
            echo "<td>";?><input type="number" min="0" class="form-control" id="product_inventory" name="product_inventory" value="<?php echo $row['product_inventory'];?>" required><?php echo "</td>";
            $product_keyid = $row['product_keyid'];
            $sql2 = "SELECT SUM(product_qty) FROM product_shelf WHERE product_keyid = '$product_keyid'";
            $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
            $row2 = mysqli_fetch_array($result2);
            echo "<td>".$row2['SUM(product_qty)']."</td>";
            ?>
            <td>
              <input type="hidden" id="product_qty" name="product_qty" value="<?php echo $row2['SUM(product_qty)'];?>">
              <input type="hidden" id="product_keyid" name="product_keyid" value="<?php echo $row['product_keyid'];?>">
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
  </div>
</main>
