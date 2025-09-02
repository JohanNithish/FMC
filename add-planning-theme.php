<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Add')
{
$tot_count = 0;
$countwhat = count($description);

for($i=0; $i<$countwhat; $i++)
{
$Theme=addslashes($theme[$i]);
$Description=addslashes($description[$i]);
if($Description!=''){
$insert_theme=mysqli_query($conn,"INSERT INTO planning_theme set mobile='$tmobile', time_period='$Type', theme='$Theme', description='$Description', created_datetime='$currentTime'");
}
}
if($insert_theme)
{
$msg = 'Theme Added Successfully';

header('Location:planning-theme.php?time_period='.$Type.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_education = mysqli_query($conn,"delete from planning_theme where time_period = '$Type' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($description);

for($i=0; $i<$countwhat; $i++)
{
$Theme=addslashes($theme[$i]);
$Description=addslashes($description[$i]);
if($Description!=''){
$update_theme=mysqli_query($conn,"INSERT INTO planning_theme set mobile='$tmobile', time_period='$Type', theme='$Theme', description='$Description', created_datetime='$currentTime'");
}
}
if($update_theme)
{
$msg = 'Theme Updated Successfully';
header('Location:planning-theme.php?time_period='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_values=mysqli_query($conn,"select * from planning_theme where 1=1 and  time_period = '$Type' and mobile='$tmobile' order by id asc"); 
$CountAbout = mysqli_num_rows($sel_values); 
?>

<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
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
<div class="row ">
<div class="col-xl-2 "></div>
<div class="col-xl-8 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="planning-theme.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">

<? 

 
if($Type=='Weekly Themes'){
	$loop_count=5;
	$txt=" Week";
}
elseif($Type=='Monthly Themes'){
	$loop_count=3;
	$txt=" Month";
}
elseif($Type=='Quarterly Themes'){
	$loop_count=4;
	$txt=" Quarter";
}
else{
	$loop_count=3;
	$txt=" Year";
}

if($CountAbout =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-2 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0"><?=$txt;?>s</label>

</div>
<div class="col-md-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Themes</label>

</div>

</div>
<?


for ($i = 1; $i <= $loop_count; $i++){

if ($i ==1) {
$suffix = 'st';
} elseif($i ==2) {
$suffix = 'nd';
}
elseif($i ==3) {
$suffix = 'rd';
}
elseif($i ==4) {
$suffix = 'th';
}
 ?>
<div class="row g-2 mt-1 align-items-center" id="p_scents">

<div class="col-md-2 col-ms-68">
<label class="form-label"><?=$i.$suffix.$txt;?> </label>
<input type="hidden" class="form-control" id="theme<?=$i?>" name="theme[]" value="<?=$i.$suffix.$txt;?>" placeholder="Theme" >
</div>

<div class="col-md-10 col-ms-22">
<textarea type="text" class="form-control"   id="description1" name="description[]" placeholder="Add Plan.." ></textarea>
</div>

<!-- <div class="col-md-2  col-ms-10">
<a type="button" id="addScnt" ><img src="assets/images/Our/plus2.png" width="35px;"> </a>

</div> -->
</div>
<?}?>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-2 col-ms-68">
<label for="inputLastName" class="form-label mt-20 mb-0"><?=$txt;?>s</label>

</div>

<div class="col-md-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Themes</label>
</div>

</div>
<? 
$SNo = 0;
for ($i = 1; $i <= $loop_count; $i++){

if ($i ==1) {
$suffix = 'st';
} elseif($i ==2) {
$suffix = 'nd';
}
elseif($i ==3) {
$suffix = 'rd';
}
elseif($i ==4) {
$suffix = 'th';
}
$theme_type=$i.$suffix.$txt;
$sel_only_values=mysqli_query($conn,"select * from planning_theme where 1=1 and time_period = '$Type' and theme = '$theme_type' and mobile='$tmobile' order by id asc"); 
$row_education=mysqli_fetch_array($sel_only_values);

$SNo = $SNo + 1; 
$theme=$row_education['theme'];
$description=$row_education['description'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-2 col-ms-68">
<label class="form-label"><?=$i.$suffix.$txt;?> </label>
<input type="hidden" class="form-control" id="theme<?=$SNo?>" name="theme[]" value="<?=$i.$suffix.$txt;?>" placeholder="Theme" >
</div>
<div class="col-md-10 col-ms-22">
<textarea type="text" class="form-control" id="description<?=$SNo?>" name="description[]" value="<?=$description; ?>"    placeholder="Add Plan.." ><?=$description; ?></textarea>
</div>

</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountAbout >> 0) {   echo  "Update"; } else echo "Add";?>" >
</div> 
</div>
</div></div></div></div></div>
</form> 

<?php

}

include 'template.php';

?>