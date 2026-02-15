<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">แก้ไขข้อมูลผู้จัดการ</h1>
  </div>
  <?php
    $action = '';

    if(isset($_POST["userid"]) && isset($_POST["action"]) && $_POST["action"] < 3)
    {
      $manager_keyid = $_GET["manager_keyid"];
      $userid = trim($_POST["userid"]);
      $fname = trim($_POST["fname"]);
      $lname = trim($_POST["lname"]);
      $birthday = trim($_POST["birthday"]);
      $tel = trim($_POST["tel"]);
      $linenotifytoken = trim($_POST["linenotifytoken"]);
    }
    else if(isset($_GET["manager_keyid"]))
    {
      $manager_keyid = $_GET["manager_keyid"];
      $sql = "SELECT * FROM user_manager WHERE manager_keyid = '$manager_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        $row = mysqli_fetch_array($result);
        $userid = $row['manager_id'];
        $fname = $row['manager_firstname'];
        $lname = $row['manager_lastname'];
        $birthday = $row['manager_birthday'];
        $tel = $row['manager_tel'];
        $linenotifytoken = $row['manager_linenotifytoken'];
        if (isset($_POST["action"]) && $_POST["action"] == 3)
        {
          $action = 3;
        }
      }
      else gotomanagerpage();
    }
    else gotomanagerpage();
    function gotomanagerpage() {echo "<script> window.location='?page=manager'; </script>";}
  ?>

  <div>
    <form action="" method="post">
      <div class="form-group">
        <label for="userid">User ID</label>
        <input type="text" class="form-control w-50" id="userid" name="userid" value="<?php if($action!=3) echo $userid;?>" required>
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
            <label for="birthday">วันเกิด</label>
            <input type="date" class="form-control" id="birthday" name="birthday" value="<?php if($action!=3) echo $birthday;?>" required>
          </div>
          <div class="col">
            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" id="tel" name="tel" value="<?php if($action!=3) echo $tel;?>" required>
          </div>
        </div>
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
      
      if(isset($_POST["userid"]) && isset($_POST["fname"]) && isset($_POST["lname"]) && isset($_POST["birthday"]) && isset($_POST["tel"]) && $_POST["action"] == 0)
      {
        $sql = "SELECT * FROM user_manager WHERE manager_keyid != '$manager_keyid' and manager_id = '$userid'";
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
              "\nแก้ไขข้อมูลผู้จัดการสำเร็จ".
              "\nID: ".$userid.
              "\nชื่อ: ".$fname." ".$lname.
              "\nโทร. ".$tel.
              "\nวันเกิด: ".$birthday.
              "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
            list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
            if($linenotifyResStatus != 200)
            {
              echo '<br><div class="alert alert-warning w-50" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
            }
          }
          if($linenotifyResStatus == 200)
          {
            $sql = "UPDATE user_manager SET manager_id='$userid', manager_firstname='$fname', manager_lastname ='$lname', manager_birthday ='$birthday', manager_tel ='$tel', manager_linenotifytoken ='$linenotifytoken'
            WHERE manager_keyid = '$manager_keyid'";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            echo '<br><div class="alert alert-success w-50" role="alert">แก้ไขข้อมูลผู้ใช้งานแล้ว! <a href="?page=manager">กลับ</a></div>';
          }
        }
      }
      if(isset($_POST["action"]) && $_POST["action"] == 1)
      {
        if(!empty($linenotifytoken))
        {
          $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nรีเซ็ต PIN ผู้จัดการแล้ว".
            "\nID: ".$userid.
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
          $sql = "UPDATE user_manager SET manager_pin='' WHERE manager_keyid = '$manager_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          echo '<br><div class="alert alert-success w-50" role="alert">รีเซ็ต PIN ผู้ใช้งานแล้ว! <a href="?page=manager">กลับ</a></div>';
        }
      }
      if(isset($_POST["action"]) && $_POST["action"] == 2)
      {
        if($manager_keyid == $session_manager_keyid)
        echo '<br><div class="alert alert-danger w-50" role="alert">ไม่สามารถปิดบัญชีผู้ใช้นี้ได้</div>';
        else
        echo '<br><div class="alert alert-danger w-50" role="alert">ต้องการปิดบัญชีผู้ใช้งานใช่หรือไม่?
          <form action="" method="post">
          <button type="submit" name="action" value="3" class="btn btn-danger btn-sm">ใช่ ฉันต้องการปิดบัญชีผู้ใช้นี้</button>
          </form></div>';
      }
      if(isset($_POST["action"]) && $_POST["action"] == 3)
      {
        if(!empty($linenotifytoken))
        {
          $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nปิดบัญชีผู้จัดการแล้ว".
            "\nID: ".$userid.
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
          $sql = "UPDATE user_manager SET manager_active = 0 WHERE manager_keyid = '$manager_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          echo '<br><div class="alert alert-success w-50" role="alert">ปิดบัญชีผู้ใช้งานแล้ว! <a href="?page=manager">กลับ</a></div>';
          gotomanagerpage();
        }
      }
    ?>
  </div>
</main>
