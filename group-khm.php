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
$insert_khm=mysqli_query($conn,"insert group_khm set name='$UserName', phone_number='$MobileNo', khm_group='$khm_group', created_datetime='$currentTime'");
if($insert_khm)
{
$msg = 'KHM Group Added Successfully';
header('Location:group-khm.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update'){
 $select_same=mysqli_query($conn,"select * from group_khm where phone_number='$MobileNo'and khm_group='$khm_group' ");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$update_park=mysqli_query($conn,"update group_khm set  khm_group='$khm_group', modified_datetime ='$currentTime' where id='$MenuId' ");

 $select_same_khm=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$old_khm' ");
$count_khm_valid = mysqli_num_rows($select_same_khm);
if($count_khm_valid!=0){
$update_khm_all=mysqli_query($conn,"update khm set khm_group='$khm_group', modified_datetime ='$currentTime' where phone_number='$MobileNo'and khm_group='$old_khm' ");	
}

if($update_park)
{
$msg = 'KHM Updated Successfully';
//header('Location:group-khm.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to update try once again!!!';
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
$select_count=mysqli_query($conn,"select * from group_khm where phone_number='$MobileNo' order by id  desc ");
$count_num = mysqli_num_rows($select_count);
?>

<style>
.dataTables_info{
	display: none;
}
.paging_simple_numbers{
	display: none;
}
.dataTables_length{
	display: none;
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
</div>
 <? } ?>

<? if($count_num !=0 ){ ?>
	 <div class="row justify-content-center">
<div class="col-lg-6">
<div class="card bg-theme bdr-theme bdr-theme wow fadeInDown">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th>#</th>
<th class="text-center">KHM Group</th>
<!-- <th>Created Date</th> -->
<th class="text-center">Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_khm=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$khm_id=$row_khm['id'];
$khm_group=$row_khm['khm_group'];
$status=$row_khm['status'];
$created_datetime=$row_khm['created_datetime'];
?>
<tr>

<td class="w-10"><a href="khm.php?khm_group=<?=$khm_group; ?>" class="color-a"> <?=$SNo; ?></a></td>
<td><a href="khm.php?khm_group=<?=$khm_group; ?>" class="color-a"  ><?=$khm_group; ?></a></td>
<? /*<td><?=date('d-m-Y', strtotime($created_datetime))?></td> */ ?>
<td class="w-10">
<div class="d-flex order-actions">
	<a href="khm.php?khm_group=<?=$khm_group; ?>" class="btn btn-add btn-sm"  ><i class="lni lni-eye"></i></a>

<a href="#" class="btn btn-add btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$khm_id; ?>)"><i class="bx bxs-edit"></i></a>
<?  
$select_title=mysqli_query($conn,"select * from khm where phone_number='$MobileNo'and khm_group='$khm_group' "); 
$num_count = mysqli_num_rows($select_title);

if($num_count == 0){ ?>
 <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='group-khm.php?act=delete&id=<?=$khm_id ?>' }"><i class="bx bxs-trash"></i></a>
<? } ?>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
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
data: "id="+val+"&act=khm",
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
