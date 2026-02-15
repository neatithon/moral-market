<?php
$sql = "SELECT *
FROM user_manager
WHERE manager_keyid = '$session_manager_keyid'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
$num=mysqli_num_rows($result);
    if($num==0)
    {	header( "location: logout.php" ); exit(0);
    }
    else
    {	while($row = mysqli_fetch_array($result))
        {
          $session_userid = $row['manager_id'];
          $session_fname = $row['manager_firstname'];
          $session_lname = $row['manager_lastname'];
          $session_birthday = $row['manager_birthday'];
          $session_tel = $row['manager_tel'];
          $session_linenotifytoken = $row['manager_linenotifytoken'];
        }
    }
?>
