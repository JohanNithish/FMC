<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$msg='';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');

?>
<!-- <!doctype html> -->
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--favicon-->
<link rel="icon" href="assets/images/Our/fav-icon-1.png" type="image/png" />
<!--plugins-->
<link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
<link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
<link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
<!-- loader-->
<link href="assets/css/pace.min.css" rel="stylesheet" />
<script src="assets/js/pace.min.js"></script>

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
<link href="assets/css/app.css" rel="stylesheet">
<link href="assets/css/icons.css" rel="stylesheet">
<title>FMC - Pole Star</title>
</head>
<style>
.topbar{
left: 0;
}
.user-box{
border:unset; 
}
.page-wrapper{
margin-left:0px; 
}
</style>
<body class="login-bg">
<!--wrapper-->
<div class="wrapper">
<div class="container">
<div class="topbar d-flex align-items-center">
				<nav class="navbar navbar-expand gap-3">
					
					  <div class="top-menu ms-auto">
						
					</div>
					<? if($_SESSION['UID']=='') {?>
					<div class="user-box dropdown px-3">
						<a class="login-btn " href="login.php">
							User Login
						</a>
						
					</div><? } else {?>
						<div class="user-box dropdown px-3">
						<a class="login-btn " href="home.php">
							Dashboard
						</a>
						
					</div><? } ?>
				</nav>
			</div>

<? $sel_plan = mysqli_query($conn,"select * from plan where status=1 order by id desc"); 
if(mysqli_num_rows($sel_plan) >> 0){

?>
<div class="page-wrapper pricing-table">
<h6 class="pricing-title mb-0 text-uppercase">Our <span class="clr-red">Pricing</span></h6>
<div class="row justify-content-center">
<!-- Free Tier -->
<? while($row_plan = mysqli_fetch_array($sel_plan)){
$Category = $row_plan['category'];
$Category = explode(',', $Category);
?>
<div class="col-md-4">
<div class="card mb-5 mb-lg-0">
<div class="card-header bg-fa513a py-3">
<h5 class="card-title text-white text-uppercase text-center"><?=$row_plan['plan']; ?></h5>
<h6 class="card-price text-white text-center">₹<?=$row_plan['price']; ?><span class="term">+GST/<?=$row_plan['others']; ?></span></h6>
</div>
<div class="card-body card-body2">
<ul class="list-group list-group-flush">
<? $sel_pages = mysqli_query($conn,"select * from pages group by category order by id asc"); 
while($row_category = mysqli_fetch_array($sel_pages)){
$CategoryList = $row_category['category'];
if (in_array($CategoryList, $Category)) {?>

<li class="list-group-item"><i class="lni lni-checkmark-circle me-2 font-18"></i><?=$CategoryList; ?></li>
<? }else { ?> 
<li class="list-group-item text-secondary"><i class="lni lni-checkmark-circle text-secondary me-2 font-18"></i> <?=$CategoryList; ?></li>
<? } }?>
<!-- <li class="list-group-item text-secondary"><i class="bx bx-x-circle color-red me-2 font-18"></i> Additional Two Months</li> -->
</ul>
<div class="d-grid"> <a href="<?=$row_plan['payment_url']; ?>" class="btn bg-fa513a btn-danger my-2 radius-30" target="_blank">Register Now</a>
</div>
</div>
</div>
</div>

<? } ?>
</div>
</div>
<? } ?>


</div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--Password show & hide js -->
<script>
$(document).ready(function () {
$("#show_hide_password a").on('click', function (event) {
event.preventDefault();
if ($('#show_hide_password input').attr("type") == "text") {
$('#show_hide_password input').attr('type', 'password');
$('#show_hide_password i').addClass("bx-hide");
$('#show_hide_password i').removeClass("bx-show");
} else if ($('#show_hide_password input').attr("type") == "password") {
$('#show_hide_password input').attr('type', 'text');
$('#show_hide_password i').removeClass("bx-hide");
$('#show_hide_password i').addClass("bx-show");
}
});
});
</script>
<!--app JS-->
<script src="assets/js/app.js"></script>
</body>

</html>