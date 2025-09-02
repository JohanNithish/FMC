<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$MobileNo = $_SESSION['PHNUMBER'];
$UserName = $_SESSION['USERNAME'];
$UID = $_SESSION['UID'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDay = date('Y-m-d');
$currTime = date('H:i:s');

$select_clarity=mysqli_query($conn,"select * from  answer where phone_number = '$MobileNo' ");
$num_clarity=mysqli_num_rows($select_clarity);
$select_quest=mysqli_query($conn,"select * from question where status='1'");
$Count_quest  = mysqli_num_rows($select_quest);
$total_percentage = $num_clarity / $Count_quest * 100 ;
$tot_percentage=round($total_percentage);

$sel_ValueTimes=mysqli_query($conn,"select * from value_time where  mobile='$MobileNo' order by id asc"); 
if(mysqli_num_rows($sel_ValueTimes)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
$rows_Valuetimes=mysqli_fetch_array($sel_ValueTimes);
$SNo=$SNo+1;
$DOB=$rows_Valuetimes['dob'];
$LifeTimes=$rows_Valuetimes['lifetime'];

 
 function calc_age($date)
{
   return((int)date_diff(date_create($date),date_create('today'))->y);
}
$AGe = calc_age($DOB);
$BalLifeTimes = $LifeTimes - $AGe;
// $LivingHrs = ($BalLifeTimes * 365) *24;

 $futureDate=date('Y-m-d', strtotime('+'.$BalLifeTimes.' year', strtotime($currentDay)));

$d1= new DateTime($futureDate."  12:00:00am"); 
$d2= new DateTime(date('Y-m-d')." 12:00:00am");
$interval= $d1->diff($d2);
$LivingHrs = ($interval->days * 24) + $interval->h; 
$ActualLivingHrs = $LivingHrs / 2;

}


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
header("Location:home.php?msg=".$msg);
}
}
}

}
else
{
$alert_msg="Please Enter Valid Current Password";
}
}

$select_plan_category=mysqli_query($conn,"SELECT registration.*, plan.category FROM `registration` inner join plan on plan.plan=registration.plan WHERE phone_number='$MobileNo'");
$row_plan_category=mysqli_fetch_array($select_plan_category);
$PlanCategoryName = $row_plan_category['category'];
$categories = explode(',', $PlanCategoryName);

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
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 align-items-center" id="counter">
<?if($tot_percentage<"100"){?>
<!--<div class="col home wow fadeInUp" >-->
<!--<div class="card radius-10 Order"><a href="answer.php">-->
<!--<div class="card-body">-->
<!--<div class="d-flex align-items-center">-->
<!--<div>-->
<!--<p class="mb-0 fs-6 fw-bold txt-org">Clarity Sheet</p>-->
<!--<h4 class="my-1 text-white"><span class="counter-value"  data-count="<?=$tot_percentage; ?>">0 </span>% <small> Completed</small></h4>-->

<!--</div>-->
<!--<div class="widgets-icons  text-org ms-auto"><i class="wow fadeIn animated bx bx-brain"></i>-->
<!--</div>-->
<!--</div>-->
<!--</div></a>-->
<!--</div>-->
<!--</div>-->
<?}?>
<? if(mysqli_num_rows($select_qno9) >> 0) { 
$Rowq9 = mysqli_fetch_array($select_qno9);
?>
<!--<div class="col home wow fadeInUp" data-wow-delay=".1s">-->
<!--<div class="card radius-10 Order"><a href="answer.php">-->
<!--<div class="card-body">-->
<!--<div class="d-flex align-items-center">-->
<!--<div>-->
<!--<p class="mb-0 fs-6 fw-bold txt-org">Goal</p>-->
<!--<h4 class="my-1 text-white"><?=$Rowq9['answer']; ?></h4>-->

<!--</div>-->
<!--<div class="widgets-icons  text-org ms-auto"><i class="wow fadeIn animated bx bx-bar-chart-alt"></i>-->
<!--</div>-->
<!--</div>-->
<!--</div></a>-->
<!--</div>-->
<!--</div>-->
<? } ?>
<? if (in_array('PASS for a Milestone', $categories)) { ?>
 <? $sel_planlist=mysqli_query($conn,"select * from milestone where 1=1 and mobile='$MobileNo' group by mobile order by id asc"); 
$row_planlist=mysqli_fetch_array($sel_planlist); 
$num_planlist=mysqli_num_rows($sel_planlist); 
$seeding_date=$row_planlist['seeding_date'];
$seeding_time=$row_planlist['seeding_time'];
list($hour, $min, $meridiem) = explode(':', $seeding_time);
if($meridiem=="PM"){
$hour=$hour+12;
$seeding_time=$hour.':'.$min.':00';
}
else{
$seeding_time=$hour.':'.$min.':00';
}
$image=$row_planlist['image'];
if($num_planlist!=0){
    $date1 = new DateTime($currentDay.' '.$currTime);
$date2 = new DateTime($seeding_date.' '.$seeding_time);
$interval = $date1->diff($date2);
?>
<div class="col home wow fadeInUp" data-wow-delay=".3s">
<div class="card pos-unset radius-10 Order"><a href="add-milestone.php">
<div class="card-body">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 fs-6 fw-bold txt-org">PASS for a Milestone</p>
<h6 class="my-1 text-white"><?=$interval->format('%d days : %h hrs : %i min'); ?> </h6>

</div>
<?if($num_planlist!=0){?>
<div class="widgets-icons bg-0000" >
</div><?}else{?>
<div class="widgets-icons  text-org ms-auto"><i class="fadeIn animated lni lni-ticket-alt"></i>
</div>
<?}?>
</div>

</div></a>
<?if($num_planlist!=0){?>
<div class="widgets-icons  text-org ms-auto milestone-img" ><img src="adminln/uploads/<?=$image?>" id="zoom-img" style="width: 53px;
    border-radius: 10px;">
</div>
<?}?>
</div>
</div>
<?} }?>
  
