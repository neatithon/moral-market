<?php
session_start();
unset($_SESSION["branch_keyid"]);
header("Location: ../login/?r=pos ");
?>
