<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">จัดการชั้นวาง</h1>
  </div>

  <div>
    <?php
      $shelf_keyid = $_GET["shelf_keyid"];
      $sql = "SELECT * FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      $shelf_branch_keyid = $row['shelf_branch_keyid'];
      $shelf_number = $row['shelf_number'];
      $shelf_seller_keyid = $row['shelf_seller_keyid'];
      $shelf_memo = $row['shelf_memo'];
      $shelf_updatetimestamp = $row['shelf_updatetimestamp'];

      $sql = "SELECT * FROM branch_info WHERE branch_keyid = '$shelf_branch_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      $branch_name = $row['branch_name'];
      $branch_detail = $row['branch_detail'];
      
      echo '<h4>สาขา ('.$shelf_branch_keyid.') '.$branch_name.'</h4>';
      echo '<h4>ชั้นวางหมายเลข '.$shelf_number.'</h4>';
      if($shelf_seller_keyid > 0)
      {
        $sql = "SELECT * FROM user_seller WHERE seller_keyid = '$shelf_seller_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $row = mysqli_fetch_array($result);
        $seller_id = $row['seller_id'];
        $seller_shopname = $row['seller_shopname'];
        $seller_firstname = $row['seller_firstname'];
        $seller_lastname = $row['seller_lastname'];
        $seller_gender = $row['seller_gender'];
        $seller_birthday = $row['seller_birthday'];
        $seller_address = $row['seller_address'];
        $seller_tel = $row['seller_tel'];
        
        echo "ชื่อร้านค้า : ".$seller_shopname."<br>";
        echo "ข้อมูลผู้ขาย : ".$seller_id." ".$seller_firstname." ".$seller_lastname." โทร.".$seller_tel."<br>";
        echo "วันเกิด : ".$seller_birthday." | เพศ : ".$seller_gender." | ที่อยู่ : ".$seller_address."<br>";
        echo "แก้ไขล่าสุดเมื่อ : ".$shelf_updatetimestamp."<br><br>";
        require_once "branch-shelf-manage.php";
      }
      else
      {
        require_once "branch-shelf-form.php";
      }
    ?>
    
  </div>

  <div>
    <?php
      if(isset($_POST["branch_name"]) && isset($_POST["branch_detail"]) && isset($_POST["num_shelf"]))
      {
        $branch_name = $_POST["branch_name"];
        $branch_detail = $_POST["branch_detail"];
        $num_shelf = $_POST["num_shelf"];

        $sql = "SELECT * FROM branch_info WHERE branch_name = '$branch_name'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          echo '<br><div class="alert alert-warning w-50" role="alert">ชื่อสาขาซ้ำ กรุณาใช้ชื่ออื่น!</div>';
        }
        else
        {
          $sql = "INSERT INTO branch_info (branch_name, branch_detail)
          VALUES ('$branch_name', '$branch_detail')";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=1;
          $sql = "SELECT * FROM branch_info WHERE branch_name = '$branch_name'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $row = mysqli_fetch_array($result);
          $branch_keyid = $row['branch_keyid'];
          while($i <= $num_shelf)
          {
            $sql = "INSERT INTO shelf_info (shelf_branch_keyid, shelf_number)
            VALUES ('$branch_keyid', '$i')";
            $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
            $i++;
          }
          echo "<script> window.location='?page=branch'; </script>";
        }
      }						
    ?>
  </div>
</main>
