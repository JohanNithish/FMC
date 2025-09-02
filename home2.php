<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$MobileNo = $_SESSION['PHNUMBER'];
$UserName = $_SESSION['USERNAME'];
$UID = $_SESSION['UID'];
$select_clarity=mysqli_query($conn,"select * from  answer where phone_number = '$MobileNo' ");
$num_clarity=mysqli_num_rows($select_clarity);
$select_quest=mysqli_query($conn,"select * from question ");
$Count_quest  = mysqli_num_rows($select_quest);
$total_percentage = $num_clarity / $Count_quest * 100 ;
$tot_percentage=round($total_percentage);

$select_qno9=mysqli_query($conn,"select * from  answer where phone_number = '$MobileNo' and q_no='9'");

$select_khmgroup=mysqli_query($conn,"select * from  group_khm where phone_number = '$MobileNo'");

$select_wob=mysqli_query($conn,"select (select avg(ratting) from wob where mobile = '$MobileNo' and type='Operation') as Operation,(select avg(ratting) from wob where mobile = '$MobileNo' and type='Finance') as Finance,(select avg(ratting) from wob where mobile = '$MobileNo' and type='HR') as HR,(select avg(ratting) from wob where mobile = '$MobileNo' and type='Crystal Clear Clarity') as Crystal,(select avg(ratting) from wob where mobile = '$MobileNo' and type='System') as System,(select avg(ratting) from wob where mobile = '$MobileNo' and type='Personal Branding') as Personal,(select avg(ratting) from wob where mobile = '$MobileNo' and type='Marketing') as Marketing,(select avg(ratting) from wob where mobile = '$MobileNo' and (type='Family' or type='Health' or type='Give' or type='WOL Finance' or type='Growth' or type='Spiritual' or type='Celebration') )  as WOL,(select avg(ratting) from wob where mobile = '$MobileNo' and (type='Eco System' or type='Branding') )  as ECO"); 
$Rowwob = mysqli_fetch_array($select_wob);

$Operation = $Rowwob['Operation'];
$Finance = $Rowwob['Finance'];
$HR = $Rowwob['HR'];
$Marketing = $Rowwob['Marketing'];
$Crystal = $Rowwob['Crystal'];
$System = $Rowwob['System'];
$Personal = $Rowwob['Personal'];
$WOL = $Rowwob['WOL'];
$ECO = $Rowwob['ECO'];

$sel_change=mysqli_query($conn,"select * from registration where id='$UID' and password_status='0'");
$password_status=mysqli_num_rows($sel_change); 

if(isset($_POST['Submit']))
{
$current_password=$_POST['current_password'];
$new_password=$_POST['new_password'];
$confirm_password=$_POST['confirm_password'];
$password=mysqli_real_escape_string($conn,$new_password); 

$sel_userpwd=mysqli_query($conn,"select * from registration where id='$UID'"); 

if(mysqli_num_rows($sel_userpwd)>>0)
{
if ( strlen($new_password) < 6 or strlen($new_password) > 20 )
{
$alert_msg="Password must be more than 6 char length and maximum 20 char length";
}
else {
//for checking both password matches or not
if ( $new_password <> $confirm_password )
{
$alert_msg="Both passwords are not matching<BR>";
} 
else
{
$encrypted_password = encrypt_decrypt('encrypt', $new_password );
if(mysqli_query($conn,"update registration set password_status = 1,  password='$encrypted_password' where id='$UID'"))
{
$msg="update registration set password='$new_password', password_status = 1 where id='$UID'";
header("Location:home2.php?msg=".$msg);
}
}
}

}
else
{
$alert_msg="Please Enter Valid Current Password";
}

}


?>
<style>
.col{
padding: 5px;
}

canvas {
-moz-user-select: none;
-webkit-user-select: none;
-ms-user-select: none;
}

#chartjs-tooltip {
opacity: 1;
position: absolute;
background: rgba(0, 0, 0, .7);
color: white;
border-radius: 3px;
-webkit-transition: all .1s ease;
transition: all .1s ease;
pointer-events: none;
-webkit-transform: translate(-50%, 0);
transform: translate(-50%, 0);
}

#chartjs-radar{
width : 60%;
height: 60%;
}

.chartjs-tooltip-key {
display: inline-block;
width: 10px;
height: 10px;
margin-right: 10px;
}
</style>
<body>


