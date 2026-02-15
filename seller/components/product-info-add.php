<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">เพิ่มสินค้า</h1>
  </div>
  <div>
    <form action="" method="post">
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="product_upc">Universal Product Code</label>
          <input type="text" class="form-control" id="product_upc" name="product_upc" required>
        </div>
        <div class="form-group col-md-6">
          <label for="product_name">ชื่อสินค้า</label>
          <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="product_price">ราคา</label>
          <input type="number" step="0.01" min="0.00" class="form-control" id="product_price" name="product_price" required>
        </div>
        <div class="form-group col-md-6">
          <label for="product_inventory">จำนวนในคลังสินค้า</label>
          <input type="number" min="0" class="form-control" id="product_inventory" name="product_inventory" required>
        </div>
      </div>
      <div class="form-group">
        <label for="product_detail">รายละเอียดสินค้า</label>
        <textarea class="form-control" id="product_detail" name="product_detail" rows="2"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">เพิ่มสินค้า</button>
    </form>
  </div>

  <div>
    <?php
      if(isset($_POST["product_upc"]) && isset($_POST["product_name"]) && isset($_POST["product_price"]) && isset($_POST["product_inventory"]))
      {
        $product_upc = trim($_POST["product_upc"]);
        $product_name = trim($_POST["product_name"]);
        $product_price = trim($_POST["product_price"]);
        $product_inventory = trim($_POST["product_inventory"]);
        $product_detail = trim($_POST["product_detail"]);

        $sql = "SELECT * FROM product_info WHERE product_upc = '$product_upc'";
        $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
        if (mysqli_num_rows($result))
        {
          echo '<br><div class="alert alert-warning w-50" role="alert">UPC ซ้ำ ไม่สามารถเพิ่มสินค้าได้!</div>';
        }
        else
        {
          $sql = "INSERT INTO product_info (product_upc, product_name, product_price, product_inventory, product_detail, 	product_seller_keyid)
          VALUES ('$product_upc', '$product_name', '$product_price', '$product_inventory', '$product_detail', '$session_seller_keyid')";
          $result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
          jsalert("เพิ่มสินค้าแล้ว $product_upc : $product_name");
          echo "<script> window.location='?page=product'; </script>";
        }
      }						
    ?>
  </div>
</main>
