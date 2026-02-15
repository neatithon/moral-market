<?php
    if(!empty($_SESSION['manager_keyid']))
    {
        header("Location: ../manager");
    }
    if(isset($_POST["user"]))
    {
        $user = trim($_POST["user"]);
        $sql = "SELECT * FROM user_manager WHERE manager_id = '$user'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if(mysqli_num_rows($result))
        {
            $row = mysqli_fetch_array($result);
            $manager_keyid = $row["manager_keyid"];
            $manager_firstname = $row["manager_firstname"];
            $manager_lastname = $row["manager_lastname"];
            $linenotifytoken = $row["manager_linenotifytoken"];
            $manager_active = $row["manager_active"];

            if(!$manager_active)
            {
                jsalert("This user is deactivated.");
            }
            else
            {
                $sql = "UPDATE user_manager SET manager_pin = '' WHERE manager_keyid = '$manager_keyid'";
                mysqli_query($connect, $sql) or die(mysqli_error($connect));

                $linenotifymessage = $timenow->format(DateTime::RFC3339).
                    "\nรีเซ็ต PIN ผู้จัดการแล้ว".
                    "\nID: ".$user.
                    "\nชื่อ: ".$manager_firstname." ".$manager_lastname.
                    "\n\nIP: ".$_SERVER['REMOTE_ADDR'].
                    "\nUser agent: ".$_SERVER['HTTP_USER_AGENT'].
                    "\n\nBy System";
                linenotify($linenotifytoken, $linenotifymessage);
                
                header("Location: ../setpin/?r=manager&keyid=$manager_keyid");
            }
        }
        else
        {
            jsalert("Not Found");
        }
    }
?>
<form method="post" class="login100-form validate-form">
    <span class="login100-form-title p-b-37">
        Manager
    </span>

    <div class="wrap-input100 validate-input m-b-20" data-validate="Enter User ID">
        <input class="input100" type="text" name="user" placeholder="User ID">
        <span class="focus-input100"></span>
    </div>

    <div class="container-login100-form-btn">
        <button class="login100-form-btn" type="submit" name="r" value="manager-reset">
            Reset
        </button>
    </div>

    <div class="text-center p-t-57 p-b-20">
        <span class="txt1">
            <a href="?r=manager">Back</a>
        </span>
    </div>
</form>
