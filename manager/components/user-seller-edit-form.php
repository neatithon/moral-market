<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">แก้ไขข้อมูลผู้ขาย</h1>
  </div>
  <?php
    $action = '';

    if(isset($_POST["userid"]) && isset($_POST["action"]) && $_POST["action"] < 3)
    {
      $seller_keyid = $_GET["seller_keyid"];
      $userid = trim($_POST["userid"]);
      $fname = trim($_POST["fname"]);
      $lname = trim($_POST["lname"]);
      $birthday = trim($_POST["birthday"]);
      $tel = trim($_POST["tel"]);
      $shopname = trim($_POST["shopname"]);
      $gender = trim($_POST["gender"]);
      $address = trim($_POST["address"]);
      $linenotifytoken = trim($_POST["linenotifytoken"]);
    }
    else if(isset($_GET["seller_keyid"]))
    {
      $seller_keyid = $_GET["seller_keyid"];
      $sql = "SELECT * FROM user_seller WHERE seller_keyid = '$seller_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        $row = mysqli_fetch_array($result);
        $userid = $row['seller_id'];
        $fname = $row['seller_firstname'];
        $lname = $row['seller_lastname'];
        $birthday = $row['seller_birthday'];
        $tel = $row['seller_tel'];
        $shopname = $row['seller_shopname'];
        $gender = $row['seller_gender'];
        $address = $row['seller_address'];
        $linenotifytoken = $row['seller_linenotifytoken'];
        if (isset($_POST["action"]) && $_POST["action"] == 3)
        {
          $action = 3;
        }
      }
      else gotosellerpage();
    }
    else gotosellerpage();
    function gotosellerpage() {echo "<script> window.location='?page=seller'; </script>";}
  ?>

  <div>
    <form action="" method="post">
      <div class="form-group">
        <div class="form-row">
          <div class="col">
            <label for="userid">User ID</label>
            <input type="text" class="form-control" id="userid" name="userid" value="<?php if($action!=3) echo $userid;?>" required>
          </div>
          <div class="col">
            <label for="lname">ชื่อร้าน</label>
            <input type="text" class="form-control" id="shopname" name="shopname" value="<?php if($action!=3) echo $shopname;?>" required>
          </div>
        </div>
        <div class="form-row">
          <div class="col">
            <label for="fname">ชื่อ</label>
            <input type="text" class="form-control" id="fname" name="fname" value="<?php if($action!=3) echo $fname;?>" required>
          </div>
          <div class="col">
            <label for="lname">นามสกุล</label>
            <input type="text" class="form-control" id="lname" name="lname" value="<?php if($action!=3) echo $lname;?>" required>
          </div>
        </div>
        <div class="form-row">
          <div class="col">
            <label for="gender">เพศ</label>
            <select class="form-control" id="gender" name="gender" required>
              <option value="<?php if($action!=3) echo $gender;?>" selected hidden><?php if($action!=3) echo $gender;?></option>
              <option value="M">ชาย</option>
              <option value="F">หญิง</option>
            </select>
          </div>
          <div class="col">
            <label for="birthday">วันเกิด</label>
            <input type="date" class="form-control" id="birthday" name="birthday" value="<?php if($action!=3) echo $birthday;?>" required>
          </div>
          <div class="col-6">
            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" id="tel" name="tel" value="<?php if($action!=3) echo $tel;?>" required>
          </div>
        </div>
        <label for="address">ที่อยู่</label>
        <textarea class="form-control" id="address" name="address" rows="2"><?php if($action!=3) echo $address;?></textarea>
      </div>
      <div class="form-group">
        <label for="linenotifytoken">LINE Notify Token</label>
        <input type="text" class="form-control" id="linenotifytoken" name="linenotifytoken" value="<?php if($action!=3) echo $linenotifytoken;?>">
      </div>
      <button type="submit" name="action" value="0" class="btn btn-primary btn-lg">แก้ไขผู้ใช้</button>
      <button type="submit" name="action" value="1" class="btn btn-warning btn-sm">รีเซ็ต PIN</button>
      <button type="submit" name="action" value="2" class="btn btn-danger btn-sm">ปิดบัญชีผู้ใช้</button>
    </form>
  </div>

  <div>
    <?php
      $linenotifyResStatus = 200;

      if(isset($_POST["userid"]) && isset($_POST["fname"]) && isset($_POST["lname"]) && isset($_POST["birthday"]) && isset($_POST["tel"]) && isset($_POST["shopname"]) && isset($_POST["gender"]) && $_POST["action"] == 0)
      {
        $sql = "SELECT * FROM user_seller WHERE seller_keyid != '$seller_keyid' and seller_id = '$userid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          echo '<br><div class="alert alert-warning w-50" role="alert">User ID นี้มีผู้ใช้งานแล้ว!</div>';
        }
        else
        {
          if(!empty($linenotifytoken))
          {
            $linenotifymessage = $timenow->format(DateTime::RFC3339).
              "\nแก้ไขข้อมูลผู้ขายสำเร็จ".
              "\nID: ".$userid.
              "\nชื่อร้านค้า: ".$shopname.
              "\nชื่อ: ".$fname." ".$lname.
              "\nโทร. ".$tel.
              "\nวันเกิด: ".$birthday.
              "\nเพศ: ".$gender.
              "\nที่อยู่: ".$address.
              "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
            list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
            if($linenotifyResStatus != 200)
            {
              echo '<br><div class="alert alert-warning w-50" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
            }
          }
          if($linenotifyResStatus == 200)
          {
            $sql = "UPDATE user_seller SET seller_id='$userid', seller_firstname='$fname', seller_lastname ='$lname', seller_birthday ='$birthday', seller_tel ='$tel', seller_shopname ='$shopname', seller_gender ='$gender', seller_address ='$address', seller_linenotifytoken ='$linenotifytoken'
            WHERE seller_keyid = '$seller_keyid'";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            echo '<br><div class="alert alert-success w-50" role="alert">แก้ไขข้อมูลผู้ใช้งานแล้ว! <a href="?page=seller">กลับ</a></div>';
          }
        }
      }
      if(isset($_POST["action"]) && $_POST["action"] == 1)
      {
        if(!empty($linenotifytoken))
        {
          $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nรีเซ็ต PIN ผู้ขายแล้ว".
            "\nID: ".$userid.
            "\nชื่อร้านค้า: ".$shopname.
            "\nชื่อ: ".$fname." ".$lname.
            "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
          list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
          if($linenotifyResStatus != 200)
          {
            echo '<br><div class="alert alert-warning w-50" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
          }
        }
        if($linenotifyResStatus == 200)
        {
          $sql = "UPDATE user_seller SET seller_pin='' WHERE seller_keyid = '$seller_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          echo '<br><div class="alert alert-success w-50" role="alert">รีเซ็ต PIN ผู้ใช้งานแล้ว! <a href="?page=seller">กลับ</a></div>';
        }
      }
      if(isset($_POST["action"]) && $_POST["action"] == 2)
      {
        $sql = "SELECT * FROM product_info WHERE product_seller_keyid = '$seller_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $sql2 = "SELECT * FROM shelf_info WHERE shelf_seller_keyid = '$seller_keyid'";
        $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
        if(mysqli_num_rows($result) || mysqli_num_rows($result2))
        {
          echo '<br><div class="alert alert-danger w-50" role="alert">ต้องไม่มีสินค้าและชั้นวางที่ผูกกับผู้ใช้นี้ก่อนปิดบัญชีผู้ใช้งาน!</div>';
        }
        else
        {
          echo '<br><div class="alert alert-danger w-50" role="alert">ต้องการปิดบัญชีผู้ใช้งานใช่หรือไม่?
            <form action="" method="post">
            <button type="submit" name="action" value="3" class="btn btn-danger btn-sm">ใช่ ฉันต้องการปิดบัญชีผู้ใช้นี้</button>
            </form></div>';
        }
      }
      if(isset($_POST["action"]) && $_POST["action"] == 3)
      {
        if(!empty($linenotifytoken))
        {
          $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nปิดบัญชีผู้ขายแล้ว".
            "\nID: ".$userid.
            "\nชื่อร้านค้า: ".$shopname.
            "\nชื่อ: ".$fname." ".$lname.
            "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
          list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
          if($linenotifyResStatus != 200)
          {
            echo '<br><div class="alert alert-warning w-50" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
          }
        }
        if($linenotifyResStatus == 200)
        {
          $sql = "UPDATE user_seller SET seller_active = 0 WHERE seller_keyid = '$seller_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          echo '<br><div class="alert alert-success w-50" role="alert">ปิดบัญชีผู้ใช้งานแล้ว! <a href="?page=seller">กลับ</a></div>';
          gotosellerpage();
        }
      }
    ?>
  </div>
</main>