<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<div class="col">
<div class="card radius-10 bg-success Order">
<div class="card-body"><a href="answer.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Clarity Sheet</p>
<h4 class="my-1 text-white"><?=$tot_percentage; ?>% <small> Completed</small></h4>

</div>
<div class="widgets-icons bg-white text-success ms-auto"><i class="fadeIn animated bx bx-detail"></i>
</div>
</div></a>
</div>
</div>
</div>

<? if(mysqli_num_rows($select_qno9) >> 0) { 
$Rowq9 = mysqli_fetch_array($select_qno9);
?>
<div class="col">
<div class="card radius-10 bg-danger">
<div class="card-body"><a href="answer.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Goal</p>
<h4 class="my-1 text-white"><?=$Rowq9['answer'];; ?></h4>

</div>
<div class="widgets-icons bg-white text-danger ms-auto"><i class="fadeIn animated bx bx-detail"></i>
</div>
</div></a>
</div>
</div>
</div>
 <? } ?>

<div class="col">
<div class="card radius-10 bg-info">
<div class="card-body"><a href="group-khm.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">KHM Groups</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_khmgroup); ?></h4>

</div>
<div class="widgets-icons bg-white text-info ms-auto"><i class="fadeIn animated bx bx-detail"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>
<div class="row">
	<div class="col-xl-2"></div>

<div class="col-xl-8">

<h5 class="mb-0 text-uppercase text-center">WOB</h5>
<hr/>
<div class="card">
<div class="card-body">
<div class="chart-container1">
<canvas id="chart4"></canvas>
</div>


</div>
</div>
</div>
<div class="col-xl-12">


</div>
</div>

</div>
<!--end row-->
</div>
</div>

<? if($password_status == 1){?>
<div class="modal fade show" id="exampleExtraLargeModal" tabindex="-1" style="display: block; padding-right: 17px;background: #000000d4;" aria-modal="true" role="dialog">
<div class="modal-dialog modal-l">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closebtn();">  </button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Change Your Password</h5>
</div>
<hr>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Successfully</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Error</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Enter Your New Password</label>
<input type="text" class="form-control" id="new_password" name="new_password" value="" placeholder="Password" required="">
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Confirm Password</label>
<input type="text" class="form-control" id="confirm_password" name="confirm_password" value="" placeholder="Confirm Password" required="">
</div>


<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="Change Password">
</div>
</form>

</div>
</div>
</div>

</div>
</div>
</div>
<script type="text/javascript">
function closebtn() {
document.getElementById("exampleExtraLargeModal").style.display = "none";
}

</script>
<? } ?>
<script src="assets/js/jquery.min.js"></script>

<script>
$(function () {
"use strict";


new Chart(document.getElementById("chart4"), {
type: 'radar',
data: {
labels: ["Operation", "Marketing", "Finance", "HR", "WOL", "Crystal Clear Clarity","System","Personal Branding","Eco-System"],
datasets: [{
label: "1950",
fill: true,
backgroundColor: "#ffffff00",
borderColor: "#0d6efd",
pointBorderColor: "#0d6efd",
pointBackgroundColor: "#0d6efd",
pointBorderWidth:5,
data: [10, 10, 10, 10, 10,10,10,10,10]
}, {
label: "2050",
fill: true,
backgroundColor: "#ffffff00",
borderColor: "rgba(255,99,132,1)",
pointBorderColor: "rgba(255,99,132,1)",
pointBackgroundColor: "rgba(255,99,132,1)",
pointBorderColor: "rgba(255,99,132,1)",
pointBorderWidth:5,

data: [<?=$Operation; ?>, <?=$Marketing; ?>, <?=$Finance; ?>, <?=$HR; ?>, <?=$WOL; ?>,<?=$Crystal; ?>,<?=$System; ?>,<?=$Personal; ?>,<?=$Eco; ?>]
}]
},
options: {
position: `left`,

scale: {
ticks: {
beginAtZero: true,
min: 0,

userCallback: function(label, index, labels) {
// when the floored value is the same as the value we have a whole number
if (Math.floor(label) === label) {
return label;
}
},
},
pointLabels: {
fontSize: 18,
fontColor:'red'

},

gridLines: {
color: '#888'
},
angleLines: {
color: '#888',

}

}, legend: {

display:false
},

}
});

});


</script>


<?php

}

include 'template.php';

?>	