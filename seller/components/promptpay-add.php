<?php
  if (isset($_POST["action"]))
  {
    if ($_POST["action"]=="addppcode")
    {
      $alias = trim($_POST["alias"]);
      $ppcode = trim($_POST["ppcode"]);
      $sql = "INSERT INTO promptpay_info (promptpay_alias, promptpay_code, promptpay_seller_keyid) VALUES ('$alias', '$ppcode', '$session_seller_keyid')";
      $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
      jsalert("เพิ่ม QR Code Promptpay สำเร็จ");
      echo "<script> window.location='?page=promptpay'; </script>";
    }
    if ($_POST["action"]=="type10")
    {
      $alias = trim($_POST["alias"]);
      $data = trim($_POST["data"]);
      $data = substr($data,1,9);
      $ppcode = "00020101021129370016A00000067701011101130066".$data."53037645802TH";
    }
    if ($_POST["action"]=="type13")
    {
      $alias = trim($_POST["alias"]);
      $data = trim($_POST["data"]);
      $ppcode = "00020101021129370016A0000006770101110213".$data."53037645802TH";
    }
    if ($_POST["action"]=="type15")
    {
      $alias = trim($_POST["alias"]);
      $data = trim($_POST["data"]);
      $ppcode = "00020101021129390016A0000006770101110315".$data."53037645802TH";
    }
    if ($_POST["action"]=="typeqr")
    {
      $alias = trim($_POST["alias"]);
      $data = trim($_POST["data"]);
      $i1 = 0;
      while(strlen($data)>=5)
      {
        $array[$i1][0] = substr($data,0,2);
        $pparray[$array[$i1][0]][0] = $array[$i1][0];
        $data = substr($data,2,strlen($data)-2);
        if(is_numeric($array[$i1][0]))
        {
          $array[$i1][1] = substr($data,0,2);
          $pparray[$array[$i1][0]][1] = $array[$i1][1];
          if(is_numeric($array[$i1][1]))
          {
            $array[$i1][2] = substr($data,2,$array[$i1][1]);
            $pparray[$array[$i1][0]][2] = $array[$i1][2];
            if(strlen($data)-2>=$array[$i1][1])
            {
              $data = substr($data,2+$array[$i1][1],strlen($data)-$array[$i1][1]-2);
              $i1 ++;
            }
            else
            {
              addqrerror();
            }
          }
          else
          {
            addqrerror();
          } 
        }
        else
        {
          addqrerror();
        } 
      }
      if(empty($data))
      {
        if(isset($pparray[63][0]))
        {
          $pparray[63][0] = "";
          $pparray[63][1] = "";
          $pparray[63][2] = "";
        }
        if(isset($pparray[54][0]))
        {
          $pparray[54][0] = "";
          $pparray[54][1] = "";
          $pparray[54][2] = "";
        }
        $ppcode = "";
        foreach ($pparray as $key => $value)
        {
          foreach ($pparray[$key] as $s)
          {
            $ppcode = $ppcode.$s;
          }
        }
      }
      else
      {
        addqrerror();
      }
    }
  }

  function addqrerror()
  {
    jsalert("ไม่ตรงตามมาตรฐาน EMVCo QR Code Specification for Payment Systems : Merchant-Presented Mode");
    echo "<script> window.location='?page=addpromptpay'; </script>";
  }
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เพิ่ม QR Code Promptpay</h1>
  </div>

  <nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
      <a class="nav-link active" id="nav-type10-tab" data-toggle="tab" href="#nav-type10" role="tab" aria-controls="nav-type10" aria-selected="true">Phone</a>
      <a class="nav-link" id="nav-type13-tab" data-toggle="tab" href="#nav-type13" role="tab" aria-controls="nav-type13" aria-selected="false">Nation ID</a>
      <a class="nav-link" id="nav-type15-tab" data-toggle="tab" href="#nav-type15" role="tab" aria-controls="nav-type15" aria-selected="false">E-Wallet</a>
      <a class="nav-link" id="nav-typeqr-tab" data-toggle="tab" href="#nav-typeqr" role="tab" aria-controls="nav-typeqr" aria-selected="false">QR Code</a>
    </div>
  </nav>
  <div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-type10" role="tabpanel" aria-labelledby="nav-type10-tab">
      <div>
        <form action="" method="post">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="alias">ชื่อเรียก</label>
              <input type="text" class="form-control" id="alias" name="alias" required>
            </div>
            <div class="form-group col-md-6">
              <label for="data">หมายเลขโทรศัพท์มือถือ</label>
              <input type="text" class="form-control" id="data" name="data" pattern="^0[0-9]{9}" required>
            </div>
          </div>
          <button type="submit" name="action" value="type10" class="btn btn-primary">ตรวจสอบ QR Code</button>
        </form>
      </div>
    </div>
    <div class="tab-pane fade" id="nav-type13" role="tabpanel" aria-labelledby="nav-type13-tab">
      <div>
        <form action="" method="post">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="alias">ชื่อเรียก</label>
              <input type="text" class="form-control" id="alias" name="alias" required>
            </div>
            <div class="form-group col-md-6">
              <label for="data">เลขทะเบียนนิติบุคคล/เลขประจำตัวประชาชน/เลขประจำตัวผู้เสียภาษี</label>
              <input type="text" class="form-control" id="data" name="data" pattern="[0-9]{13}" required>
            </div>
          </div>
          <button type="submit" name="action" value="type13" class="btn btn-primary">ตรวจสอบ QR Code</button>
        </form>
      </div>
    </div>
    <div class="tab-pane fade" id="nav-type15" role="tabpanel" aria-labelledby="nav-type15-tab">
      <div>
        <form action="" method="post">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="alias">ชื่อเรียก</label>
              <input type="text" class="form-control" id="alias" name="alias" required>
            </div>
            <div class="form-group col-md-6">
              <label for="data">หมายเลขพร้อมเพย์ E-Wallet</label>
              <input type="text" class="form-control" id="data" name="data" pattern="[0-9]{15}" required>
            </div>
          </div>
          <button type="submit" name="action" value="type15" class="btn btn-primary">ตรวจสอบ QR Code</button>
        </form>
      </div>
    </div>
    <div class="tab-pane fade" id="nav-typeqr" role="tabpanel" aria-labelledby="nav-typeqr-tab">
      <div>
        <form action="" method="post">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="alias">ชื่อเรียก</label>
              <input type="text" class="form-control" id="alias" name="alias" required>
            </div>
            <div class="form-group col-md-8">
              <label for="data">QR Code</label>
              <input type="text" class="form-control" id="data" name="data" required>
            </div>
          </div>
          <button type="submit" name="action" value="typeqr" class="btn btn-primary">ตรวจสอบ QR Code</button>
        </form>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-center">
    <?php
      if(isset($ppcode))
      {
        $qrcode = $ppcode.crc6304($ppcode);
        require_once "promptpay-add-card.php";
      }
    ?>
  </div>
</main>
