<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';

$msg='';

if(isset($_POST['Send']))
{

$select_forgot_password=mysqli_query($conn,"select id, name, email, phone_number, password, status from registration where email = '".$email."' ");
$totalforgotpassword=mysqli_num_rows($select_forgot_password);
$row_forgot_password = mysqli_fetch_array($select_forgot_password);
$name = $row_forgot_password['name'];
$EMAIL = $row_forgot_password['email'];
$Password = $row_forgot_password['password'];
$decrypt_password = encrypt_decrypt('decrypt',$Password);

if($totalforgotpassword>>0){

$usr_mail = $EMAIL;
$Message = "<table width='800'  border='0' align='center' cellpadding='0' cellspacing='0'>
<tr>
<td height='39'><img src='https://polestar.fmc.support/assets/images/Our/logo.png' alt='FMC' title='FMC' width='100px'></td>
</tr>
</table><table width='800'  border='0' align='center' cellpadding='0' cellspacing='0' style='border:1px solid #BCC2CF; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px;'>
<tr>
<td height='30'>&nbsp;</td>
<td colspan='2' align='left' style='font-size:22px; font-weight:bold; color:#420098;''><strong> FMC </strong></td>
</tr>
<tr>
<td height='30'>&nbsp;</td>
<td height='30'>Dear <strong>".$name."</strong>, </td>
<td height='30'>&nbsp;</td>
</tr>
<tr>
<td height='30'>&nbsp;</td>
<td height='30'> Your FMC Login Password is <strong>".$decrypt_password ."</strong> </td>
<td height='30'>&nbsp;</td>
</tr>

<tr>
<td height='30'>&nbsp;</td>
<td height='30'> Thanks again for letting us know and feel free to contact us in case you have any questions. </td>
<td height='30'>&nbsp;</td>
</tr>

<tr>
<td height='30'>&nbsp;</td>
<td height='30'> Thank You, <br>      </td>
<td height='30'>&nbsp;</td>
</tr>
<tr>
<td width='9' height='30'>&nbsp;</td>
<td width='782' height='30'><strong><a href='https://mistcareer.com/'  style='color:#000;'>FMC</a> </strong> </td>
<td width='10' height='30'>&nbsp;</td>
</tr>

</table>";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@mistcareer.com/>' . "\r\n";
$headers .= 'From: FMC <noreply@mistcareer.com>' . "\r\n";
$headers .= 'Reply-To: FMC <noreply@mistcareer.com/>' . "\r\n";

$subject = "FMC Reset Password";


mail($usr_mail,$subject,$Message,$headers,'-noreply@mistcareer.com');
$signup_msg = 'Password has been successfully sent to your email!!!';
header('location:login.php?signup_msg='.$signup_msg);
}
else{
$msg = 'Invalid Email id!!!';
}
}


?>


<!-- <!doctype html> -->
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--favicon-->
<link rel="icon" href="assets/images/Our/fav-icon-1.png" type="image/png" />
 <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
<link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
<link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
 <link href="assets/css/pace.min.css" rel="stylesheet" />
<script src="assets/js/pace.min.js"></script>

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
<link href="assets/css/app.css" rel="stylesheet">
<link href="assets/css/icons.css" rel="stylesheet">
<title>FMC - Pole Star</title>
</head>

<body class="bg-login">
<!--wrapper-->
<div class="wrapper login-bg">
<div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
<div class="container-fluid">
<div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
<div class="col mx-auto">

<div class="card index-bdr">
<div class="card-body bg-theme pt-3 pt-6 px-5">
<div class="">
	<div class="mb-4 text-center">
<img src="assets/images/Our/logo.png" style="width:100px;">
</div>
<div class="text-center">
<h3 class="fw-bolder">Forgot Password</h3>

</div>

<div class="login-separater text-center mb-4"> <span class="bg-theme">Email id</span>
<hr/>
</div>

<div class="form-body">

<form action="#" class="row g-3" method="post">
<? if($msg !=''){ ?>	<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2 w-100">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-12">
<label for="inputEmailAddress" class="form-label">Enter Mail id</label>
<input type="email" name="email" class="form-control" id="inputEmailAddress" placeholder="Email id">
</div>



<div class="col-12">
<div class="d-grid">

<button type="submit" class="btn index-btn fw-bold" name="Send">Send Mail</button>
</div>
</div>

<div class="col-md-12 text-center">	<a href="login.php" class="btn btn-primary rounded-3 py-1" >Sign In</a>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
<!--end row-->
</div>
</div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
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