<?php
  if (isset($_GET["startdate"]) && isset($_GET["enddate"]) && isset($_GET["shelf"]))
  {
    $startdate = $_GET["startdate"];
    $enddate = $_GET["enddate"];
    $shelf = $_GET["shelf"];
    $orderby = $_GET["orderby"];
  }
  else
  {
    $startdate = "";
    $enddate = "";
    $shelf = "";
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">สินค้าขายดี</h1>
  </div>

  <form class="form-inline" action="?page=transaction">
    <label class="mb-2 mr-2" for="startdate">ตั้งแต่</label>
    <input type="datetime-local" class="form-control mb-2 mr-sm-2" id="startdate" name="startdate" value="<?php echo $startdate; ?>" required>
    <label class="mb-2 mr-2" for="enddate"> ถึง</label>
    <input type="datetime-local" class="form-control mb-2 mr-sm-2" id="enddate" name="enddate" value="<?php echo $enddate; ?>" required>
    <label class="mb-2 mr-2" for="shelf"> ชั้นวาง</label>
    <select class="custom-select mb-2 mr-sm-2" id="shelf" name="shelf" required>
      <?php
        if($row['shelf_keyid']==$shelf) $selected = "selected";
        else $selected = "";
        echo '<option value="*" '.$selected.'>ทั้งหมด</option>';
        $sql = "SELECT * FROM shelf_info WHERE shelf_seller_keyid = '$session_seller_keyid' ORDER BY shelf_branch_keyid, shelf_number";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        while($row = mysqli_fetch_array($result))
          {
            $branch_keyid = $row['shelf_branch_keyid'];
            $sql2 = "SELECT * FROM branch_info WHERE branch_keyid = $branch_keyid";
            $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
            $row2 = mysqli_fetch_array($result2);
            if($row['shelf_keyid']==$shelf) $selected = "selected";
            else $selected = "";
            echo '<option value="'.$row['shelf_keyid'].'" '.$selected.'>สาขา(#BR'.$branch_keyid.') '.$row2['branch_name'].' : ชั้นวางที่ '.$row['shelf_number'].'</option>';
          }
      ?>
    </select>
    <label class="mb-2 mr-2" for="orderby"> เรียงตาม</label>
    <select class="custom-select mb-2 mr-sm-2" id="orderby" name="orderby" required>
      <?php
      if($orderby=="qty") $selected = "selected"; else $selected = "";
      echo '<option value="qty" '.$selected.'>จำนวน(ชิ้น)</option>';

      if($orderby=="amount") $selected = "selected"; else $selected = "";
      echo '<option value="amount" '.$selected.'>ยอดขาย(บาท)</option>';
      ?>
    </select>
    <button type="submit" name="page" value="bestseller" class="btn btn-primary mb-2">ค้นหา</button>
  </form>

  <?php
  if (!empty($_GET["startdate"]) && !empty($_GET["enddate"]) && !empty($_GET["shelf"]) && !empty($_GET["orderby"]))  require_once "bestseller-index-table.php";
  ?>
</main>
