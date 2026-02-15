  <?php
    if(isset($_POST["userid"]))
    {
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
    else
    {
      $userid = "";
      $fname = "";
      $lname = "";
      $birthday = "";
      $tel = "";
      $shopname = "";
      $gender = "";
      $address = "";
      $linenotifytoken = "";
    }
  ?>
<!-- Page content-->
<div class="container">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-secondary text-light text-center">
                    <h5><i class="bi bi-info-circle"></i> รายละเอียด<br></h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <p>เชื่อมต่อกับ LINE Notify เพื่อรับการแจ้งเตือน
                                <br><a href="https://notify-bot.line.me/th/" target="_blank">ออก Access Token ที่นี่</a> (เดสก์ท็อปเท่านั้น)
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header bg-secondary text-light text-center">
                    <h5>ขั้นตอนการสมัคร</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <img src="./assets/sellerapplyprocess.jpg" alt="" class="card-img-top">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-secondary text-light text-center">
                    <h5><i class="bi bi-pencil"></i> สมัครเป็นร้านค้าตลาดนัดคุณธรรม<br></h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <form class="row g-3" action="" method="post">
                                <div id="alert"></div>
                                <div class="col-md-6">
                                    <label for="userid">User ID</label>
                                    <input type="text" class="form-control" id="userid" name="userid" value="<?php echo $userid;?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lname">ชื่อร้าน</label>
                                    <input type="text" class="form-control" id="shopname" name="shopname" value="<?php echo $shopname;?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="fname">ชื่อ</label>
                                    <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $fname;?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lname">นามสกุล</label>
                                    <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $lname;?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="gender">เพศ</label>
                                        <select class="form-control" id="gender" name="gender" required>
                                        <option value="<?php echo $gender;?>" selected hidden><?php echo $gender;?></option>
                                        <option value="M">ชาย</option>
                                        <option value="F">หญิง</option>
                                        </select>
                                    </div>
                                <div class="col-md-3">
                                    <label for="birthday">วันเกิด</label>
                                    <input type="date" class="form-control" id="birthday" name="birthday" value="<?php echo $birthday;?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tel">เบอร์โทรศัพท์</label>
                                    <input type="text" class="form-control" id="tel" name="tel" value="<?php echo $tel;?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="address">ที่อยู่ / ช่องทางติดต่ออื่นๆ (LINE, Facebook)</label>
                                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo $address;?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label for="linenotifytoken">LINE Notify Token</label>
                                    <input type="text" class="form-control" id="linenotifytoken" name="linenotifytoken" value="<?php echo $linenotifytoken;?>" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">สมัคร</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



  

  <div>
    <?php
      if(isset($_POST["userid"]) && isset($_POST["fname"]) && isset($_POST["lname"]) && isset($_POST["birthday"]) && isset($_POST["tel"]) && isset($_POST["shopname"]) && isset($_POST["gender"]))
      {
        $sql = "SELECT * FROM user_seller WHERE seller_id = '$userid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
            $alert = '<div class="alert alert-warning w-100" role="alert">User ID "'.$_POST["userid"].'" มีผู้ใช้งานแล้ว!</div>';
        }
        else
        {
          $linenotifyResStatus = 200;
          if(!empty($linenotifytoken))
          {
            $linenotifymessage = $timenow->format(DateTime::RFC3339).
              "\nสมัครเป็นร้านค้าตลาดนัดคุณธรรมสำเร็จ".
              "\nคุณจะได้รับการตอบกลับในเร็วๆ นี้".
              "\nID: ".$userid.
              "\nชื่อร้านค้า: ".$shopname.
              "\nชื่อ: ".$fname." ".$lname.
              "\nโทร. ".$tel.
              "\nวันเกิด: ".$birthday.
              "\nเพศ: ".$gender.
              "\nที่อยู่: ".$address;
            list($linenotifyResStatus, $linenotifyResMessage) = linenotify($linenotifytoken, $linenotifymessage);
            if($linenotifyResStatus != 200)
            {
                $alert = '<div class="alert alert-warning w-100" role="alert">LINE Notify : '.$linenotifyResStatus.' '.$linenotifyResMessage.'</div>';
            }
          }
          if($linenotifyResStatus == 200)
          {
              
            $linenotifymessage = $timenow->format(DateTime::RFC3339).
            "\nมีผู้ใช้งานสมัครเป็นร้านค้าใหม่".
            "\nโปรดอย่าลืมติดต่อกลับ".
            "\nID: ".$userid.
            "\nชื่อร้านค้า: ".$shopname.
            "\nชื่อ: ".$fname." ".$lname.
            "\nโทร. ".$tel.
            "\nวันเกิด: ".$birthday.
            "\nเพศ: ".$gender.
            "\nที่อยู่: ".$address;
                $sql = "SELECT * FROM user_manager WHERE manager_linenotifytoken != ''";
              $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
              while($row = mysqli_fetch_array($result))
              {
                $manager_linenotifytoken = $row["manager_linenotifytoken"];
                  linenotify($manager_linenotifytoken, $linenotifymessage);
              }
            

            $sql = "INSERT INTO user_seller (seller_id, seller_firstname, seller_lastname, seller_birthday, seller_tel, seller_shopname, seller_gender, seller_address, seller_linenotifytoken)
            VALUES ('$userid', '$fname', '$lname', '$birthday', '$tel', '$shopname', '$gender', '$address', '$linenotifytoken')";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            echo "<script> window.location='..'; </script>";
          }
        }
      }						
    ?>
  </div>
    <script>
        document.getElementById("alert").innerHTML = '<?php echo $alert;?>';
    </script>
