<?php
if(isset($_POST["action"]))
{
  if($_POST["action"]=="save")
  {
    $branch_keyid = $_POST["branch_keyid"];
    $branch_name = trim($_POST["branch_name"]);
    $branch_detail = trim($_POST["branch_detail"]);
    $branch_keylock = trim($_POST["branch_keylock"]);
    $sql = "SELECT * FROM branch_info WHERE branch_keyid != '$branch_keyid' and (branch_name = '$branch_name' or branch_keylock = '$branch_keylock')";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
    if(!mysqli_num_rows($result))
    {
      $sql = "UPDATE branch_info SET branch_name = '$branch_name', branch_detail = '$branch_detail', branch_keylock = '$branch_keylock' WHERE branch_keyid = '$branch_keyid'";
      mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
    else
    {
      jsalert("ชื่อหรือคีย์ซ้ำ!");
    }
  }
}
?>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">สาขาทั้งหมด</h1>
  </div>

  <a href="?page=addbranch"><button type="button" class="btn btn-success">เพิ่มสาขา</button></a><br><br>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>ID</th>
          <th>ชื่อสาขา</th>
          <th>รายละเอียด</th>
          <th>Keylock</th>
          <th>ทั้งหมด</th>
          <th>ที่ว่าง</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM branch_info WHERE branch_name != '' ORDER BY 	branch_keyid ASC";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            echo '<form class="form-group" action="" method="post"><tr>';
            echo "<td>".$row['branch_keyid']."</td>";
            echo "<td>";?><input type="text" class="form-control" id="branch_name" name="branch_name" value="<?php echo $row['branch_name'];?>" required><?php echo "</td>";
            echo "<td>"?><textarea class="form-control" name="branch_detail" id="branch_detail" rows="1"><?php echo $row['branch_detail'];?></textarea><?php echo "</td>";
            echo "<td>";?><input type="text" class="form-control" id="branch_keylock" name="branch_keylock" value="<?php echo $row['branch_keylock'];?>" required><?php echo "</td>";
            $branch_keyid = $row['branch_keyid'];
            $sql2 = "SELECT COUNT(shelf_number) FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid'";
            $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
            $row2 = mysqli_fetch_array($result2);
            $sql3 = "SELECT COUNT(shelf_number) FROM shelf_info WHERE shelf_branch_keyid = '$branch_keyid' and shelf_seller_keyid = 0";
            $result3 = mysqli_query($connect, $sql3) or die(mysqli_error($connect));
            $row3 = mysqli_fetch_array($result3);
            echo "<td>".$row2['COUNT(shelf_number)']."</td>";
            echo "<td>".$row3['COUNT(shelf_number)']."</td>";
            ?>
            <td>
              <input type="hidden" id="branch_keyid" name="branch_keyid" value="<?php echo $row['branch_keyid'];?>">
              <button type="submit" name="action" value="save" class="btn btn-primary"><span data-feather="save"></span></button></form>
              <a href="?page=editbranch&branch_keyid=<?php echo $branch_keyid;?>"><button class="btn btn-info"><span data-feather="edit"></span></button></a>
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
  </div>
</main>
