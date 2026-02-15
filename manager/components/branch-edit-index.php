<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">จัดการชั้นวาง</h1>
    
  </div>

  <div class="dropdown">
    <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-expanded="false">
      เลือกสาขา
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
      <?php
        $sql = "SELECT * FROM branch_info WHERE branch_name != '' ORDER BY 	branch_keyid ASC";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        while($row = mysqli_fetch_array($result))
          {
            echo '<a class="dropdown-item" href="?page=editbranch&branch_keyid='.$row['branch_keyid'].'">'.$row['branch_keyid'].' : '.$row['branch_name'].'</a>';
          }
      ?>
    </div>
  </div>

  <?php
    if(isset($_GET["branch_keyid"]) || isset($_POST["branch_keyid"]))
    {
      if(isset($_POST["branch_keyid"]))
      {
        $_GET["branch_keyid"] = $_POST["branch_keyid"];
      }
      $branch_keyid = $_GET["branch_keyid"];
      require_once "branch-edit-allshelf.php";
    }
  ?>
</main>
