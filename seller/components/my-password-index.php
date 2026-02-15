<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เปลี่ยนรหัสผ่าน</h1>
  </div>
  <?php
    $seller_keyid = $session_seller_keyid;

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
          
          $sql = "SELECT * FROM user_seller WHERE seller_keyid = '$seller_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $row = mysqli_fetch_array($result);
          $pw = $row["seller_pin"];
          $seller_id = $row["seller_id"];
          $seller_firstname = $row["seller_firstname"];
          $seller_lastname = $row["seller_lastname"];
          $linenotifytoken = $row["seller_linenotifytoken"];

          if($pw == $oldpw)
          {
            $pw = md5(md5($newpw1));

            $sql = "UPDATE user_seller SET seller_pin = '$pw'
            WHERE seller_keyid = '$seller_keyid'";
            mysqli_query($connect, $sql) or die(mysqli_error($connect));

            $alert = '<div class="alert alert-success w-100" role="alert">เปลี่ยนรหัสผ่านสำเร็จ!</div>';

            $linenotifymessage = $timenow->format(DateTime::RFC3339).
              "\nเปลี่ยนรหัสผ่านสำเร็จ".
              "\nID: ".$seller_id.
              "\nชื่อ: ".$seller_firstname." ".$seller_lastname.
              "\n\nBy Seller ".$session_seller_keyid." ".$session_fname;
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
