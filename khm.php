<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$Comp=$_GET['comp'];
$khm_group=$_GET['khm_group'];
$Khm_title=$_GET['khm_title'];
$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($ACT != ''){
	 $delete_khm = mysqli_query($conn,"delete from khm where khm_group ='$khm_group' and khm_title='$Khm_title' and phone_number='$MobileNo' ");
	 if($delete_khm){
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
$select_count=mysqli_query($conn,"select * from khm where phone_number='$MobileNo' and khm_group='$khm_group' and category=''  GROUP BY khm_title order by id  desc ");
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
    <div class="txt-right">


<!-- Modal -->
</div>
<div class="page-breadcrumb d-sm-flex align-items-center mb-3">
<!-- <div class="breadcrumb-item active" aria-current="page"><a href="group-khm.php" class="color-a">Home</a></div> -->
<div class="breadcrumb-khm">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

<!-- <li class="breadcrumb-item active" aria-current="page"><a href="group-khm.php" class="color-a">List KHM</a> </li> -->
<li class="breadcrumb-item " aria-current="page"><a href="group-khm.php" class="color-a">Home</a> </li>
<li class="breadcrumb-item active" aria-current="page"><?=$khm_group ?> ( Group )</li>
</ol>
</nav>
</div>
<div class="ms-auto d-none">
<div class="col">

<a href="add-khm.php?khm_group=<?=$khm_group; ?>" class="btn btn-primary">Add KHM</a>
<a href="group-khm.php" class="submitbox btn btn-danger">Back</a>
<!-- Modal -->
</div>
</div>
</div>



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
<div class="col-lg-8">
<div class="card bg-theme wow fadeInUp">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th>#</th>
<th class="text-center">KHM Topic</th>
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
$khm_title=$row_khm['khm_title'];
$status=$row_khm['status'];
$created_datetime=$row_khm['created_datetime'];
?>
<tr>

<td class="w-10"><?=$SNo; ?></td>
<td><a href="view-khm.php?khm_group=<?=$khm_group; ?>&khm_title=<?=$khm_title; ?>" class="color-a"  ><?=$khm_title; ?></a></td>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?></td> */ ?>
<td class="w-10">
<div class="d-flex order-actions">
<a href="view-khm.php?khm_group=<?=$khm_group; ?>&khm_title=<?=$khm_title; ?>" class="btn btn-add btn-sm"  ><i class="lni lni-eye"></i></a>

 <a href="#" class="ms-2" data-toggle="modal" data-target="#customer2" onClick="if(confirm('It Contains Data, Data will lost?')) { window.location.href='khm.php?act=delete&khm_group=<?=$khm_group ?>&khm_title=<?=$khm_title ?>' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div></div>
<? } else{
  echo "No Records Found";
} ?>

</div>
<?php
}
include 'template.php';
?>
