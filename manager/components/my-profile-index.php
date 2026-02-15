<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ข้อมูลส่วนตัว</h1>
  </div>
  <?php
    $manager_keyid = $session_manager_keyid;

    if(isset($_POST["action"]))
    {
      if($_POST["action"]=="save")
      {
        $userid = trim($_POST["userid"]);
        $fname = trim($_POST["fname"]);
        $lname = trim($_POST["lname"]);
        $birthday = trim($_POST["birthday"]);
        $tel = trim($_POST["tel"]);
        $linenotifytoken = trim($_POST["linenotifytoken"]);
        $sql = "SELECT * FROM user_manager WHERE manager_keyid != '$manager_keyid' and manager_id = '$userid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          $alert = '<div class="alert alert-warning w-100" role="alert">User ID นี้มีผู้ใช้งานแล้ว!</div>';
        }
        else
        {
          $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nแก้ไขข้อมูลผู้จัดการสำเร็จ".
            "\nID: ".$userid.
            "\nชื่อ: ".$fname." ".$lname.
            "\nโทร. ".$tel.
            "\nวันเกิด: ".$birthday.
            "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
          list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
          if($linenotifyResStatus == 200)
          {
            $sql = "UPDATE user_manager SET manager_id='$userid', manager_firstname='$fname', manager_lastname ='$lname', manager_birthday ='$birthday', manager_tel ='$tel', manager_linenotifytoken ='$linenotifytoken'
            WHERE manager_keyid = '$manager_keyid'";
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
      $sql = "SELECT * FROM user_manager WHERE manager_keyid = '$manager_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      $userid = $row['manager_id'];
      $fname = $row['manager_firstname'];
      $lname = $row['manager_lastname'];
      $birthday = $row['manager_birthday'];
      $tel = $row['manager_tel'];
      $linenotifytoken = $row['manager_linenotifytoken'];
    }
    

    

  ?>

  <div>
    <div><?php if(isset($alert)) echo $alert ;?></div>
    <form action="" method="post">
      <div class="form-group">
        <label for="userid">User ID</label>
        <input type="text" class="form-control w-50" id="userid" name="userid" value="<?php echo $userid;?>" required>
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
            <label for="birthday">วันเกิด</label>
            <input type="date" class="form-control" id="birthday" name="birthday" value="<?php echo $birthday;?>" required>
          </div>
          <div class="col">
            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" id="tel" name="tel" value="<?php echo $tel;?>" required>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="linenotifytoken">LINE Notify Token (<a href="https://notify-bot.line.me/th/" target="_blank">ออก Access Token</a>)</label>
        <input type="text" class="form-control" id="linenotifytoken" name="linenotifytoken" value="<?php echo $linenotifytoken;?>" required>
      </div>
      <button type="submit" name="action" value="save" class="btn btn-primary">แก้ไขข้อมูล</button>
    </form>
  </div>
</main>
