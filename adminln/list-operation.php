<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
//ajax status activation ends
$sel_operation=mysqli_query($conn,"select * from wob where 1=1 and type='Operation' and mobile='$tmobile' order by id asc"); 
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
$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $ratting;
}
}


$sel_marketting=mysqli_query($conn,"select * from wob where 1=1 and type='Marketing' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_marketting)>>0){ 
$output1='';
$total_ratting1=0;
$SNo1=0;
while($rows_marketting=mysqli_fetch_array($sel_marketting))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_marketting['id'];
$topic1=$rows_marketting['topic'];
$ratting1=$rows_marketting['ratting'];
$output1 .= '<tr><td>'.$topic1.'</td><td>'.$ratting1.'</td></tr>';
$total_ratting1 = $total_ratting1 + $ratting1;
}
}


$sel_finance=mysqli_query($conn,"select * from wob where 1=1 and type='Finance' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_finance)>>0){ 
$output2='';
$total_ratting2=0;
$SNo2=0;
while($rows_finance=mysqli_fetch_array($sel_finance))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_finance['id'];
$topic2=$rows_finance['topic'];
$ratting2=$rows_finance['ratting'];
$output2 .= '<tr><td>'.$topic2.'</td><td>'.$ratting2.'</td></tr>';
$total_ratting2 = $total_ratting2 + $ratting2;
}
}


$sel_hr=mysqli_query($conn,"select * from wob where 1=1 and type='HR' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_hr)>>0){ 
$output3='';
$total_ratting3=0;
$SNo3=0;
while($rows_hr=mysqli_fetch_array($sel_hr))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_hr['id'];
$topic3=$rows_hr['topic'];
$ratting3=$rows_hr['ratting'];
$output3 .= '<tr><td>'.$topic3.'</td><td>'.$ratting3.'</td></tr>';
$total_ratting3 = $total_ratting3 + $ratting3;
}
}

?>


<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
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
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="row">

<div class="col-md-6">
<div class="card bg-a579d5">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Operation</div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-operation.php?type=Operation" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_operation)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_operation)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead>
<tr>
<th>Operation</th>
<th><?=round($total_ratting/$SNo,2); ?></th>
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

<div class="col-md-6">
<div class="card  bg-ff6771">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Marketing</div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-operation.php?type=Marketing" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_marketting)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_marketting)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Marketing</th>
<th><?=round($total_ratting1/$SNo1,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output1; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>


<div class="col-md-6">
<div class="card  bg-3999fb">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Finance</div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-operation.php?type=Finance" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_finance)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_finance)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Finance</th>
<th><?=round($total_ratting2/$SNo2,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output2; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6">
<div class="card  bg-86e1fb">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">HR</div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-operation.php?type=HR" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_hr)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_hr)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>HR</th>
<th><?=round($total_ratting3/$SNo3,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output3; ?>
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