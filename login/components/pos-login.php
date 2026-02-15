<?php
if (!empty($_POST["keylock"])) 
{
    $keylock = trim($_POST["keylock"]);

    $sql = "SELECT * FROM branch_info WHERE branch_keylock = '$keylock'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));

    if (mysqli_num_rows($result)) {
        $row = mysqli_fetch_array($result);
        $branch_keyid = $row["branch_keyid"];
        $_SESSION['branch_keyid'] = $branch_keyid;
        header("Location: ../pos");
        exit;
    }
    else {
        jsalert("Not Found");
        echo '<script>window.location="?r=pos";</script>';
    }
}
else 
{
    gotoindex();
}
?>
