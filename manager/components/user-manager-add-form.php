<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เพิ่มผู้จัดการ</h1>
  </div>
  <?php
    if(isset($_POST["userid"]))
    {
      $userid = trim($_POST["userid"]);
      $fname = trim($_POST["fname"]);
      $lname = trim($_POST["lname"]);
      $birthday = trim($_POST["birthday"]);
      $tel = trim($_POST["tel"]);
      $linenotifytoken = trim($_POST["linenotifytoken"]);
    }
    else
    {
      $userid = "";
      $fname = "";
      $lname = "";
      $birthday = "";
      $tel = "";
      $linenotifytoken = "";
    }
  ?>

  <div>
    <form action="" method="post">
      <div class="form-group">
        <label for="userid">User ID</label>
        <input type="text" class="form-control w-50" id="userid" name="userid" value="<?php echo $userid;?>" required>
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
        <label for="linenotifytoken">LINE Notify Token</label>
        <input type="text" class="form-control" id="linenotifytoken" name="linenotifytoken" value="<?php echo $linenotifytoken;?>">
      </div>
      <button type="submit" class="btn btn-primary">เพิ่มผู้ใช้</button>
    </form>
  </div>

  <div>
    <?php
      if(isset($_POST["userid"]) && isset($_POST["fname"]) && isset($_POST["lname"]) && isset($_POST["birthday"]) && isset($_POST["tel"]))
      {
        $sql = "SELECT * FROM user_manager WHERE manager_id = '$userid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          echo '<br><div class="alert alert-warning w-50" role="alert">User ID นี้มีผู้ใช้งานแล้ว!</div>';
        }
        else
        {
          $linenotifyResStatus = 200;
          if(!empty($linenotifytoken))
          {
            $linenotifymessage = $timenow->format(DateTime::RFC3339).
              "\nเพิ่มผู้จัดการสำเร็จ".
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
            $sql = "INSERT INTO user_manager (manager_id, manager_firstname, manager_lastname, manager_birthday, manager_tel, manager_linenotifytoken, manager_active)
            VALUES ('$userid', '$fname', '$lname', '$birthday', '$tel', '$linenotifytoken', 1)";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            echo "<script> window.location='?page=manager'; </script>";
          }
        }
      }						
    ?>
  </div>
</main>
