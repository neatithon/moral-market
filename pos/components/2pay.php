<?php

if (isset($_POST['action']))
{
    if ($_POST['action'] == "submitminiqr")
    {
        $shelf_number = $_POST['shelf_number'];
        $miniqr = trim($_POST['miniqr']);

        $miniqrarray = extractingdata($miniqr);
        if (isset($miniqrarray[0][0]) && isset($miniqrarray[51][0]) && isset($miniqrarray[91][0]))
        {
            $miniqrtag00array = extractingdata($miniqrarray[0][2]);
            if (isset($miniqrtag00array[0][0]) && isset($miniqrtag00array[1][0]) && isset($miniqrtag00array[2][0]))
            {
                $bankid = $miniqrtag00array[1][2];
                $transref = $miniqrtag00array[2][2];
                $sql = "UPDATE shelfcart SET shelfcart_pay = 'Y', shelfcart_miniqr = '$miniqr', shelfcart_miniqrbankid = '$bankid', shelfcart_miniqrtransref = '$transref'
                    WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_shelf_number = '$shelf_number'";
                mysqli_query($connect, $sql) or die(mysqli_error($connect));
            }
            else qrerror();
        }
        else qrerror();   
    }
    if ($_POST['action'] == "skipminiqr")
    {
        $shelf_number = $_POST['shelf_number'];
        $sql = "UPDATE shelfcart SET shelfcart_pay = 'Y', shelfcart_miniqr = '', shelfcart_miniqrbankid = '', shelfcart_miniqrtransref = ''
            WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_shelf_number = '$shelf_number'";
        mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
    if ($_POST['action'] == "cancelpay")
    {
        $shelf_number = $_POST['shelf_number'];
        $sql = "UPDATE shelfcart SET shelfcart_pay = 'N', shelfcart_miniqr = '', shelfcart_miniqrbankid = '', shelfcart_miniqrtransref = ''
            WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_shelf_number = '$shelf_number'";
        mysqli_query($connect, $sql) or die(mysqli_error($connect));
    }
}

// ไปที่หน้า receipt อัตโนมัติ
$sql = "SELECT * FROM shelfcart
    WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'N'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
if(!mysqli_num_rows($result))
{
    require_once "2pay-creatreceipt.php";
    echo "<script> window.location='?page=receipt&receiptref=".$receipt_ref."'; </script>";
}


function extractingdata($data)
{
    $i1 = 0;
    while(strlen($data)>=5)
      {
        $array[$i1][0] = substr($data,0,2);
        if ($array[$i1][0] < 10)
        {
          $array[$i1][0] = substr($data,1,1);
        }
        $qrarray[$array[$i1][0]][0] = $array[$i1][0];
        $data = substr($data,2,strlen($data)-2);
        if(is_numeric($array[$i1][0]))
        {
          $array[$i1][1] = substr($data,0,2);
          $qrarray[$array[$i1][0]][1] = $array[$i1][1];
          if(is_numeric($array[$i1][1]))
          {
            $array[$i1][2] = substr($data,2,$array[$i1][1]);
            $qrarray[$array[$i1][0]][2] = $array[$i1][2];
            if(strlen($data)-2>=$array[$i1][1])
            {
              $data = substr($data,2+$array[$i1][1],strlen($data)-$array[$i1][1]-2);
              $i1 ++;
            }
            else
            {
              qrerror();
              break;
            }
          }
          else
          {
            qrerror();
            break;
          } 
        }
        else
        {
          qrerror();
          break;
        }
      }
    if(empty($data)) return $qrarray;
    else qrerror();
}
function qrerror()
{
    jsalert("Does not meet the standard of mini QR code, please try again.");
    echo "<script> window.location=''; </script>";
}

?>

<!-- Page content-->
<div class="container">
    <div class="row">
        <?php
            $sqlnpay = "SELECT * FROM shelfcart
                WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'N'
                GROUP BY shelfcart_shelf_number
                ORDER BY shelfcart_shelf_number";
            $resultnpay = mysqli_query($connect, $sqlnpay) or die(mysqli_error($connect));
            while($rownpay = mysqli_fetch_array($resultnpay))
            {
                $shelf_number = $rownpay['shelfcart_shelf_number'];
                require "2pay-npaydiv.php";
            }
            $sqlypay = "SELECT * FROM shelfcart
                WHERE shelfcart_branch_keyid = '$session_branch_keyid' and shelfcart_pay = 'Y'
                GROUP BY shelfcart_shelf_number
                ORDER BY shelfcart_shelf_number";
            $resultypay = mysqli_query($connect, $sqlypay) or die(mysqli_error($connect));
            while($rowypay = mysqli_fetch_array($resultypay))
            {
                $shelf_number = $rowypay['shelfcart_shelf_number'];
                require "2pay-ypaydiv.php";
            }
        ?>
    </div>
</div>
