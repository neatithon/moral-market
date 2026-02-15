<?php

    if(!empty($_GET["upc"]))
    {
        require_once "checkstock-index-info.php";
    }
    else
    {
        require_once "checkstock-index-form.php";
    }
?>