<? if (in_array('Value of Time', $categories)) { ?>
<? if($ActualLivingHrs !=''){?>
<div class="col home wow fadeInUp" data-wow-delay=".5s">
<div class="card radius-10 Order"><a href="value-time.php">
<div class="card-body">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 fs-6 fw-bold txt-org">Actual Living Hours</p>
<h6 class="my-1 text-white" id="countdown2"></h6>

</div>
<div class="widgets-icons  text-org ms-auto"><i class="fadeIn animated lni lni-timer"></i>
</div>
</div>
</div></a>
</div>
</div><? } } ?>

<? if (in_array('Finance', $categories)) { ?>
<? $sel_TotalAmount=mysqli_query($conn,"select COALESCE(sum(monthly_amount),0) as MonthlyTotal from expenses where mobile='$MobileNo'");
$rowtotal = mysqli_fetch_array($sel_TotalAmount);
$salaryGoal = round($rowtotal['MonthlyTotal']);
$sel_tofeed = mysqli_query($conn,"select * from tofeed where mobile='$MobileNo'");
if(mysqli_num_rows($sel_tofeed) >> 0){
$rowfeed=mysqli_fetch_array($sel_tofeed);
foreach($rowfeed as $K1=>$V1) $$K1 = $V1;
$LTTG=round(($salaryGoal*10)/$entire_expense*100);
$TPY=round($LTTG*12);
$PHV=round($TPY/1664);
}
if($salaryGoal !=''){?>
<div class="col home wow fadeInUp" data-wow-delay=".5s">
<div class="card radius-10 Order"><a href="list-expenses.php">
<div class="card-body">
<div class="d-flex align-items-center justify-space-between">
<div class=" pe-2">
<p class="mb-0 fs-6 fw-bold txt-org">Salary Goal</p>
<h4 class="my-1 text-white" >₹ <?=$salaryGoal;?></h4>
</div>
<div class="widgets-icons  text-org"><i class="fadeIn animated lni lni-certificate"></i>
</div>
</div>
</div></a>
</div>
</div> 

<div class="col home wow fadeInUp" data-wow-delay=".5s">
<div class="card radius-10 Order"><a href="list-expenses.php">
<div class="card-body">
<div class="d-flex align-items-center justify-space-between">
<div class=" pe-2">
<? if($PHV !=''){?><p class="mb-0 fs-6 fw-bold txt-org">Per Hour Value</p><? } ?>
<h4 class="my-1 text-white" >₹ <?=$PHV;?></h4>
</div>
<div class="widgets-icons  text-org"><i class="fadeIn animated lni lni-money-protection"></i>
</div>
</div>
</div></a>
</div>
</div>

<? } }?>



</div>
<div class="row justify-content-center wow zoomInUp " data-wow-delay=".6s">
<div class="col-md-12 mt-3 mob-spc">
    <?
$Days = date('l');
if($Days=='Sunday'){
$Days="Monday"; 
} 

