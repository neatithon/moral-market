<?php
if (!empty($_POST["user"])) 
{
    $user = trim($_POST["user"]);
    $pass = md5(md5($_POST["pass"]));

    $sql = "SELECT * FROM user_manager WHERE manager_id = '$user'";
    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));

    if (mysqli_num_rows($result)) {
        $row = mysqli_fetch_array($result);
        $manager_keyid = $row["manager_keyid"];
        $manager_pin = $row["manager_pin"];
        $manager_linenotifytoken = $row["manager_linenotifytoken"];
        $manager_active = $row["manager_active"];
        if (!$manager_active) {
            jsalert("This user is deactivated.");
            gotoindex();
        }
        else if (empty($manager_pin)) {
            header("Location: ../setpin/?r=manager&keyid=$manager_keyid");
            exit;
        }
        else if ($pass == $manager_pin) {
            $linenotifymessage = $timenow->format(DateTime::RFC3339) .
                "\nเข้าสู่ระบบสำเร็จ" .
                "\nManager ID: " . $user .
                "\nIP: " . $_SERVER['REMOTE_ADDR'] .
                "\nUser agent: " . $_SERVER['HTTP_USER_AGENT'] .

                "\n\nBy System";
            linenotify($manager_linenotifytoken, $linenotifymessage);
            $_SESSION['manager_keyid'] = $manager_keyid;
            header("Location: ../manager");
            exit;
        }
        else {
            $linenotifymessage = $timenow->format(DateTime::RFC3339) .
                "\nเข้าสู่ระบบไม่สำเร็จ" .
                "\nManager ID: " . $user .
                "\nIP: " . $_SERVER['REMOTE_ADDR'] .
                "\nUser agent: " . $_SERVER['HTTP_USER_AGENT'] .

                "\n\nBy System";
            linenotify($manager_linenotifytoken, $linenotifymessage);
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
