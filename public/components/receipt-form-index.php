<!-- Page content-->
<div class="container">
    <div class="row">
        <?php

            if(!empty($_GET["alert"]))
            {
                $alert = $_GET["alert"];
                echo '<div class="alert alert-warning text-center" role="alert">
                    '.$alert.'
                    </div>';
            }

        ?>
        <div class="col-lg-4"></div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 text-center">
                            <form>
                                <div class="mb-3">
                                    <label for="ref" class="form-label">Receipt Ref.</label>
                                    <input type="text" class="form-control" id="ref" name="ref">
                                    
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4"></div>
    </div>
</div>
