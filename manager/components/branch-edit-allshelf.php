<?php
  if (isset($_POST["action"]))
  {
    if ($_POST["action"]=="addbulkshelf")
    {
      $quantityofshelf = $_POST["quantityofshelf"];
      $sql = "SELECT MAX(shelf_number) FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      $shelfmaxnumber = $row['MAX(shelf_number)'];
      $i = 1;
      while($i <= $quantityofshelf)
      {
        $shelfmaxnumber ++;
        $sql = "INSERT INTO shelf_info (shelf_number,shelf_branch_keyid) VALUES ($shelfmaxnumber, $branch_keyid)";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        $i++;
      }
      jsalert("เพิ่มชั้นวาง $quantityofshelf ล็อคแล้ว");
    }
    if ($_POST["action"]=="addoneshelf")
    {
      $numberofshelf = $_POST["numberofshelf"];
      $sql = "SELECT * FROM shelf_info WHERE shelf_number = '$numberofshelf' and shelf_branch_keyid = '$branch_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        jsalert("มีชั้นวางหมายเลข $numberofshelf แล้ว ไม่สามารถเพิ่มได้อีก");
      }
      else
      {
        $sql = "INSERT INTO shelf_info (shelf_number,shelf_branch_keyid) VALUES ($numberofshelf, $branch_keyid)";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("เพิ่มชั้นวางหมายเลข $numberofshelf แล้ว");
      }
    }
    if ($_POST["action"]=="deleteavailableshelf")
    {
      $sql = "DELETE FROM shelf_info WHERE shelf_seller_keyid = 0 and shelf_branch_keyid = '$branch_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      jsalert("ลบชั้นวางที่ว่างอยู่ทั้งหมดแล้ว");
    }
  }
