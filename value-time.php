<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDay = date('Y-m-d');
$tmobile = $_SESSION['PHNUMBER'];

$sel_ValueTimes=mysqli_query($conn,"select * from value_time where  mobile='$tmobile' order by id asc"); 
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
$date_birth=date('Y-m-d '.$DOB);
$BalLifeTimes = $LifeTimes - $AGe;

$futureDate=date('Y-m-d', strtotime('+'.$LifeTimes.' year', strtotime($DOB)));
$d1= new DateTime($futureDate." 00:00:00"); 
$d2= new DateTime(date('Y-m-d H:i:s')); 
$interval= $d1->diff($d2); 
 $TotHrs = $interval->format('%d date %m month %Y year %d days : %h hrs : %i min');
$LivingHrs = ($interval->days * 24) + $interval->h; 


}

if($Submit=='Save')
{

$insert_valuetime=mysqli_query($conn,"INSERT INTO value_time set mobile = '$tmobile', dob	 = '$dob', lifetime = '$lifetime', created_datetime = '$currentTime' ");

if($insert_valuetime)
{
$msg = 'Value of Time Added Successfully';
header('Location:value-time.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}
}

if($Submit=='Update')
{
$update_valuetime=mysqli_query($conn,"update value_time set dob = '$dob', lifetime = '$lifetime', created_datetime = '$currentTime' where mobile = '$tmobile'");
if($update_valuetime)
{
$msg = 'Value of Time Updated Successfully';
header('Location:value-time.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}
?>

<? if($msg !=''){ ?>
<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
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
<div class="row justify-content-center" >


<div class="col-md-6 mmb-0  mob-spc mb-4">
<h5 class="mb-0 mt-4 text-uppercase text-center color-fff">Value of Time</h5>
<hr>
<div class="d-flex flex-wrap align-items-center">
<div class="col-md-12 bdr-theme">
<div class="mtofeed-ft13 val-time text-uppercase pt-3  khm-head shortterm-goalbtn2 ">Date of Birth = <span class="text-lowercase"><? $d_o_b = strtotime($DOB); echo date('d-m-Y', $d_o_b);?> </span></div>
<div class="mtofeed-ft13 text-uppercase val-time-border val-time khm-head shortterm-goalbtn2">Hours Per Day = <span class="text-lowercase">24 hrs</span></div>
<div class="mtofeed-ft13 val-time val-time-border text-uppercase khm-head shortterm-goalbtn2">Hours We Sleep = <span class="text-lowercase">8 hrs</span></div>
<div class="mtofeed-ft13 val-time val-time-border text-uppercase khm-head shortterm-goalbtn2">Exercise / Nothing = <span class="text-lowercase">1 hrs</span></div>
<div class="mtofeed-ft13 val-time val-time-border text-uppercase khm-head shortterm-goalbtn2">Getting Ready = <span class="text-lowercase">1 hrs</span></div>
<div class="mtofeed-ft13 val-time val-time-border text-uppercase khm-head shortterm-goalbtn2">Travel = <span class="text-lowercase">2 hrs</span></div>
<div class="mtofeed-ft13 val-time val-time-border text-uppercase pb-3 khm-head shortterm-goalbtn2 ">Remaining = <span class="text-lowercase">12 hours per day</span></div>
</div>
<div class="col-md-12 mt-2 bdr-theme">
	<div class="mtofeed-ft13 pb-2 pt-3 val-time text-uppercase khm-head shortterm-goalbtn2"><h6 class="mb-0 mt-2 text-uppercase text-center">LH & ALH</h6>
		<hr class="mb-0 mt-2"></div>
<div class="mtofeed-ft13 val-time text-uppercase pt-3 khm-head shortterm-goalbtn2">Average Life Time = <span class="text-lowercase"><?=$LifeTimes;?> </span></div>
<div class="mtofeed-ft13 val-time text-uppercase khm-head shortterm-goalbtn2">Pending Years (PY) = <span><?=$LifeTimes;?> - <?=$AGe; ?><small class="txt-org text-capitalize"> (Age)</small></span></div>
<div class="mtofeed-ft13 val-time text-uppercase khm-head shortterm-goalbtn2">Living Hours (LH) = <span class="text-lowercase"><?=$BalLifeTimes;?><small class="txt-org text-capitalize">(PY) </small>* 365 * 24</span></div>
<div class="mtofeed-ft13 val-time text-uppercase pb-3 khm-head shortterm-goalbtn2">Actual Living Hours (ALH) = <span class="text-lowercase"><?=$LivingHrs;?><small class="txt-org text-capitalize">(LH) </small> / 2</span></div>
</div>
</div>
</div>


<div class="col-md-5 mmb-0 align-self-center mob-spc">

<div class="mtofeed-ft13 text-uppercase khm-head mb-0 shortterm-goalbtn">Actual Living Hours : <span class="text-lowercase" id="countdown2"> </span>
</div>
</div>

<div class="col-md-1 mmb-0 mob-spc mb-3">
<button type="button" class="flt-right kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)"><i class="fadeIn animated lni lni-timer ft-25 " ></i></button>
</div> 

</div>

<? $sel_valueoftime=mysqli_query($conn,"select * from value_time where 1=1 and mobile='$tmobile' order by id asc"); 
$num_ins=mysqli_num_rows($sel_valueoftime);
 ?>
<div class="md-blur modal fade <? if($num_ins==0){?>show" style="display: block;<? }?>" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" <? if($num_ins==0){?> onclick="parent.history.back();" <?}?> id="close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card bg-theme-li">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<div>
	<h5 class="mb-0 text-primary  color-fff">Value of Time</h5>
	
</div>

</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="table-responsive" >
<table class="wobtbl table table-striped table-bordered ">
<tbody>
<tr>
<td class="tbl-tofeed text-uppercase  color-fff">DOB</td>
<td><div class="d-flex"><input type="date" name="dob"  placeholder="" value="<?=$DOB; ?>"  class="add_perc tofeed-text form-control"  style="width: 50%;" required>
</div>
</td>
</tr>
<tr>
<td class="tbl-tofeed text-uppercase  color-fff">Avg Life Time </td>
<td><div class="d-flex"><input type="number" name="lifetime"  value="<?=$LifeTimes; ?>"  placeholder="" class="add_perc tofeed-text form-control"  required>
<span class="tofeed-percentage">  Years </span>
</div>	
</td>
</tr>

</tbody>
</table>
</div>
<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" id="perc_submit" class="btn btn-primary px-5" value="<? if(mysqli_num_rows($sel_valueoftime) >> 0){   echo  "Update"; } else echo "Save";?>" >
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
<? if($num_ins==0){?>
<div class="modal-backdrop fade show"></div>
<? } ?>

<div id="output"></div>
<script>
setInterval(function (){
val="<?=$tmobile;?>";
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

<script >


function addPerc(val){
var total = 0;
$('.add_perc').each(function(){
total += parseInt($(this).val()) || 0;
});
$('#rem_perc').html(total);
if(total==100 ){
$('#perc_submit').attr("disabled", false);
}else{
$('#perc_submit').attr("disabled", true);
}
}

</script>

<?php
}
include 'template.php';
?>
