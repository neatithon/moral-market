<!-- Page content-->
<div class="container">
    <div class="row">
        <div class="col-lg-4"></div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 text-center">
                            <p>สมัครเป็นร้านค้าได้ที่
                                <br><?php echo $_SERVER['HTTP_HOST'].'/'.$dirapp ; ?>public/applyseller.php
                            </p>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://<?php echo $_SERVER['HTTP_HOST'].'/'.$dirapp ; ?>public/applyseller.php">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4"></div>
    </div>
</div>
