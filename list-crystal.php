<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}

//ajax status activation ends
$sel_operation=mysqli_query($conn,"select * from wob where 1=1 and type='$Type' and category='' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_operation)>>0){ 
$output='';
$total_ratting=0;
$SNo=0;
while($rows_operation=mysqli_fetch_array($sel_operation))
{ 
$SNo=$SNo+1;
$user_id=$rows_operation['id'];
$topic=$rows_operation['topic'];
$ratting=$rows_operation['ratting'];
// if($Type == 'System'){

$sel_system=mysqli_query($conn,"select count(*) as TotalRows, COALESCE(sum(ratting),0) as TotalSystemRatting from wob where 1=1 and type='$Type' and category='$topic' and mobile='$tmobile' order by id asc"); 
$rowsystem = mysqli_fetch_array($sel_system);
$CountSystemt = $rowsystem['TotalRows'];
$TotalSysemtRatting = $rowsystem['TotalSystemRatting'];
if($CountSystemt >> 0){
$System_ratting = round($TotalSysemtRatting/$CountSystemt,2);
$ratting = $System_ratting.'<a href="manage-system-category.php?type='.$Type.'&category='.$topic.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting.'<a href="manage-system-category.php?type='.$Type.'&category='.$topic.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

// }else{
// $ratting = $ratting;
// $System_ratting=$ratting;
// }
$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $System_ratting;
}
}
?>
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
<div class="row">
<div class="col-md-3"></div>
<div class="col-md-6 mob-spc wow fadeInUp">
<div class="card bg-theme bdr-theme ">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_operation)==0){  ?><?=$Type; ?><? } ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-operation.php?type=<?=$Type; ?>" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_operation)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_operation)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center"><?=$Type; ?></th>
<th class="text-center"><?=round($total_ratting/$SNo,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>
</div>
<?php
}
include 'template.php';
?>