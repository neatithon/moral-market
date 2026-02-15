<?php
  if (isset($_POST["action"]))
  {
    if ($_POST["action"]=="save")
    {
      $promptpay_alias = trim($_POST["promptpay_alias"]);
      $promptpay_keyid = trim($_POST["promptpay_keyid"]);
      if(empty($promptpay_alias))
      {
        jsalert("กรุณากรอกชื่อเรียกบัญชี");
      }
      else
      {
        $sql = "UPDATE promptpay_info SET promptpay_alias = '$promptpay_alias' WHERE promptpay_keyid = '$promptpay_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("บันทึกสำเร็จ");
      }
    }

    if ($_POST["action"]=="delete")
    {
      $promptpay_keyid = trim($_POST["promptpay_keyid"]);
      $sql = "SELECT * FROM shelf_info WHERE shelf_promptpay_keyid = '$promptpay_keyid'";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      if (mysqli_num_rows($result))
      {
        jsalert("ต้องยกเลิกผูกบัญชีนี้กับทุกชั้นวางก่อนลบบัญชีนี้");
      }
      else
      {
        $sql = "UPDATE promptpay_info SET promptpay_alias = '' WHERE promptpay_keyid = '$promptpay_keyid'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        jsalert("ลบบัญชี #PP".$promptpay_keyid." สำเร็จ");
      }
    }

    if ($_POST["action"]=="reset")
    {
      $promptpay_keyid = trim($_POST["promptpay_keyid"]);
      $sqlpp = "SELECT * FROM promptpay_txn WHERE promptpay_txn_promptpay_keyid = '$promptpay_keyid' ORDER BY promptpay_txn_timestamp DESC";
      $resultpp = mysqli_query($connect, $sqlpp) or die(mysqli_error($connect));
      $rowpp = mysqli_fetch_array($resultpp);
  
      if(!empty($rowpp['promptpay_txn_balance'])) $balance = $rowpp['promptpay_txn_balance'];
      else $balance = 0;
      $amount = "-".$balance;
      $balance = 0;
      $detail = "Reset balance to 0";
  
      $sqlinsertpp = "INSERT INTO promptpay_txn (promptpay_txn_promptpay_keyid, promptpay_txn_detail, promptpay_txn_amount, promptpay_txn_balance)
      VALUES ('$promptpay_keyid', '$detail', '$amount', '$balance')";
      mysqli_query($connect, $sqlinsertpp) or die(mysqli_error($connect));
    }
    
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">จัดการ QR Code Promptpay</h1>
  </div>

  <a href="?page=addpromptpay"><button type="button" class="btn btn-success">เพิ่ม QR Code Promptpay</button></a><br><br>

  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
    <?php
      $sql = "SELECT * FROM promptpay_info WHERE 	promptpay_seller_keyid = '$session_seller_keyid' and 	promptpay_alias != ''";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      while($row = mysqli_fetch_array($result))
      {
        $promptpay_keyid = $row["promptpay_keyid"];
        $promptpay_alias = $row["promptpay_alias"];
        $promptpay_code = $row["promptpay_code"];
        require "promptpay-index-card.php";
      }
    ?>
  </div>

</main>
