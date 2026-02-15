<div>
  <form action="" method="post">
    <div class="form-group">
      <label for="seller_id">User ID ผู้ขาย :</label>
      <input type="text" class="form-control" id="seller_id" name="seller_id" list="sellerlist">
      <datalist id="sellerlist">
        <?php
          $sql = "SELECT * FROM user_seller WHERE seller_id != '' and seller_active != 0 ORDER BY seller_id";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          while($row = mysqli_fetch_array($result))
          {
            echo '<option value="'.$row['seller_id'].'">'.$row['seller_firstname'].' '.$row['seller_lastname'].'</option>';
          }
        ?>
      </datalist>
    </div>
    <div class="form-group">
      <label for="shelf_memo">บันทึกข้อความ</label>
      <input type="text" class="form-control" id="shelf_memo" name="shelf_memo">
    </div>
    <button type="submit" name="action" value="submit" class="btn btn-primary">ตกลง</button>
    <button type="submit" name="action" value="deleteshelf" class="btn btn-danger btn-sm">ลบชั้นวาง</button>
    <a class="btn btn-info btn-sm" href="?page=editbranch&branch_keyid=<?php echo $shelf_branch_keyid; ?>" role="button">กลับ</a>
  </form>
</div>
<?php
  if(isset($_POST["seller_id"]) && isset($_POST["action"]) && $_POST["action"] == "submit")
  {
    $seller_id = trim($_POST["seller_id"]);
    $shelf_memo = trim($_POST["shelf_memo"]);
    $sql = "SELECT * FROM user_seller WHERE seller_id = '$seller_id' and seller_active != 0";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    if (mysqli_num_rows($result) && !empty($seller_id))
    {
      $row = mysqli_fetch_array($result);
      $shelf_seller_keyid = $row['seller_keyid'];
      $sql = "UPDATE shelf_info SET shelf_seller_keyid = '$shelf_seller_keyid', shelf_memo = '$shelf_memo' WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      echo "<script> window.location='?page=editshelf&shelf_keyid=".$shelf_keyid."'; </script>";
    }
    else
    {
      echo '<br><div class="alert alert-warning w-50" role="alert">ไม่มี User ID นี้อยู่ในระบบ!</div>';
    }
  }
  if(isset($_POST["action"]) && $_POST["action"] == "deleteshelf")
  {
    echo '<br><div class="alert alert-danger w-50" role="alert">ต้องการลบชั้นวางหมายเลขนี้ใช่หรือไม่? <form action="" method="post"><button type="submit" name="action" value="harddeleteshelf" class="btn btn-danger btn-sm">ใช่ ฉันต้องการลบชั้นวางนี้</button></form></div>';
  }
  if(isset($_POST["action"]) && $_POST["action"] == "harddeleteshelf")
  {
    $sql = "DELETE FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    echo "<script> window.location='?page=editbranch&branch_keyid=".$shelf_branch_keyid."'; </script>";
  }

?>
