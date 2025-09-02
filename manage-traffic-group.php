<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$Comp=$_GET['comp'];
$Khm_group=$_GET['khm_group'];
$Khm_title=$_GET['khm_title'];
$purpose_khm=$_GET['purpose_khm'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($Submit=='Save')
{
	 $select_same=mysqli_query($conn,"select * from traffic_group where mobile='$MobileNo'and title='$title'");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$insert_traffic=mysqli_query($conn,"insert traffic_group set mobile='$MobileNo', title='$title', time_period='$time_period', created_datetime='$currentTime'");
if($insert_traffic)
{
$msg = 'Traffic Light Group Added Successfully';
header('Location:manage-traffic-group.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Already exists!!!';
}

}

if($Submit=='Update'){
 $select_same=mysqli_query($conn,"select * from traffic_group where mobile='$MobileNo'and title='$title' and id!= '$MenuId' ");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$update_traffic=mysqli_query($conn,"update traffic_group set  title='$title', time_period='$time_period', modified_datetime ='$currentTime' where id='$MenuId' ");

if($update_traffic)
{
	$update_light=mysqli_query($conn,"update traffic_light set  title='$title', time_period='$time_period', modified_datetime ='$currentTime' where title='$old_title'"); 
	$traffic_points=mysqli_query($conn,"update traffic_points set  title='$title', time_period='$time_period' where title='$old_title' "); 
if($update_light && $traffic_points) {
$msg = 'Traffic Light Group Updated Successfully';
	}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
}
else
{
$alert_msg = 'Already exists!!!';
}
}

if($ACT != ''){
	 $delete_group_khm = mysqli_query($conn,"delete from group_khm where id ='$ID' and phone_number='$MobileNo' ");
	 
	 if($delete_group_khm){
	 	$msg = 'KHM Deleted Successfully';
	 }
	 else{
	 	$alert_msg = 'Could not able to delete try once again!!!';
	 }

}
$currentTime = date('Y-m-d H:i:s');
if($Comp!=''){
  $update_complete=mysqli_query($conn,"update registration set is_khm_completed='Completed', modified_datetime='$currentTime' where phone_number='$MobileNo' ");
  $delete_unused = mysqli_query($conn,"delete from khm where question ='' and phone_number='$MobileNo' ");
  if($update_complete){
     $msg = 'KHM Group Created';
  }
}
$select_count=mysqli_query($conn,"select * from traffic_group where mobile='$MobileNo' order by id  desc ");
$count_num = mysqli_num_rows($select_count);
?>

<style>
.ml-2{
	margin-left: 0.7rem;
}
</style>
 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
<!-- <div class="page-breadcrumb  d-sm-flex align-items-center mb-3">
 <div class="text-uppercase khm-head">Group List </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">

<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-group ft-25"></i></button>
<a href="add-khm.php" class="kht-btn btn btn-primary"><i class="fadeIn animated bx bx-task ft-25"></i></a>

</div>
</div>
</div>
<hr/> -->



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


<? if($count_num !=0 ){ ?>
	<div class="row justify-content-center">
<div class="card col-lg-7 wow fadeInUp">
<div class="card-body">
<h5 class="mb-4"> 90 <= :  <img src="assets/images/Our/green-light.png" width="20px" class="mr-1"> | 70 - 90 : <img src="assets/images/Our/orange-light.png" width="20px" class="mr-1"> | 70 > : <img src="assets/images/Our/red-light.png" width="20px" class="mr-1"></h6>
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>#</th>
<th class="text-center">Topics</th>

<th class="text-center">Fields</th>
<th class="text-center">Points</th>
<th class="text-center">View</th>
<!-- <th>Report</th> -->
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_traffic=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$traffic_id=$row_traffic['id'];
$Title=$row_traffic['title'];
$Time_period=$row_traffic['time_period'];
$status=$row_traffic['status'];
$created_datetime=$row_traffic['created_datetime'];
?>
<tr>

<td class="w-10"><a href="list-traffic-points.php?traffic=<?=$Title; ?>" class="color-a"> <?=$SNo; ?></a></td>
<td><a href="list-traffic-points.php?traffic=<?=$Title; ?>" class="color-a"  ><?=$Title; ?></a></td>


<? /*<td><?=date('d-m-Y', strtotime($created_datetime))?></td> */ ?>
<td class="w-10">
<!-- <a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$traffic_id; ?>)"><i class="bx bxs-edit"></i></a> -->
<?  
$select_title=mysqli_query($conn,"select * from traffic_light where mobile='$MobileNo' and title='$Title' "); 
$num_count = mysqli_num_rows($select_title);
?>
<a href="manage-traffic-topics.php?traffic=<?=$Title; ?>" ><span class="btn btn-info padx-5 radius-30" ><?if($num_count == 0){echo "Set";}else{echo "Update";}?> Fields</span></a>



</td>
<td class="w-10">
<?if($num_count != 0){ ?>
<a href="manage-traffic-lights.php?traffic=<?=$Title; ?>" ><span class="btn btn-info padx-5 radius-30" >Add Points</span></a><? }  else{echo "- -";}?></td>
<td><a href="list-traffic-points.php?traffic=<?=$Title; ?>" class="color-a"  ><i class="lni lni-eye"></i></a></td>
<?  
$select_report=mysqli_query($conn,"select * from traffic_points where mobile='$MobileNo' and title='$Title' "); 
$num_points = mysqli_num_rows($select_report);
?>

<!--<td> <?if($num_points != 0){?>
<a href="report-trafficlight.php?time_period=<?=$Time_period; ?>&title=<?=$Title; ?>" class="btn btn-outline-success padx-5 radius-30"  >View Report</a></td><? } else{echo "- -";}?>
</tr> -->
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<? } else{
  echo "No Records Found";
} ?>

</div>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card bg-theme-li border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
<div class="fmc-img">
<img src="assets/images/Our/fmc-1.png">
</div>
</div>
<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=traffic",
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
