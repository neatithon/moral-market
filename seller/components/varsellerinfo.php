<?php
$sql = "SELECT *
FROM user_seller
WHERE seller_keyid = '$session_seller_keyid'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
$num=mysqli_num_rows($result);
    if($num==0)
    {	header( "location: logout.php" ); exit(0);
    }
    else
    {	while($row = mysqli_fetch_array($result))
        {
          $session_userid = $row['seller_id'];
          $session_shopname = $row['seller_shopname'];
          $session_fname = $row['seller_firstname'];
          $session_lname = $row['seller_lastname'];
          $session_gender = $row['seller_gender'];
          $session_birthday = $row['seller_birthday'];
          $session_address = $row['seller_address'];
          $session_tel = $row['seller_tel'];
          $session_linenotifytoken = $row['seller_linenotifytoken'];
        }
    }
?>
