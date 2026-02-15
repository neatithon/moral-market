<?php
  if(isset($_POST["shelf_memo"]))
  {
    $shelf_memo = $_POST["shelf_memo"];
  }
  
?>
<div>
  <form action="" method="post">
    <div class="form-group">
      <label for="shelf_memo">บันทึกข้อความ</label>
      <input type="text" class="form-control" id="shelf_memo" name="shelf_memo" value="<?php echo $shelf_memo;?>">
    </div>
    <button type="submit" name="action" value="submit" class="btn btn-primary">ตกลง</button>
    <button type="submit" name="action" value="remove" class="btn btn-danger btn-sm">เอาผู้ใช้ออก</button>
    <a class="btn btn-info btn-sm" href="?page=editbranch&branch_keyid=<?php echo $shelf_branch_keyid; ?>" role="button">กลับ</a>
  </form>
</div>
<?php
  if(isset($_POST["shelf_memo"]) && isset($_POST["action"]) && $_POST["action"] == "submit")
  {
    $shelf_memo = trim($_POST["shelf_memo"]);
    $sql = "UPDATE shelf_info SET shelf_memo = '$shelf_memo' WHERE shelf_keyid = '$shelf_keyid'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    echo '<br><div class="alert alert-success w-50" role="alert">บันทึกข้อมูลสำเร็จแล้ว!</div>';
  }
  if(isset($_POST["action"]) && $_POST["action"] == "remove")
  {
    $sql = "SELECT * FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    $row = mysqli_fetch_array($result);
    $shelf_promptpay_keyid = $row['shelf_promptpay_keyid'];
    if($shelf_promptpay_keyid)
    {
      echo '<br><div class="alert alert-danger w-50" role="alert">ต้องยกเลิกผูกพร้อมเพย์กับชั้นวางนี้ก่อน!</div>';
    }
    else
    {
      echo '<br><div class="alert alert-danger w-50" role="alert">ต้องการเอาผู้ใช้งานออกจากชั้นวางใช่หรือไม่? <form action="" method="post"><button type="submit" name="action" value="hardremove" class="btn btn-danger btn-sm">ใช่ ฉันต้องการเอาออก</button></form></div>';
    }
  }
  if(isset($_POST["action"]) && $_POST["action"] == "hardremove")
  {
    $sql = "UPDATE shelf_info SET shelf_seller_keyid = 0, shelf_memo = '', shelf_linenotifytoken = '' WHERE shelf_keyid = '$shelf_keyid'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    echo "<script> window.location='?page=editshelf&shelf_keyid=".$shelf_keyid."'; </script>";
  }
?>
