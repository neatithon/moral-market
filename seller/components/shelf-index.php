<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">สินค้าบนชั้นวาง</h1>
    
  </div>

  <div class="dropdown">
    <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-expanded="false">
      เลือกชั้นวาง
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
      <?php
        $sql = "SELECT * FROM shelf_info WHERE shelf_seller_keyid = '$session_seller_keyid' ORDER BY shelf_branch_keyid, shelf_number";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        while($row = mysqli_fetch_array($result))
          {
            $branch_keyid = $row['shelf_branch_keyid'];
            $sql2 = "SELECT * FROM branch_info WHERE branch_keyid = $branch_keyid";
            $result2 = mysqli_query($connect, $sql2) or die(mysqli_error($connect));
            $row2 = mysqli_fetch_array($result2);
            echo '<a class="dropdown-item" href="?page=shelf&shelf_keyid='.$row['shelf_keyid'].'">สาขา(#BR'.$branch_keyid.') '.$row2['branch_name'].' : ชั้นวางที่ '.$row['shelf_number'].'</a>';
          }
      ?>
    </div>
  </div>

  <?php
    if(isset($_GET["shelf_keyid"]) || isset($_POST["shelf_keyid"]))
    {
      if(isset($_POST["shelf_keyid"]))
      {
        $_GET["shelf_keyid"] = $_POST["shelf_keyid"];
      }
      $shelf_keyid = $_GET["shelf_keyid"];
      $sql = "SELECT * FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      $row = mysqli_fetch_array($result);
      if($session_seller_keyid == $row['shelf_seller_keyid'])
      {
        $shelf_branch_keyid = $row["shelf_branch_keyid"];
        $shelf_number = $row["shelf_number"];
        $shelf_linenotifytoken = $row["shelf_linenotifytoken"];
        require_once "shelf-edit.php";
      }
      else
      {
        echo "<script> window.location='?page=shelf'; </script>";
      }
    }
  ?>
</main>
