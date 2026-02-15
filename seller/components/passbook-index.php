<?php
  if (isset($_GET["startdate"]) && isset($_GET["enddate"]) && isset($_GET["ppid"]))
  {
    $startdate = $_GET["startdate"];
    $enddate = $_GET["enddate"];
    $ppid = $_GET["ppid"];
  }
  else
  {
    $startdate = "";
    $enddate = "";
    $ppid = "";
  }

  if (isset($_POST["action"]) && $_POST["action"] == "savememo")
  {
    $memo = $_POST["memo"];
    $promptpay_txn_keyid = $_POST["promptpay_txn_keyid"];
    $sql = "UPDATE promptpay_txn SET promptpay_txn_memo = '$memo' WHERE promptpay_txn_keyid = '$promptpay_txn_keyid'";
    mysqli_query($connect, $sql) or die(mysqli_error($connect));
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">รายการเดินบัญชี</h1>
  </div>

  <form class="form-inline" action="">
    <label class="mb-2 mr-2" for="startdate">ตั้งแต่</label>
    <input type="datetime-local" class="form-control mb-2 mr-sm-2" id="startdate" name="startdate" value="<?php echo $startdate; ?>" required>
    <label class="mb-2 mr-2" for="enddate"> ถึง</label>
    <input type="datetime-local" class="form-control mb-2 mr-sm-2" id="enddate" name="enddate" value="<?php echo $enddate; ?>" required>
    <label class="mb-2 mr-2" for="ppid"> บัญชี</label>
    <select class="custom-select mb-2 mr-sm-2" id="ppid" name="ppid" required>
      <?php
        $sql = "SELECT * FROM promptpay_info WHERE 	promptpay_seller_keyid = '$session_seller_keyid' and 	promptpay_alias != ''";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        while($row = mysqli_fetch_array($result))
          {
            $promptpay_keyid = $row["promptpay_keyid"];
            $promptpay_alias = $row["promptpay_alias"];
            $promptpay_code = $row["promptpay_code"];
            if($row['promptpay_keyid']==$ppid) $selected = "selected";
            else $selected = "";
            echo '<option value="'.$promptpay_keyid.'" '.$selected.'>#PP'.$promptpay_keyid.' : '.$promptpay_alias.'</option>';
          }
      ?>
    </select>
    <button type="submit" name="page" value="passbook" class="btn btn-primary mb-2">ค้นหา</button>
  </form>

  <?php
  if (!empty($_GET["startdate"]) && !empty($_GET["enddate"]) && !empty($_GET["ppid"]))  require_once "passbook-index-table.php";
  ?>
</main>
