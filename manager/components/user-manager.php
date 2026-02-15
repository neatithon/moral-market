<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">ผู้จัดการทั้งหมด</h1>
      </div>

      <a href="?page=addmanager"><button type="button" class="btn btn-success">เพิ่มผู้จัดการ</button></a><br><br>

      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>User ID</th>
              <th>ชื่อ - นามสกุล</th>
              <th>เบอร์โทร</th>
              <th>วันเวลาที่ลงทะเบียน</th>
              <th>ปุ่ม</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT * FROM user_manager WHERE manager_id != '' and manager_active = 1 ORDER BY manager_keyid DESC";
              $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
              $i=0;
              while($row = mysqli_fetch_array($result))
              {
                echo "<tr>";
                echo "<td>".$row['manager_id']."</td>";
                echo "<td>".$row['manager_firstname']." ".$row['manager_lastname']."</td>";
                echo "<td>".$row['manager_tel']."</td>";
                echo "<td>".$row['manager_inserttimestamp']."</td>";
                ?><td><a href="?page=editmanager&manager_keyid=<?php echo $row['manager_keyid'];?>"><button class="btn btn-info"><span data-feather="edit"></span></button></a></td><?php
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

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h4">ที่ถูกปิดบัญชี</h1>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>User ID</th>
              <th>ชื่อ - นามสกุล</th>
              <th>เบอร์โทร</th>
              <th>ถูกแก้ไขล่าสุดเมื่อ</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT * FROM user_manager WHERE manager_active = 0 ORDER BY manager_updatetimestamp DESC";
              $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
              $i=0;
              while($row = mysqli_fetch_array($result))
              {
                echo "<tr>";
                echo "<td>".$row['manager_id']."</td>";
                echo "<td>".$row['manager_firstname']." ".$row['manager_lastname']."</td>";
                echo "<td>".$row['manager_tel']."</td>";
                echo "<td>".$row['manager_updatetimestamp']."</td>";
                echo "</tr>";
                $i+=1;
              }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" >ทั้งหมด <?php echo $i;?> ID</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </main>
