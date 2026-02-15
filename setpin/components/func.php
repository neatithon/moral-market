<?php

  function jsalert($message)
  {
    echo '<script>alert("'.$message.'");</script>';
  }

  function linenotify($sToken,$sMessage)
  {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    date_default_timezone_set("Asia/Bangkok");

    if(empty($sMessage))
    {
      $sMessage = "ทดสอบระบบ";
    }

    $chOne = curl_init(); 
    curl_setopt( $chOne, CURLOPT_URL, "https://notify-api.line.me/api/notify"); 
    curl_setopt( $chOne, CURLOPT_SSL_VERIFYHOST, 0); 
    curl_setopt( $chOne, CURLOPT_SSL_VERIFYPEER, 0); 
    curl_setopt( $chOne, CURLOPT_POST, 1); 
    curl_setopt( $chOne, CURLOPT_POSTFIELDS, "message=".$sMessage); 
    $headers = array( 'Content-type: application/x-www-form-urlencoded', 'Authorization: Bearer '.$sToken.'', );
    curl_setopt($chOne, CURLOPT_HTTPHEADER, $headers); 
    curl_setopt( $chOne, CURLOPT_RETURNTRANSFER, 1); 
    $result = curl_exec( $chOne ); 

    //Result error 
    if(curl_error($chOne)) 
    { 
      $statusReturn = 0;
      $messageReturn = curl_error($chOne);
      return array( $statusReturn, $messageReturn );
    } 
    else
    { 
      $result_ = json_decode($result, true);
      $statusReturn = $result_['status'];
      $messageReturn = $result_['message'];
      return array( $statusReturn, $messageReturn );
    } 
    curl_close( $chOne );
  }
?>
<script>
  function jsalert(a)
  {
    alert(a);
  }
</script>
