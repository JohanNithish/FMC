<?php
function main() { 
$group_name=$_GET['group_name'];
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($Submit=='Save')
{
	 $select_same=mysqli_query($conn,"select * from group_keyan_chart where mobile='$MobileNo'and topic_name='$topic_name'");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$insert_traffic=mysqli_query($conn,"insert group_keyan_chart set mobile='$MobileNo', topic_name='$topic_name', group_name='$group_name', created_datetime='$currentTime'");
if($insert_traffic)
{
$msg = 'Keyan Chart Topic Added Successfully';
header('Location:add-keyan-chart.php?group_name='.$group_name.'&msg='.$msg);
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
 $select_same=mysqli_query($conn,"select * from group_keyan_chart where mobile='$MobileNo'and topic_name='$topic_name' ");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$update_traffic=mysqli_query($conn,"update group_keyan_chart set  topic_name='$topic_name', group_name='$group_name', modified_datetime ='$currentTime' where id='$MenuId' ");

if($update_traffic)
{
	// $update_light=mysqli_query($conn,"update traffic_light set  title='$title', time_period='$time_period', modified_datetime ='$currentTime' where title='$old_title'"); 
	// $traffic_points=mysqli_query($conn,"update traffic_points set  title='$title', time_period='$time_period' where title='$old_title' "); 
// if($update_light && $traffic_points) {
$msg = 'Keyan Chart Topic Updated Successfully';
	}
else
{
$alert_msg = 'Could not able to update try once again!!!';
//}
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

if($act1 == 'delete'){
	 $delete_topic = mysqli_query($conn,"delete from group_keyan_chart where id ='$ID' and mobile='$MobileNo' ");
	 if($delete_topic){
	 	$msg = 'Topic Deleted Successfully';
	 	header('Location:add-keyan-chart.php?group_name='.$group_name.'&msg='.$msg);
	 }
	 else{
	 	$alert_msg = 'Could not able to delete try once again!!!';
	 }

}

$select_count=mysqli_query($conn,"select * from group_keyan_chart where mobile='$MobileNo' and group_name='$group_name' and topic_name!='' order by id  desc ");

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

<div class="col-12 mb-3 text-end">
	<a href="group-keyan-chart.php" class="btn btn-danger"><i class="fadeIn animated lni lni-arrow-left-circle ft-25"></i></a>
</div>
<? if($count_num !=0 ){ ?>
<div class="row justify-content-center">
<div class="card col-lg-8">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="w-10">#</th>
<th class="text-center">Topic Name</th>
<th class="text-center">Keyan Chart</th>
<th class="text-center">Nested Keyan Chart</th>
<th class="text-center">Action</th>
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
$topic_name=$row_traffic['topic_name'];
$created_datetime=$row_traffic['created_datetime'];
?>
<tr>

<td> <?=$SNo; ?></td>
<td><?=$topic_name; ?></td>


<? /*<td><?=date('d-m-Y', strtotime($created_datetime))?></td> */ ?>
<td class="w-10">
<!-- <a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$traffic_id; ?>)"><i class="bx bxs-edit"></i></a> -->
<?  
$select_title=mysqli_query($conn,"select * from keyan_chart where mobile='$MobileNo' and keyan_topic='$topic_name' "); 
$num_count = mysqli_num_rows($select_title);

$select_title2=mysqli_query($conn,"select * from keyan_chart where mobile='$MobileNo' and keyan_topic='$topic_name' and type='nested' "); 
$num_count2 = mysqli_num_rows($select_title2);
?>
<a href="keyan-chart.php?topic_name=<?=$topic_name; ?>" ><span class="btn btn-info padx-5 radius-30" ><?if($num_count == 0){echo "Add";}else{echo "View";}?> Keyan Chart</span></a>



</td>
<td class="w-10">
<?if($num_count != 0){ ?>
<a href="nested-keyan-chart.php?topic_name=<?=$topic_name; ?>" ><span class="btn btn-secondary padx-5 radius-30" ><?if($num_count2 == 0){echo "Add";}else{echo "View";}?> Nested Keyan Chart</span></a><? }  else{echo "- -";}?></td>
<?  
$select_report=mysqli_query($conn,"select * from traffic_points where mobile='$MobileNo' and title='$Title' "); 
$num_points = mysqli_num_rows($select_report);
?>

<td> <?if($num_count == 0){?>
<div class="d-flex order-actions">
	 <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-keyan-chart.php?group_name=<?=$group_name; ?>&act1=delete&id=<?=$traffic_id ?>' }"><i class="bx bxs-trash"></i></a>


</div><? } else{echo "- -";}?></td>
</tr> 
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
</div>
<script>
function getedit(val){
	grp_name="<?=$group_name;?>";
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=keyan_chart&group_name="+grp_name,
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
