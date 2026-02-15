<?php
require_once "components/func.php";
session_start();
require_once "config.php";

if(!empty($_SESSION['branch_keyid']))
{
    $session_branch_keyid = $_SESSION['branch_keyid'];
    $sql = "DELETE FROM shelfcart WHERE shelfcart_branch_keyid = $session_branch_keyid;";
    mysqli_query($connect, $sql) or die(mysqli_error($connect));
}

echo "<script> window.location='./'; </script>";

?>