if (in_array('Infinites', $categories)) { 
$sel_monday=mysqli_query($conn,"select * from infinite where 1=1 and day='$Days' and mobile='$MobileNo' order by id asc"); 
if(mysqli_num_rows($sel_monday)>>0){
?>
<div class="card bg-theme">
<h5 class="mb-0 mt-4 text-uppercase text-center">Infinites <small class="text-capitalize">(<?=$Days; ?>)</small></h5>
<hr/>
<div class="row card-body justify-content-center pb-1 pt-1 ">
<?


    while($row_infinite=mysqli_fetch_array($sel_monday)){ 
$SNo = $SNo + 1; 
$session=$row_infinite['session'];
$day=$row_infinite['day'];
$from_time=$row_infinite['from_time'];
$to_time=$row_infinite['to_time'];
$Program=$row_infinite['program'];
$from_meridiem=$row_infinite['from_meridiem'];
$to_meridiem=$row_infinite['to_meridiem'];
$exp_program = explode(",", $Program);
if($Program!=''){
?>
<div class="col-lg-3 pb-1 pt-1">
<div class="table-responsive">
<table id="" class=" table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center"><?=$from_time ?><?=$from_meridiem; ?> - <?=$to_time ?><?=$to_meridiem;?></th>
</tr>
</thead>
<tbody>
<?
foreach($exp_program as $final_program){
echo '<tr class="text-white"><td>'.$final_program.'</td></tr>'; }
  ?></tbody>
</table>
</div>

</div>
    <?} }  ?>
</div>
</div>
 <?}  }?>
</div>
<? if (in_array('Wheel of Business', $categories)) {  ?>
<div class="col-xl-8 wow zoomInUp " data-wow-delay=".6s" >
<h5 class="mb-0 mt-4 text-uppercase text-center">WOB</h5>
<hr/>
<div class="card">
<div class="card-body bg-theme">
<div class="chart-container1">
<canvas id="chart4"></canvas>
</div>
</div>
</div>
</div>
<? } ?>
</div>

</div>
<!--end row-->
</div>
</div>

<? if($password_status == 1){?>
<div class="md-blur modal fade show" id="exampleExtraLargeModal" tabindex="-1" style="display: block; padding-right: 17px;background: #00000073;" aria-modal="true" role="dialog">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closebtn();">  </button>
</div>
<div class="modal-body">
<div class="card bg-theme-li bdr-theme">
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
<div id="output"></div>
<script src="assets/js/jquery.min.js"></script>

<script>
$(function () {
"use strict";


new Chart(document.getElementById("chart4"), {
type: 'radar',
data: {
labels: ["Operation", "Marketing", "Finance", "HR", "WOL", "Crystal Clear Clarity","System","Personal Branding","Eco-System"],
datasets: [{
fill: true,
backgroundColor: "#ffffff00",
borderColor: "#0d6efd",
pointBorderColor: "#0d6efd",
pointBackgroundColor: "#0d6efd",
pointBorderWidth:5,
data: [10, 10, 10, 10, 10,10,10,10,10]
}, {
label: "10",
fill: true,
backgroundColor: "#ffffff00",
borderColor: "rgb(250 81 58)",
pointBorderColor: "rgb(250 81 58)",
pointBackgroundColor: "rgb(250 81 58)",
pointBorderColor: "rgb(250 81 58)",
pointBorderWidth:5,

data: [<?=$Operation; ?>, <?=$Marketing; ?>, <?=$Finance; ?>, <?=$HR; ?>, <?=$WOL; ?>,<?=$Crystal; ?>,<?=$System; ?>,<?=$Personal; ?>,<?=$ECO; ?>]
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
fontSize: 10,
fontColor:'white'

},

gridLines: {
color: '#fff'
},
angleLines: {
color: '#fff',

}

}, legend: {

display:false
},

}
});

});


</script>
<script>
$('#zoom-img').addClass('img-enlargeable').click(function(){
    var src = $(this).attr('src');
    var modal;
    function removeModal(){ modal.remove(); $('body').off('keyup.modal-close'); }
    modal = $('<div class="animate-img">').css({
        background: 'RGBA(0,0,0,.5) url('+src+') no-repeat center',
        backgroundSize: 'contain',
        width:'100%', height:'100%',
        position:'fixed',
        zIndex:'10000',
        top:'0', left:'0',
        cursor: 'zoom-out'
    }).click(function(){
        removeModal();
    }).appendTo('body');
    $('body').on('keyup.modal-close', function(e){
      if(e.key==='Escape'){ removeModal(); } 
    });
});

</script>
<script>
var countdownajax = setInterval(function (){
val="<?=$MobileNo;?>";
$.ajax({
url: "ajax-value-time.php", 
type: "POST",
data: "phone="+val,
success: function(result){
$("#output").html(result);
}
});
}, 1000);
</script>

<script type="text/javascript">

    jQuery(document).ready(function() {
var a = 0;
var oTop = $('#counter').offset().top - window.innerHeight;
console.log($('#counter').offset().top);
if (a == 0 && $(window).scrollTop() > oTop) {
$('.counter-value').each(function() {
var $this = $(this),
countTo = $this.attr('data-count');
$({
countNum: $this.text()
}).animate({
countNum: countTo
},
{
duration: 2500,
easing: 'swing',
step: function() {
$this.text(Math.floor(this.countNum));
},
complete: function() {
$this.text(this.countNum);
}
});
});
a = 1;
}


</script>
<?php

}

include 'template.php';

?>	