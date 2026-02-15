<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เพิ่มสาขา</h1>
  </div>
  <div>
    <form action="" method="post">
      <div class="form-group">
        <label for="branch_name">ชื่อสาขา</label>
        <input type="text" class="form-control" id="branch_name" name="branch_name" required>
      </div>
      <div class="form-group">
        <label for="branch_detail">รายละเอียด</label>
        <textarea class="form-control" id="branch_detail" name="branch_detail" rows="2" required></textarea>
      </div>
      <div class="form-group">
        <label for="num_shelf">จำนวนชั้นวาง</label>
        <input type="number" class="form-control" id="num_shelf" name="num_shelf" min="1" required>
      </div>
      <button type="submit" class="btn btn-primary">เพิ่มสาขา</button>
    </form>
  </div>

  <div>
    <?php
      if(isset($_POST["branch_name"]) && isset($_POST["branch_detail"]) && isset($_POST["num_shelf"]))
      {
        $branch_name = trim($_POST["branch_name"]);
        $branch_detail = trim($_POST["branch_detail"]);
        $num_shelf = trim($_POST["num_shelf"]);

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
