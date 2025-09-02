<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$UserName = $_SESSION['USERNAME'];
$Type_del=$_GET['type'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($ACT=='delete')
{
$del_operation = mysqli_query($conn,"delete from code_ethics where type = '$Type_del' and mobile = '$MobileNo'");
if($del_operation)
{
$alert_msg = 'Code of Ethics Deleted Successfully';
header('Location:list-code-ethics.php?msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to Deleted try once again!!!';
}

}



$select_wop=mysqli_query($conn,"select * from code_ethics where mobile='$MobileNo'  group by type order by id desc ");
$count_num = mysqli_num_rows($select_wop);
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
<div class="col-lg-8">
<div class="card bg-theme bdr-theme bdr-theme wow fadeInDown">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>#</th>
<th class="text-center">Topic Name</th>
<th class="text-center">Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_wop=mysqli_fetch_array($select_wop))
{ 
$SNo = $SNo + 1; 
$wop_id=$row_wop['id'];
$type=$row_wop['type'];
$select_count=mysqli_query($conn,"SELECT COUNT(type) as type_count from wop where mobile='$MobileNo' and type='$type' and category!='' group by type ");
$row_count=mysqli_fetch_array($select_count);
$type_count=$row_count['type_count'];
$ratting=$row_wop['ratting'];
$status=$row_wop['status'];
$created_datetime=$row_wop['created_datetime'];
?>
<tr>

<td class="w-10"><a href="add-code-ethics.php?type=<?=$type; ?>" class="color-a"> <?=$SNo; ?></a></td>
<td><a href="add-code-ethics.php?type=<?=$type; ?>" class="color-a"  ><?=$type; ?></a></td>
<td class="w-10">
<div class="d-flex order-actions">
	<a href="view-code-ethics.php?type=<?=$type; ?>" class="btn btn-add btn-sm"  ><i class="lni lni-eye"></i></a>

<a href="add-code-ethics.php?type=<?=$type; ?>" class="btn btn-add btn-sm ms-2"><i class="bx bxs-edit"></i></a>
<a href="#" onclick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-code-ethics.php?type=<?=$type;?>&act=delete' }" data-toggle="modal" data-target="#customer2" class="btn btn-add btn-sm ms-2"><i class="bx bxs-trash"></i></a>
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