?>
<div>
  <br>
  <?php
    $sql = "SELECT * FROM branch_info WHERE branch_keyid = '$branch_keyid'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    while($row = mysqli_fetch_array($result))
    {
      echo '<h4>ID : '.$row['branch_keyid'].'</h4>';
      echo '<h4>ชื่อสาขา : '.$row['branch_name'].'</h4>';
    }

    $sqlshelfall = "SELECT COUNT(shelf_number) FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid'";
    $resultshelfall = mysqli_query($connect, $sqlshelfall) or die(mysqli_error($connect));
    $rowshelfall = mysqli_fetch_array($resultshelfall);
    $sqlshelfavailable = "SELECT COUNT(shelf_number) FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid' and shelf_seller_keyid = 0";
    $resultshelfavailable = mysqli_query($connect, $sqlshelfavailable) or die(mysqli_error($connect));
    $rowshelfavailable = mysqli_fetch_array($resultshelfavailable);
    $countshelfall = $rowshelfall['COUNT(shelf_number)'];
    $countshelfavailable = $rowshelfavailable['COUNT(shelf_number)'];
    $countshelfunavailable = $countshelfall - $countshelfavailable;

  ?>
  <h5><span class="badge badge-dark">ชั้นวางทั้งหมด <?php echo $countshelfall;?></span> <span class="badge badge-info">ใช้งาน <?php echo $countshelfunavailable;?></span> <span class="badge badge-success">ว่าง <?php echo $countshelfavailable;?></span></h5>
  
  <div>
    <div class="row">
      <div class="col">
        <form action="" method="post" class="form-inline">
          <label for="quantityofshelf">เพิ่มชั้นวางอีกจำนวน : </label>
          <input type="number" class="form-control" name="quantityofshelf" id="quantityofshelf" placeholder="ระบุจำนวน" min=1 required>
          <input type="hidden" name="page" value="editbranch">
          <input type="hidden" name="branch_keyid" value="<?php echo $branch_keyid; ?>">
          <button type="submit" class="btn btn-primary" name="action" value="addbulkshelf" ><span data-feather="plus"></span></button>
        </form>
      </div>
      <div class="col">
        <form action="" method="post" class="form-inline">
          <label for="numberofshelf">เพิ่มชั้นวางหมายเลข : </label>
          <input type="number" class="form-control" name="numberofshelf" id="numberofshelf" placeholder="ระบุหมายเลข" min=1 required>
          <input type="hidden" name="page" value="editbranch">
          <input type="hidden" name="branch_keyid" value="<?php echo $branch_keyid; ?>">
          <button type="submit" class="btn btn-primary" name="action" value="addoneshelf" ><span data-feather="plus"></span></button>
        </form>
      </div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>No.</th>
          <th>ชื่อร้านค้า</th>
          <th>ชื่อผู้ขาย</th>
          <th>เบอร์โทรศัพท์</th>
          <th>บันทึก</th>
          <th>แก้ไขล่าสุด</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid' ORDER BY shelf_number ASC";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            if($row['shelf_seller_keyid'] > 0)
            {
              echo '<tr>';
              echo '<td><h5><span class="badge badge-dark">'.$row['shelf_number'].'</span></h5></td>';
              $shelf_seller_keyid = $row['shelf_seller_keyid'];
              $sql2 = "SELECT * FROM user_seller WHERE seller_keyid = $shelf_seller_keyid";
              $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
              $row2 = mysqli_fetch_array($result2);
              echo "<td>".$row2['seller_shopname']."</td>";
              echo "<td>".$row2['seller_firstname']." ".$row2['seller_lastname']."</td>";
              echo "<td>".$row2['seller_tel']."</td>";
              echo "<td>".$row['shelf_memo']."</td>";
              echo "<td>".$row['shelf_updatetimestamp']."</td>";
            }
            else
            {
              echo '<tr class="table-success">';
              echo '<td><h5><span class="badge badge-dark">'.$row['shelf_number'].'</span></h5></td>';
              echo '<td colspan="5"></td>';
            }
            ?>
            <td>
              <a href="?page=editshelf&shelf_keyid=<?php echo $row['shelf_keyid'];?>"><button class="btn btn-info"><span data-feather="edit"></span></button></a>
            </td>
            <?php
            echo "</tr>";
            $i+=1;
          }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="7" >ทั้งหมด <?php echo $i;?> ID</th>
        </tr>
      </tfoot>
    </table>
    <form action="" method="post">
      <input type="hidden" name="page" value="editbranch">
      <input type="hidden" name="branch_keyid" value="<?php echo $branch_keyid; ?>">
      <button type="submit" class="btn btn-warning" name="action" value="deleteavailableshelf" >ลบชั้นวางที่ว่างอยู่ทั้งหมด</button>
      <button type="submit" class="btn btn-danger btn-sm" name="action" value="deletebranch" >ลบสาขานี้</button>
    </form>
    <?php
      if (isset($_POST["action"]))
      {
        if ($_POST["action"] == "deletebranch")
        {
          $sql = "SELECT * FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          if (mysqli_num_rows($result))
          {
            jsalert("ไม่สามารถลบสาขานี้ได้เนื่องจากมีชั้นวางอยู่ กรุณาลบชั้นวางทั้งหมดก่อนลบสาขา");
          }
          else
          {
            echo '<br><div class="alert alert-danger w-50" role="alert">
              ต้องการลบสาขานี้ใช่หรือไม่?
              <form action="" method="post">
              <input type="hidden" name="page" value="editbranch">
              <input type="hidden" name="branch_keyid" value="'.$branch_keyid.'">
              <button type="submit" name="action" value="harddeletebranch" class="btn btn-danger btn-sm">
              ใช่ ฉันต้องการลบสาขานี้
              </button>
              </form>
              </div>';
          }
        }
        if ($_POST["action"] == "harddeletebranch")
        {
          $sql = "UPDATE branch_info SET branch_name = '', branch_keylock = '' WHERE branch_keyid = '$branch_keyid'";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          jsalert("ลบสาขาแล้ว");
          echo "<script> window.location='?page=editbranch'; </script>";
        }
      }
    ?>
    <br>
  </div>
</div>
