<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ข้อมูลส่วนตัว</h1>
  </div>
  <?php
    $seller_keyid = $session_seller_keyid;

    if(isset($_POST["action"]))
    {
      if($_POST["action"]=="save")
      {
        $userid = trim($_POST["userid"]);
        $shopname = trim($_POST["shopname"]);
        $fname = trim($_POST["fname"]);
        $lname = trim($_POST["lname"]);
        $gender = trim($_POST["gender"]);
        $birthday = trim($_POST["birthday"]);
        $tel = trim($_POST["tel"]);
        $address = trim($_POST["address"]);
        $linenotifytoken = trim($_POST["linenotifytoken"]);
        $sql = "SELECT * FROM user_seller WHERE seller_keyid != '$seller_keyid' and seller_id = '$userid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          $alert = '<div class="alert alert-warning w-100" role="alert">User ID นี้มีผู้ใช้งานแล้ว!</div>';
        }
        else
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
            "\n\nBy Seller ".$session_seller_keyid." ".$session_fname;
          list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
          if($linenotifyResStatus == 200)
          {
            $sql = "UPDATE user_seller SET seller_id='$userid', seller_shopname='$shopname', seller_firstname='$fname', seller_lastname ='$lname', seller_birthday ='$birthday', seller_tel ='$tel', seller_gender = '$gender', seller_address = '$address', seller_linenotifytoken ='$linenotifytoken'
            WHERE seller_keyid = '$seller_keyid'";
            mysqli_query($connect, $sql) or die(mysqli_error($connect));
            $alert = '<div class="alert alert-success w-100" role="alert">แก้ไขข้อมูลผู้ใช้งานแล้ว!</div>';
          }
          else
          {
            $alert = '<div class="alert alert-warning w-100" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
          }
        }
      }
    }
    else
    {
      $sql = "SELECT * FROM user_seller WHERE seller_keyid = '$seller_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      $userid = $row['seller_id'];
      $shopname = $row['seller_shopname'];
      $fname = $row['seller_firstname'];
      $lname = $row['seller_lastname'];
      $birthday = $row['seller_birthday'];
      $tel = $row['seller_tel'];
      $gender = $row['seller_gender'];
      $address = $row['seller_address'];
      $linenotifytoken = $row['seller_linenotifytoken'];
    }
    

    

  ?>

  <div>
    <div><?php if(isset($alert)) echo $alert ;?></div>
    <form action="" method="post">
      <div class="form-group">
        <div class="form-row">
          <div class="col">
            <label for="userid">User ID</label>
            <input type="text" class="form-control" id="userid" name="userid" value="<?php echo $userid;?>" required>
          </div>
          <div class="col">
            <label for="lname">ชื่อร้าน</label>
            <input type="text" class="form-control" id="shopname" name="shopname" value="<?php echo $shopname;?>" required>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="form-row">
          <div class="col">
            <label for="fname">ชื่อ</label>
            <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $fname;?>" required>
          </div>
          <div class="col">
            <label for="lname">นามสกุล</label>
            <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $lname;?>" required>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="form-row">
          <div class="col">
            <label for="gender">เพศ</label>
            <select class="form-control" id="gender" name="gender" required>
              <option value="<?php echo $gender;?>" selected hidden><?php echo $gender;?></option>
              <option value="M">ชาย</option>
              <option value="F">หญิง</option>
            </select>
          </div>
          <div class="col">
            <label for="birthday">วันเกิด</label>
            <input type="date" class="form-control" id="birthday" name="birthday" value="<?php echo $birthday;?>" required>
          </div>
          <div class="col-6">
            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" id="tel" name="tel" value="<?php echo $tel;?>" required>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="address">ที่อยู่ / ช่องทางติดต่ออื่นๆ (LINE, Facebook)</label>
        <textarea class="form-control" id="address" name="address" rows="2"><?php echo $address;?></textarea>
      </div>
      <div class="form-group">
        <label for="linenotifytoken">LINE Notify Token (<a href="https://notify-bot.line.me/th/" target="_blank">ออก Access Token</a>)</label>
        <input type="text" class="form-control" id="linenotifytoken" name="linenotifytoken" value="<?php echo $linenotifytoken;?>" required>
      </div>
      <button type="submit" name="action" value="save" class="btn btn-primary">แก้ไขข้อมูล</button>
    </form>
  </div>
</main>
