<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Time_period = $_GET['time_period'];

if($Time_period !='')
{
$subqry = "and time_period='$Time_period'";
}else{
$Time_period = 'Weekly Themes';
$subqry = "and time_period='$Time_period'";
}

$tmobile = $_SESSION['PHNUMBER'];
$sel_theme=mysqli_query($conn,"select * from planning_theme where 1=1 $subqry and mobile='$tmobile' order by id asc"); 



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
<div class="row">
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap align-items-center title-wob">
<a href="planning-theme.php?time_period=Weekly Themes" class="btn btn<? if($Time_period!='Weekly Themes'){?>-outline<?}?>-dark padx-5 radius-10">Weekly Themes </a>
<a href="planning-theme.php?time_period=Monthly Themes" class="btn btn<? if($Time_period!='Monthly Themes'){?>-outline<?}?>-dark padx-5 radius-10">Monthly Themes</a>
<a href="planning-theme.php?time_period=Quarterly Themes" class="btn btn<? if($Time_period!='Quarterly Themes'){?>-outline<?}?>-dark padx-5 radius-10">Quarterly Themes</a>
<!-- <a href="planning-theme.php?time_period=1 Year" class="btn btn<? if($Time_period!='1 Year'){?>-outline<?}?>-dark padx-5 radius-10">1 Year </a> -->
<a href="planning-theme.php?time_period=Yearly Themes" class="btn btn<? if($Time_period!='Yearly Themes'){?>-outline<?}?>-dark padx-5 radius-10">Yearly Themes</a>

</div>
</div>
</div>
<div class="col-md-12 mt-5 mob-spc">
<div class="card bg-86e1fb">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><?=$Time_period; ?></div> 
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
<a href="add-planning-theme.php?type=<?=$Time_period; ?>" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_theme)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div>
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_theme)>>0){  ?>
<div class="row card-body pb-1 pt-1 ">

<div class="card-body col-lg-4 pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead>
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
<th style="width:30%;"><?=$txt;?></th>
<th class="">Themes</th>
</tr> 
</thead>
<tbody>
	<? 
while($row_theme=mysqli_fetch_array($sel_theme)){ 
$SNo = $SNo + 1; 
$theme=$row_theme['theme'];
$description=$row_theme['description'];
if($description!=''){
?>
<tr>
<td>
<?=$theme;?>
</td>
<td>
<?=$description;?>
</td>
</tr>

	<? } } ?>
</tbody>
</table>
</div>

</div>
</div>
<? }  ?>
</div>
</div>



</div>

<?php
}
include 'template.php';
?>