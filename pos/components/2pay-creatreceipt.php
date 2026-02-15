<?php
// สร้างหมายเลขบิล
$sql = "SELECT MAX(receipt_no) FROM receipt";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
$row = mysqli_fetch_array($result);
if (empty($row['MAX(receipt_no)'])) 
{
    $receiptnumber = sprintf("%06d", 1);
}
else 
{
    $receiptnumber = sprintf("%06d", $row['MAX(receipt_no)'] + 1);
}

$sql = "SELECT * FROM shelfcart WHERE shelfcart_branch_keyid = '$session_branch_keyid'";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
while ($row = mysqli_fetch_array($result)) 
{
    $receipt_no = $receiptnumber;
    $receipt_crc = CRC16HexDigest($receiptnumber);
    $receipt_ref = $receiptnumber . $receipt_crc;
    $receipt_shelf_keyid = $row['shelfcart_shelf_keyid'];
    $receipt_shelf_number = $row['shelfcart_shelf_number'];
    $receipt_seller_keyid = $row['shelfcart_seller_keyid'];
    $receipt_promptpay_keyid = $row['shelfcart_promptpay_keyid'];
    $receipt_promptpay_code = $row['shelfcart_promptpay_code'];
    $receipt_product_keyid = $row['shelfcart_product_keyid'];
    $receipt_product_upc = $row['shelfcart_product_upc'];
    $receipt_product_name = $row['shelfcart_name'];
    $receipt_product_detail = $row['shelfcart_detail'];
    $receipt_product_qty = $row['shelfcart_qty'];
    $receipt_product_price = $row['shelfcart_price'];
    $receipt_miniqr = $row['shelfcart_miniqr'];
    $receipt_miniqrbankid = $row['shelfcart_miniqrbankid'];
    $receipt_miniqrtransref = $row['shelfcart_miniqrtransref'];

    $sqlinsertreceipt = "INSERT INTO receipt (receipt_no, receipt_crc, receipt_ref, receipt_branch_keyid, receipt_shelf_keyid, receipt_shelf_number, receipt_seller_keyid, receipt_promptpay_keyid, receipt_promptpay_code,
        receipt_product_keyid, receipt_product_upc, receipt_product_name, receipt_product_detail, receipt_product_qty, receipt_product_price, receipt_miniqr, receipt_miniqrbankid, receipt_miniqrtransref)
        VALUES ('$receipt_no', '$receipt_crc', '$receipt_ref', '$session_branch_keyid', '$receipt_shelf_keyid', '$receipt_shelf_number', '$receipt_seller_keyid', '$receipt_promptpay_keyid', '$receipt_promptpay_code',
        '$receipt_product_keyid', '$receipt_product_upc', '$receipt_product_name', '$receipt_product_detail', '$receipt_product_qty', '$receipt_product_price', '$receipt_miniqr', '$receipt_miniqrbankid', '$receipt_miniqrtransref')";
    mysqli_query($connect, $sqlinsertreceipt) or die(mysqli_error($connect));








}

$sqlreceiptshelf = "SELECT * FROM receipt
    WHERE receipt_ref = '$receipt_ref'
    GROUP BY receipt_shelf_number
    ORDER BY receipt_shelf_number";
$resultreceiptshelf = mysqli_query($connect, $sqlreceiptshelf) or die(mysqli_error($connect));
while ($rowreceiptshelf = mysqli_fetch_array($resultreceiptshelf)) 
{
    $receipt_ref = $rowreceiptshelf['receipt_ref'];
    $shelf_number = $rowreceiptshelf['receipt_shelf_number'];
    $branch_keyid = $rowreceiptshelf['receipt_branch_keyid'];


    $linenotifymessage = $timenow->format(DateTime::RFC3339) .
        "\nReceipt ref. " . $receipt_ref .
        "\nBranch ID : " . $branch_keyid .
        "\nShelf No. : " . $shelf_number . "\n";

    $sqlreceiptupc = "SELECT * FROM receipt
        WHERE receipt_ref = '$receipt_ref' and receipt_shelf_number = '$shelf_number'
        ORDER BY receipt_product_upc";
    $resultreceiptupc = mysqli_query($connect, $sqlreceiptupc) or die(mysqli_error($connect));
    $amount = 0;
    while ($rowreceiptupc = mysqli_fetch_array($resultreceiptupc)) {
        $shelf_keyid = $rowreceiptupc['receipt_shelf_keyid'];
        $promptpay_keyid = $rowreceiptupc['receipt_promptpay_keyid'];
        $product_keyid = $rowreceiptupc['receipt_product_keyid'];
        $product_upc = $rowreceiptupc['receipt_product_upc'];
        $product_name = $rowreceiptupc['receipt_product_name'];
        $product_qty = $rowreceiptupc['receipt_product_qty'];
        $product_price = $rowreceiptupc['receipt_product_price'];

        $total = $product_qty * $product_price;
        $amount = $amount + $total;

        $sqlproductshelf = "SELECT * FROM product_shelf WHERE product_keyid = '$product_keyid' and 	shelf_keyid = '$shelf_keyid'";
        $resultproductshelf = mysqli_query($connect, $sqlproductshelf) or die(mysqli_error($connect));
        $rowproductshelf = mysqli_fetch_array($resultproductshelf);

        $qty = $rowproductshelf['product_qty'] - $product_qty;

        $sqlupdateproductshelf = "UPDATE product_shelf SET product_qty = '$qty' WHERE product_keyid = '$product_keyid' and 	shelf_keyid = '$shelf_keyid'";
        mysqli_query($connect, $sqlupdateproductshelf) or die(mysqli_error($connect));

        $linenotifymessage = $linenotifymessage .
            "\n" . $product_upc . " : " . $product_name .
            "\n" . $product_qty . " pcs. x ฿" . number_format($product_price, 2) . " = " . number_format($total, 2) .
            "\nเหลืออยู่บนชั้นวาง " . $qty . " ชิ้น";
    }
    $linenotifymessage = $linenotifymessage . "\n" .
        "\nยอดสุทธิ ฿" . number_format($amount, 2);

    $sqlshelf = "SELECT * FROM shelf_info WHERE shelf_keyid = '$shelf_keyid'";
    $resultshelf = mysqli_query($connect, $sqlshelf) or die(mysqli_error($connect));
    $rowshelf = mysqli_fetch_array($resultshelf);

    // LINE Notify
    $shelf_linenotifytoken = $rowshelf['shelf_linenotifytoken'];
    if (!empty($shelf_linenotifytoken)) {
        linenotify($shelf_linenotifytoken, $linenotifymessage);
    }

    //PromptPay Balance
    $sqlpp = "SELECT * FROM promptpay_txn WHERE promptpay_txn_promptpay_keyid = '$promptpay_keyid' ORDER BY promptpay_txn_timestamp DESC";
    $resultpp = mysqli_query($connect, $sqlpp) or die(mysqli_error($connect));
    $rowpp = mysqli_fetch_array($resultpp);

    $balance = 0;
    if (!empty($rowpp['promptpay_txn_balance']))
        $balance = $rowpp['promptpay_txn_balance'];
    $balance = $balance + $amount;
    $detail = "Deposit (Receipt ref. " . $receipt_ref . ")";

    $sqlinsertpp = "INSERT INTO promptpay_txn (promptpay_txn_promptpay_keyid, promptpay_txn_detail, promptpay_txn_amount, promptpay_txn_balance)
    VALUES ('$promptpay_keyid', '$detail', '$amount', '$balance')";
    mysqli_query($connect, $sqlinsertpp) or die(mysqli_error($connect));
}


?>
