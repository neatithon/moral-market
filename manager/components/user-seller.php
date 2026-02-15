<?php
if(!empty($_POST["spyseller"]))
{
  $_SESSION['seller_keyid'] = $_POST["spyseller"];
  $target = "'../seller', '_blank'";
  echo '<body onload="window.open('.$target.');">';
}
?>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ผู้ขายทั้งหมด</h1>
  </div>

  <a href="?page=addseller"><button type="button" class="btn btn-success">เพิ่มผู้ขาย</button></a><br><br>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>User ID</th>
          <th>ชื่อร้าน</th>
          <th>ชื่อ - นามสกุล</th>
          <th>เบอร์โทร</th>
          <th>วันเวลาที่ลงทะเบียน</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM user_seller WHERE seller_id != '' and seller_active = 1 ORDER BY seller_keyid DESC";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            echo '<form class="form-group" action="" method="post"><tr>';
            echo "<td>".$row['seller_id']."</td>";
            echo "<td>".$row['seller_shopname']."</td>";
            echo "<td>".$row['seller_firstname']." ".$row['seller_lastname']."</td>";
            echo "<td>".$row['seller_tel']."</td>";
            echo "<td>".$row['seller_inserttimestamp']."</td>";
            echo "</form>";
            ?>
            <td>
              <a href="?page=editseller&seller_keyid=<?php echo $row['seller_keyid'];?>"><button class="btn btn-info"><span data-feather="edit"></span></button></a>
            </td>
            <?php
            echo "</tr>";
            $i+=1;
          }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="6" >ทั้งหมด <?php echo $i;?> ID</th>
        </tr>
      </tfoot>
    </table>
  </div>
</main>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h4">ที่ถูกปิดบัญชี</h1>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>User ID</th>
          <th>ชื่อร้าน</th>
          <th>ชื่อ - นามสกุล</th>
          <th>เบอร์โทร</th>
          <th>ถูกแก้ไขล่าสุดเมื่อ</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM user_seller WHERE seller_active = 0 ORDER BY seller_updatetimestamp DESC";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            echo '<tr>';
            echo "<td>".$row['seller_id']."</td>";
            echo "<td>".$row['seller_shopname']."</td>";
            echo "<td>".$row['seller_firstname']." ".$row['seller_lastname']."</td>";
            echo "<td>".$row['seller_tel']."</td>";
            echo "<td>".$row['seller_updatetimestamp']."</td>";
            echo "</tr>";
            $i+=1;
          }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="5" >ทั้งหมด <?php echo $i;?> ID</th>
        </tr>
      </tfoot>
    </table>
  </div>
</main>
