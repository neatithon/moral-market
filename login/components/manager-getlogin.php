<?php
    if(!empty($_SESSION['manager_keyid']))
    {
        header("Location: ../manager");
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

    <div class="wrap-input100 m-b-25" data-validate="Enter Password">
        <input class="input100" type="password" name="pass" placeholder="Password">
        <span class="focus-input100"></span>
    </div>

    <div class="container-login100-form-btn">
        <button class="login100-form-btn" type="submit" name="r" value="manager-login">
            Sign In
        </button>
    </div>

    <div class="text-center p-t-57 p-b-20">
        <span class="txt1">
            <a href="?r=manager-reset">Reset password</a>
            <br><a href=".">Back</a>
        </span>
    </div>

    <!-- <div class="flex-c p-b-112">
        <a href="#" class="login100-social-item">
            <i class="fa fa-facebook-f"></i>
        </a>

        <a href="#" class="login100-social-item">
            <img src="images/icons/icon-google.png" alt="GOOGLE">
        </a>
        <a href="?r=seller-line" class="login100-social-item">
            <img src="https://panpho.com/wp-content/uploads/2019/08/Line.png" alt="LINE">
        </a>
    </div> -->

    <!-- <div class="text-center">
        <a href="#" class="txt2 hov1">
            Sign Up
        </a>
    </div> -->
</form>
