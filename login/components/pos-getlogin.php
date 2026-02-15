<?php
    if(!empty($_SESSION['branch_keyid']))
    {
        header("Location: ../pos");
    }
?>
<form method="post" class="login100-form validate-form">
    <span class="login100-form-title p-b-37">
        POS
        <br>กด F11 ก่อนเข้าใช้งาน
    </span>
    <p class="text-center">(ใช้งานพร้อมกันได้สาขาละ 1 เครื่องเท่านั้น)</p>

    <div class="wrap-input100 validate-input m-b-20" data-validate="Enter Keylock">
        <input class="input100" type="password" name="keylock" placeholder="Keylock" autofocus>
        <span class="focus-input100"></span>
    </div>

    <div class="container-login100-form-btn">
        <button class="login100-form-btn" type="submit" name="r" value="pos-login">
            Sign In
        </button>
    </div>

    <div class="text-center p-t-57 p-b-20">
        <span class="txt1">
            <a href=".">Back</a>
        </span>
    </div>
</form>
