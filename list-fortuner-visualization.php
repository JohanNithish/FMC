<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$edit=$_GET['edit'];
$view=$_POST['activity_date'];
$editdate=$_GET['editdate'];
if($view==''){
  $sel_date=$currentDate;
}
else{
  $sel_date=$view;
}
if($Submit=='Add')
{
$tot_count = 0;
$countwhat = count($activity);

for($i=0; $i<$countwhat; $i++)
{
$Activity=addslashes($activity[$i]);
$insert_Activity=mysqli_query($conn,"INSERT INTO fortuner_visualization set mobile='$tmobile', activity_date='$currentDate', activity='$Activity', created_datetime='$currentTime'");
}
if($insert_Activity)
{
$msg = 'Activities Added Successfully';

header('Location:list-fortuner-visualization.php?editdate='.$activity_date.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_Activity = mysqli_query($conn,"delete from fortuner_visualization where activity_date='$currentDate' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($activity);
for($i=0; $i<$countwhat; $i++)
{
$Activity=addslashes($activity[$i]);
$update_Activity=mysqli_query($conn,"INSERT INTO fortuner_visualization set mobile='$tmobile', activity_date='$currentDate', activity='$Activity', created_datetime='$currentTime'");
}
if($update_Activity)
{
$msg = 'Activities Updated Successfully';
header('Location:list-fortuner-visualization.php?editdate='.$edit.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}
}
$sel_activity=mysqli_query($conn,"select * from fortuner_visualization where 1=1 and  activity_date = '$sel_date' and mobile='$tmobile' order by id asc"); 
$Countactivity = mysqli_num_rows($sel_activity); 
?>
<style type="text/css">
	input[type=date] {
	 border-radius: unset;
    padding: 0.375rem 0.75rem;
text-align: unset;
    border-radius: 7px;
    border-bottom: 1px solid #7aa5fc !important;
    border-top: 0px solid #7aa5fc !important;
    border-left: 0px solid #7aa5fc !important;
    border-right: 0px solid #7aa5fc !important;
    padding: 5px 0px;
    text-align: center;
    background: #0000;
    color: #fff;
    color-scheme: dark;
}

</style>
<body onload="get_date('<?=$sel_date; ?>');">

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
<div class="col-xl-8  wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
  <h5 class="mb-2 text-uppercase">VIEW Fortuner Visualization</span></h5>
  <? if($edit!=''){?>
  <a class="btn btn-danger" href="list-fortuner-visualization.php">Back</a>
<?}?>
</div>
<form action="list-fortuner-visualization.php" method="post">
<div class="d-flex align-items-center gap-2 ">
<input type="date" name="activity_date"  class="form-data mb-0" max="<?=$currentDate;?>" value="<?=$sel_date; ?>" onchange="get_date(this.value)"<? if($edit!=''){echo "disabled";} ?>> 
<div class="">
<button type="submit" class="btn btn-success">View</button>
</div>
</div>
</form>
<hr/>
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row g-3 ">
<div class="row" id="Regular" >
<div id="frm_scents">
<?  if($Countactivity !='0') { ?>

<div class="table-responsive mt-3">


<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Idea's (<?=date("d-m-Y", strtotime($sel_date));?>)</th>

</tr> 
</thead>
<tbody>

<? 
$SNo = 0;
while($row_activity=mysqli_fetch_array($sel_activity))
{ 
$SNo = $SNo + 1; 
$activity=$row_activity['activity'];

?>
<tr>
<td>
<?=$activity;?>
</td>
</tr>

<? } ?>
</tbody>
</table>
</div>
</div>
<!-- <div class="col-12 mt-2" >
<input type="submit" name="Submit" class="btn btn-primary px-5" value="Update"  >
</div> -->


<?} else{echo "<div class=\"mt-3\">No Records Found!!</div>";}?>

 
</div></div></div></div>
</form>

<?php

}

include 'template.php';

?>