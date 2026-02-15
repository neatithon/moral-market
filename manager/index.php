<?php
ob_start();
session_start();
require_once "components/func.php";
require_once "config.php";
if (empty($_SESSION['manager_keyid'])) 
{
  header("location: logout.php");
  exit(0);
}
else 
{
  $session_manager_keyid = $_SESSION['manager_keyid'];
  require_once "components/varmanagerinfo.php";
}
$timenow = new DateTime();
$timenow->setTimezone(new DateTimeZone('Asia/Bangkok'));
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.88.1">
    <title>ตลาดนัดคุณธรรม - ผู้จัดการร้านค้า</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/4.6/examples/dashboard/">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">

    

    <!-- Bootstrap core CSS -->
<link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">



    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="dashboard.css" rel="stylesheet">
  </head>
  <body>
    
<nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="./">ตลาดนัดคุณธรรม CAMT</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <input class="form-control form-control-dark w-100" type="text" placeholder="<?php echo $session_fname . " " . $session_lname; ?>" disabled>
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link" href="logout.php">Sign out</a>
    </li>
  </ul>
</nav>

<div class="container-fluid">
  <div class="row">
    <?php
require_once "components/nav.php";
if (isset($_GET["page"]) || isset($_POST["page"])) {
  if (isset($_POST["page"])) {
    $_GET["page"] = $_POST["page"];
  }
  if ($_GET["page"] == "profile")
    require_once "components/my-profile-index.php";
  else if ($_GET["page"] == "changepassword")
    require_once "components/my-password-index.php";
  else if ($_GET["page"] == "manager")
    require_once "components/user-manager.php";
  else if ($_GET["page"] == "addmanager")
    require_once "components/user-manager-add-form.php";
  else if ($_GET["page"] == "editmanager")
    require_once "components/user-manager-edit-form.php";
  else if ($_GET["page"] == "seller")
    require_once "components/user-seller.php";
  else if ($_GET["page"] == "addseller")
    require_once "components/user-seller-add-form.php";
  else if ($_GET["page"] == "editseller")
    require_once "components/user-seller-edit-form.php";
  else if ($_GET["page"] == "branch")
    require_once "components/branch.php";
  else if ($_GET["page"] == "addbranch")
    require_once "components/branch-add-form.php";
  else if ($_GET["page"] == "editbranch")
    require_once "components/branch-edit-index.php";
  else if ($_GET["page"] == "editshelf")
    require_once "components/branch-shelf.php";
  else if ($_GET["page"] == "slideshow")
    require_once "components/slideshow-index.php";
  else if ($_GET["page"] == "logout")
    require_once "components/logout.php";
  else
    require_once "components/my-profile-index.php";
}
else
  require_once "components/my-profile-index.php";

?>
  </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script>window.jQuery || document.write('<script src="../assets/js/vendor/jquery.slim.min.js"><\/script>')</script><script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

      
        <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
        <script src="dashboard.js"></script>
  </body>
</html>
