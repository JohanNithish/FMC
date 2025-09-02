<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
$Traffic = $_GET['traffic'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($Submit=='Save')
{
$tot_count = 0;
$Counttopic = count($topics);

for($i=0; $i<$Counttopic; $i++)
{
$Topic=addslashes($topics[$i]);
$Type=addslashes($type[$i]);
$Points=addslashes($points[$i]);
$insert_traffic=mysqli_query($conn,"INSERT INTO traffic_light set topic = '$Topic', mobile = '$tmobile', type='$Type', points='$Points', title='$traffic', created_datetime='$currentTime'");

}
if($insert_traffic)
{
$msg = 'Added Successfully';

header('Location:manage-traffic-lights.php?traffic='.$Traffic.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_traffic = mysqli_query($conn,"delete from traffic_light where mobile = '$tmobile' and title='$traffic' ");

$tot_count = 0;
$Counttopic = count($topics);

for($i=0; $i<$Counttopic; $i++)
{
$Topic=addslashes($topics[$i]);
$Type=addslashes($type[$i]);
$Points=addslashes($points[$i]);

$update_traffic=mysqli_query($conn,"INSERT INTO traffic_light set  topic = '$Topic', mobile = '$tmobile', type='$Type', points='$Points', title='$traffic', created_datetime='$currentTime'");
// $Selpoints = mysqli_query($conn,"SELECT * FROM traffic_points where mobile='$MobileNo' and topic='$Topic'");
// if(mysqli_num_rows($Selpoints) == 0){
// $update_traffic_points=mysqli_query($conn,"INSERT INTO traffic_points set  topic = '$Topic', mobile = '$tmobile', type='$Type', points='$Points', title='$traffic', created_datetime='$currentTime'");
// }
}
if($update_traffic)
{
$msg = 'Updated Successfully';
header('Location:manage-traffic-lights.php?traffic='.$Traffic.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$sel_values=mysqli_query($conn,"select * from traffic_light where 1=1 and mobile='$tmobile' and title='$Traffic' order by id asc"); 
$Counttraffic = mysqli_num_rows($sel_values);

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

<div class="row justify-content-center">
<div class="col-xl-7 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">


</div>

<div class="row g-3">
<div class="row" id="Regular" >
<div class="col-lg-6">
<h2><?=$traffic?></h2>
</div>
<div class="col-lg-6 text-end">
	<a href="manage-traffic-group.php" class="btn btn-danger">Back</a>
</div>
<? if($Counttraffic == 0){?>

<div id="frm_scents" class="mt-3">
<h5 class="">Culture</h5>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control"   id="topics1" name="topics[]" placeholder="Category 1" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>20 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Culture" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points1" value="20" name="points[]" placeholder="How Much" required>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control"   id="topics2" name="topics[]" placeholder="Category 2" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>15 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Culture" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points2" value="15" name="points[]" placeholder="How Much" required>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control"   id="topics3" name="topics[]" placeholder="Category 3" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>5 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Culture" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points3" value="5"  name="points[]" placeholder="How Much" required>
</div>
</div>
<hr />
<h5>Value</h5>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control"   id="topics3" name="topics[]" placeholder="Value" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>20 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Value" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points3" value="20" name="points[]" placeholder="How Much" required>
</div>
</div>
<hr />
<h5>Performance</h5>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control" id="topics3" name="topics[]" placeholder="Category 1" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>20 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Performance" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points3" value="20" name="points[]" placeholder="How Much" required>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control" id="topics3" name="topics[]" placeholder="Category 2" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>15 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Performance" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points3" value="15" name="points[]" placeholder="How Much" required>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control" id="topics3" name="topics[]" placeholder="Category 3" required>
</div>
<div class="col-md-2 col-ms-68">
<h6>5 Points</h6>
<input type="hidden" class="form-control" id="type4" value="Performance" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" id="points3" value="5" name="points[]" placeholder="How Much" required>
</div>
</div>
</div>
<? } else { ?>
<div id="frm_scents" class="mt-3">
<? $sel_traffic = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$tmobile' group by type order by id asc");
$SNo = 0;
while($row_traffic = mysqli_fetch_array($sel_traffic)){
$SNo = $SNo+1;
?>
<? if($SNo !='1'){ echo "<hr />"; } ?>
<h5 class=""><?=$row_traffic['type']; ?></h5>
<? $sel_traffic1 = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$tmobile' and type='".$row_traffic['type']."'  and title='$Traffic' order by id asc");
$SNo = 0;
while($row_traffic1 = mysqli_fetch_array($sel_traffic1)){
$SNo = $SNo+1;
$points=$row_traffic1['points']; ?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-8 col-ms-22">
<input type="text" class="form-control" value="<?=$row_traffic1['topic']; ?>"  id="topics1" name="topics[]" placeholder="Category 1" required>
</div>
<div class="col-md-2 col-ms-68">
<h6><?=$points?> Points</h6>
<input type="hidden" class="form-control" value="<?=$row_traffic1['type']; ?>" id="type4" value="Culture" name="type[]" placeholder="How Much" required>
<input type="hidden" class="form-control" value="<?=$row_traffic1['points']; ?>" id="points1" value="20" name="points[]" placeholder="How Much" required>
</div>
</div>

<? } } } ?>

</div>

<!-- export-shiping.php -->
<div class="col-12 mt-2">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Counttraffic >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div>
</div></div></div></div></div>
</form>

<?php

}

include 'template.php';

?>