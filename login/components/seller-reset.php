<?php
    if(!empty($_SESSION['seller_keyid']))
    {
        header("Location: ../seller");
    }
    if(isset($_POST["user"]))
    {
        $user = trim($_POST["user"]);
        $sql = "SELECT * FROM user_seller WHERE seller_id = '$user'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if(mysqli_num_rows($result))
        {
            $row = mysqli_fetch_array($result);
            $seller_keyid = $row["seller_keyid"];
            $seller_shopname = $row["seller_shopname"];
            $seller_firstname = $row["seller_firstname"];
            $seller_lastname = $row["seller_lastname"];
            $linenotifytoken = $row["seller_linenotifytoken"];
            $seller_active = $row["seller_active"];

            if(!$seller_active)
            {
                jsalert("This user is deactivated.");
            }
            else
            {
                $sql = "UPDATE user_seller SET seller_pin = '' WHERE seller_keyid = '$seller_keyid'";
                mysqli_query($connect, $sql) or die(mysqli_error($connect));

                $linenotifymessage = $timenow->format(DateTime::RFC3339).
                    "\nรีเซ็ต PIN ผู้ขายแล้ว".
                    "\nID: ".$user.
                    "\nชื่อร้านค้า: ".$seller_shopname.
                    "\nชื่อ: ".$seller_firstname." ".$seller_lastname.
                    "\n\nIP: ".$_SERVER['REMOTE_ADDR'].
                    "\nUser agent: ".$_SERVER['HTTP_USER_AGENT'].
                    "\n\nBy System";
                linenotify($linenotifytoken, $linenotifymessage);
                
                header("Location: ../setpin/?r=seller&keyid=$seller_keyid");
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
        Seller
    </span>

    <div class="wrap-input100 validate-input m-b-20" data-validate="Enter User ID">
        <input class="input100" type="text" name="user" placeholder="User ID">
        <span class="focus-input100"></span>
    </div>

    <div class="container-login100-form-btn">
        <button class="login100-form-btn" type="submit" name="r" value="seller-reset">
            Reset
        </button>
    </div>

    <div class="text-center p-t-57 p-b-20">
        <span class="txt1">
            <a href="?r=seller">Back</a>
        </span>
    </div>
</form>
