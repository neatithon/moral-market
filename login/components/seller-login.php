<?php
if (!empty($_POST["user"])) 
{
    $user = trim($_POST["user"]);
    $pass = md5(md5($_POST["pass"]));

    $sql = "SELECT * FROM user_seller WHERE seller_id = '$user'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));

    if (mysqli_num_rows($result)) {
        $row = mysqli_fetch_array($result);
        $seller_keyid = $row["seller_keyid"];
        $seller_pin = $row["seller_pin"];
        $seller_linenotifytoken = $row["seller_linenotifytoken"];
        $seller_active = $row["seller_active"];
        if (!$seller_active) {
            jsalert("This user is deactivated.");
            gotoindex();
        }
        else if (empty($seller_pin)) {
            header("Location: ../setpin/?r=seller&keyid=$seller_keyid");
        }
        else if ($pass == $seller_pin) {
            $linenotifymessage = $timenow->format(DateTime::RFC3339) .
                "\nเข้าสู่ระบบสำเร็จ" .
                "\nSeller ID: " . $user .
                "\nIP: " . $_SERVER['REMOTE_ADDR'] .
                "\nUser agent: " . $_SERVER['HTTP_USER_AGENT'] .

                "\n\nBy System";
            linenotify($seller_linenotifytoken, $linenotifymessage);
            $_SESSION['seller_keyid'] = $seller_keyid;
            header("Location: ../seller");
            exit;
        }
        else {
            $linenotifymessage = $timenow->format(DateTime::RFC3339) .
                "\nเข้าสู่ระบบไม่สำเร็จ" .
                "\nSeller ID: " . $user .
                "\nIP: " . $_SERVER['REMOTE_ADDR'] .
                "\nUser agent: " . $_SERVER['HTTP_USER_AGENT'] .

                "\n\nBy System";
            linenotify($seller_linenotifytoken, $linenotifymessage);
            jsalert("Incorrect Password");
            gotoindex();
        }
    }
    else {
        jsalert("Not Found");
        gotoindex();
    }
}
else 
{
    gotoindex();
}
?>
