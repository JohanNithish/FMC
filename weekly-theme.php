<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Time_period = $_GET['time_period'];
$Type = $_GET['type'];
$currentMonth = date('n');
$currentYear = date('Y');
if($Type==''){
	$Type=$currentMonth;
}

$tmobile = $_SESSION['PHNUMBER'];
$sel_theme=mysqli_query($conn,"select * from planning_theme where time_period='$Type' and mobile='$tmobile' and type='Weekly' order by time_period asc"); 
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
<div class="row ali">
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap align-items-center title-wob">
<a href="weekly-theme.php" class="wow fadeInLeft btn btn-secondary  padx-5 radius-10">Weekly Themes </a>
<a href="monthly-theme.php" class="wow fadeInLeft btn btn-outline-secondary  padx-5 radius-10" data-wow-delay=".2s">Monthly Themes</a>
<a href="quarterly-theme.php" class="wow fadeInLeft btn btn-outline-secondary  padx-5 radius-10" data-wow-delay=".4s">Quarterly Themes</a>
<!-- <a href="planning-theme.php?time_period=1 Year" class="btn btn<? if($Time_period!='1 Year'){?>-outline<?}?>-dark padx-5 radius-10">1 Year </a> -->
<a href="yearly-theme.php" class="wow fadeInLeft btn btn-outline-secondary  padx-5 radius-10" data-wow-delay=".6s">Yearly Themes</a>

</div>
</div>
</div>
<div class="row justify-content-center">

<div class="col-md-9 mt-5 mob-spc wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="d-flex flex-wrap gap-3 my-2">
<?for($i=1; $i<=12; $i++){
$monthName = date("F", mktime(0, 0, 0, $i, 10));

?>

<a href="weekly-theme.php?type=<?=$i;?>" class="btn btn<? if($i!=$Type){?>-outline<?}?>-secondary padx-5 radius-10"><?=$monthName;?> </a>
<?}?>
 </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<div class="ms-auto">
<div class="col">
<a href="add-weekly-theme.php?type=<?=$Type; ?>" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_theme)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div>
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_theme)>>0){  ?>
<div class="row card-body pb-1 pt-1">

<div class="card-body col-lg-4 pb-1 pt-1">

<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
	<?
if($Time_period=='Weekly Themes'){
	$txt=" Weeks";
}
elseif($Time_period=='Monthly Themes'){
	$txt=" Months";
}
elseif($Time_period=='Quarterly Themes'){
	$txt=" Quarters";
}
else{
	$txt=" Years";
}
	?>
<th class="text-center"><?=date("F", mktime(0, 0, 0, $Type, 10)); ?></th>
<th class="text-center">Themes</th>
</tr> 
</thead>
<tbody>
<?
while($row_theme=mysqli_fetch_array($sel_theme)){ 
$SNo = $SNo + 1;
$time_period=$row_theme['time_period'];  
$theme=$row_theme['theme'];
$description=$row_theme['description'];
if ($theme ==1) {
$suffix = 'st';
} elseif($theme ==2) {
$suffix = 'nd';
}
elseif($theme ==3) {
$suffix = 'rd';
}
elseif($theme ==4) {
$suffix = 'th';
}
?>
<tr>
<td class="w-10">
<?=$theme.$suffix." Week";?>
</td>
<td>
<?=$description;?>
</td>
</tr>

<? } ?>	
</tbody>
</table>
</div>
</div>
</div>
<? }else{ echo "<div class=\"p-4\">No Records Found!!</div>";}   ?>
</div>
</div>

</div>

</div>

<?php
}
include 'template.php';
?>