<?php
    $v = 0;
    if(isset($_POST["r"]) && isset($_POST["keyid"]) && isset($_POST["fname"]) && isset($_POST["lname"]) && isset($_POST["birthday"]) && isset($_POST["tel"]) && isset($_POST["pass1"]) && isset($_POST["pass2"]))
    {
        $v = 1;
        $s_fname = trim($_POST["fname"]);
        $s_lname = trim($_POST["lname"]);
        $s_birthday = trim($_POST["birthday"]);
        $s_tel = trim($_POST["tel"]);
        $pass1 = trim($_POST["pass1"]);
        $pass2 = trim($_POST["pass2"]);

        $c_fname = strcasecmp($fname, $s_fname);
        $c_lname = strcasecmp($lname, $s_lname);
        if(!strcasecmp($birthday, "0000-00-00")) $birthday = "";
        $c_birthday = strcasecmp($birthday, $s_birthday);
        $c_tel = strcasecmp($tel, $s_tel);

        if(!$c_fname && !$c_lname && !$c_birthday && !$c_tel)
        {
            if($pass1 === $pass2)
            {
                if($r == "seller")
                {
                    $pass = md5(md5($pass1));
                    $sql = "UPDATE user_seller SET seller_pin='$pass' WHERE seller_keyid = '$keyid'";
                    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                }
                else if($r == "manager")
                {
                    $pass = md5(md5($pass1));
                    $sql = "UPDATE user_manager SET manager_pin='$pass' WHERE manager_keyid = '$keyid'";
                    $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
                }
                else gotoindex();

                $linenotifymessage = $timenow->format(DateTime::RFC3339).
                    "\nตั้งรหัสผ่านใหม่สำเร็จ".
                    "\nID ".$r.": ".$userid.
                    "\nIP: ".$_SERVER['REMOTE_ADDR'].
                    "\nUser agent: ".$_SERVER['HTTP_USER_AGENT'].

                    "\n\nBy System";
                linenotify($linenotifytoken, $linenotifymessage);
                jsalert("Password set successfully.");
                gotoindex();
            }
            else
            {
                jsalert("Please enter the same password for both.");
            }
        }
        else
        {
            jsalert("Please fill out the information exactly as registered in the system.");
        }
    }
?>
<div class="wrap-contact100">
    <form class="contact100-form validate-form" method="post" action="">
        <span class="contact100-form-title">
            Set your password
        </span>

        <div class="wrap-input100 validate-input" data-validate="Please enter username">
            <input class="input100" type="text" name="user" value="<?php echo $r." id : ".$userid;?>" readonly>
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100" data-validate="Please enter your first name">
            <input class="input100" type="text" name="fname" placeholder="First Name" value="<?php if($v) echo $s_fname;?>">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100" data-validate="Please enter your last name">
            <input class="input100" type="text" name="lname" placeholder="Last Name" value="<?php if($v) echo $s_lname;?>">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100" data-validate="Please enter your birthday">
            <input class="input100" type="date" name="birthday" placeholder="Birthday" value="<?php if($v) echo $s_birthday;?>">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100" data-validate="Please enter your phone number">
            <input class="input100" type="text" name="tel" placeholder="Phone number" value="<?php if($v) echo $s_tel;?>">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Please enter your password">
            <input class="input100" type="password" name="pass1" placeholder="Password">
            <span class="focus-input100"></span>
        </div>

        <div class="wrap-input100 validate-input" data-validate="Please confirm your password">
            <input class="input100" type="password" name="pass2" placeholder="Confirm Password">
            <span class="focus-input100"></span>
        </div>

        <input type="hidden" name="r" value="<?php echo $r;?>">
        <input type="hidden" name="keyid" value="<?php echo $keyid;?>">

        <div class="container-contact100-form-btn">
            <button class="contact100-form-btn">
                Submit
            </button>
        </div>
    </form>

    <!-- <div class="contact100-more">
        Contact our 24/7 call center: <span class="contact100-more-highlight">+001 345 6889</span>
    </div> -->
</div>
