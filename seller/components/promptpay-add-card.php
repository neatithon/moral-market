<div class="card" style="width: 18rem;">
  <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $qrcode; ?>" class="card-img-top">
  <div class="card-body">
    <h5 class="card-title"><?php echo $alias; ?></h5>
    <p class="card-text">ใช้แอปพลิเคชันธนาคารสแกนตรวจสอบก่อนยืนยันใช้ QR Code นี้</p>
    <form action="" method="post">
    <input type="hidden" name="alias" value="<?php echo $alias; ?>">
    <input type="hidden" name="ppcode" value="<?php echo $ppcode; ?>">
    <button type="submit" name="action" value="addppcode" class="btn btn-primary">ยืนยันใช้ QR Code นี้</button>
    </form>
  </div>
</div>
