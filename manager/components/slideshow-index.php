<?php
  if(isset($_POST["action"]))
  {
    if($_POST["action"]=="save")
    {
      $slideshowimg_keyid = $_POST["slideshowimg_keyid"];
      $src = $_POST["src"];
      $caption = $_POST["caption"];
      $sql = "UPDATE slideshowimg SET slideshowimg_src = '$src', slideshowimg_caption = '$caption' WHERE slideshowimg_keyid = '$slideshowimg_keyid'";
      mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
    if($_POST["action"]=="insert")
    {
      $src = $_POST["src"];
      $caption = $_POST["caption"];
      $sql = "INSERT INTO slideshowimg (slideshowimg_src, slideshowimg_caption)
      VALUES ('$src', '$caption');";
      mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
    if($_POST["action"]=="delete")
    {
      $slideshowimg_keyid = $_POST["slideshowimg_keyid"];
      $src = $_POST["src"];
      $caption = $_POST["caption"];
      $sql = "DELETE FROM slideshowimg WHERE slideshowimg_keyid = '$slideshowimg_keyid'";
      mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">จัดการ Slideshow</h1>
  </div>

  <div>
    <div class="row">
      <div class="col">
        <form action="" method="post" class="form-inline">
          <label for="quantityofshelf">Link : </label>
          <input type="text" class="form-control" name="src" id="src" placeholder="https://" required>
          <input type="text" class="form-control" name="caption" id="caption" placeholder="Caption text">
          <button type="submit" class="btn btn-primary" name="action" value="insert" ><span data-feather="plus"></span></button>
        </form>
      </div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>ลำดับ</th>
          <th width="50%">Horizontal Image Source (https://)</th>
          <th>Caption</th>
          <th>ปุ่ม</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM slideshowimg";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          $i=0;
          while($row = mysqli_fetch_array($result))
          {
            $i+=1;
            echo '<form class="form-group" action="" method="post"><tr>';
            echo "<td>".$i."</td>";
            echo "<td>";?><input type="text" placeholder="https://" class="form-control" id="src" name="src" value="<?php echo $row['slideshowimg_src'];?>" required><?php echo "</td>";
            echo "<td>";?><input type="text" class="form-control" id="caption" name="caption" value="<?php echo $row['slideshowimg_caption'];?>"><?php echo "</td>";
            ?>
            <td>
              <input type="hidden" id="slideshowimg_keyid" name="slideshowimg_keyid" value="<?php echo $row['slideshowimg_keyid'];?>">
              <button type="submit" name="action" value="save" class="btn btn-primary"><span data-feather="save"></span></button>
              <button type="submit" name="action" value="delete" class="btn btn-danger"><span data-feather="trash-2"></span></button></form>
            </td>
            <?php
            echo "</tr>";
          }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="4" >ทั้งหมด <?php echo $i;?> ภาพ</th>
        </tr>
      </tfoot>
    </table>
  </div>
</main>
