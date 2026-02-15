<?php
$timenow = new DateTime();
$timenow->setTimezone(new DateTimeZone('Asia/Bangkok'));
echo $timenow->format(DateTime::RFC3339) . "\n";
?>
