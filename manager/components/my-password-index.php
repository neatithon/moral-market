<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เปลี่ยนรหัสผ่าน</h1>
  </div>
  <?php
    $manager_keyid = $session_manager_keyid;

    if(isset($_POST["action"]))
    {
      if($_POST["action"]=="save")
      {
        $oldpw = trim($_POST["oldpw"]);
        $newpw1 = trim($_POST["newpw1"]);
        $newpw2 = trim($_POST["newpw2"]);
        if($newpw1 === $newpw2)
        {
          $oldpw = md5(md5($oldpw));
          
          $sql = "SELECT * FROM user_manager WHERE manager_keyid = '$manager_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $row = mysqli_fetch_array($result);
          $pw = $row["manager_pin"];
          $manager_id = $row["manager_id"];
          $manager_firstname = $row["manager_firstname"];
          $manager_lastname = $row["manager_lastname"];
          $linenotifytoken = $row["manager_linenotifytoken"];

          if($pw == $oldpw)
          {
            $pw = md5(md5($newpw1));

            $sql = "UPDATE user_manager SET manager_pin = '$pw'
            WHERE manager_keyid = '$manager_keyid'";
            mysqli_query($connect, $sql) or die(mysqli_error($connect));

            $alert = '<div class="alert alert-success w-100" role="alert">เปลี่ยนรหัสผ่านสำเร็จ!</div>';

            $linenotifymessage = $timenow->format(DateTime::RFC3339).
              "\nเปลี่ยนรหัสผ่านสำเร็จ".
              "\nID: ".$manager_id.
              "\nชื่อ: ".$manager_firstname." ".$manager_lastname.
              "\n\nBy Manager ".$session_manager_keyid." ".$session_fname;
            linenotify($linenotifytoken, $linenotifymessage);
          }
          else
          {
            $alert = '<div class="alert alert-warning w-100" role="alert">รหัสผ่านเดิมไม่ถูกต้อง!</div>';
          }
        }
        else
        {
          $alert = '<div class="alert alert-warning w-100" role="alert">รหัสผ่านใหม่ไม่ตรงกัน!</div>';
        }
      }
    }

  ?>

  <div>
    <div><?php if(isset($alert)) echo $alert ;?></div>
    <form action="" method="post">
      <div class="form-group">
        <label for="oldpw">รหัสผ่านเดิม</label>
        <input type="password" class="form-control w-100" id="oldpw" name="oldpw" required>
      </div>
      <div class="form-group">
        <label for="newpw1">รหัสผ่านใหม่</label>
        <input type="password" class="form-control" id="newpw1" name="newpw1" required>
      </div>
      <div class="form-group">
        <label for="lname2">รหัสผ่านใหม่อีกครั้ง</label>
        <input type="password" class="form-control" id="newpw2" name="newpw2" required>
      </div>
      <button type="submit" name="action" value="save" class="btn btn-primary">เปลี่ยนรหัสผ่าน</button>
    </form>
  </div>
</main>
