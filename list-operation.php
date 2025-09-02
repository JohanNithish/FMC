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
$sel_operation=mysqli_query($conn,"select * from wob where 1=1 and type='Operation' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system=mysqli_query($conn,"select count(*) as TotalRows, COALESCE(sum(ratting),0) as TotalSystemRatting from wob where 1=1 and type='Operation' and category='$topic' and mobile='$tmobile' order by id asc"); 
$rowsystem = mysqli_fetch_array($sel_system);
$CountSystemt = $rowsystem['TotalRows'];
$TotalSysemtRatting = $rowsystem['TotalSystemRatting'];
if($CountSystemt >> 0){
$System_ratting = round($TotalSysemtRatting/$CountSystemt,2);
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Operation&category='.$topic.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Operation&category='.$topic.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $System_ratting;
}
}

$sel_marketting=mysqli_query($conn,"select * from wob where 1=1 and type='Marketing' and category='' and mobile='$tmobile' order by id asc"); 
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
$sel_system1=mysqli_query($conn,"select count(*) as TotalRows1, COALESCE(sum(ratting),0) as TotalSystemRatting1 from wob where 1=1 and type='Marketing' and category='$topic1' and mobile='$tmobile' order by id asc"); 
$rowsystem1 = mysqli_fetch_array($sel_system1);
$CountSystemt1 = $rowsystem1['TotalRows1'];
$TotalSysemtRatting1 = $rowsystem1['TotalSystemRatting1'];
if($CountSystemt1 >> 0){
$System_ratting1 = round($TotalSysemtRatting1/$CountSystemt1,2);
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Marketing&category='.$topic1.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting1=$ratting1;	
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Marketing&category='.$topic1.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output1 .= '<tr><td>'.$topic1.'</td><td>'.$ratting1.'</td></tr>';
$total_ratting1 = $total_ratting1 + $System_ratting1;
}
}

$sel_finance=mysqli_query($conn,"select * from wob where 1=1 and type='Finance' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system2=mysqli_query($conn,"select count(*) as TotalRows2, COALESCE(sum(ratting),0) as TotalSystemRatting2 from wob where 1=1 and type='Finance' and category='$topic2' and mobile='$tmobile' order by id asc"); 
$rowsystem2 = mysqli_fetch_array($sel_system2);
$CountSystemt2 = $rowsystem2['TotalRows2'];
$TotalSysemtRatting2 = $rowsystem2['TotalSystemRatting2'];
if($CountSystemt2 >> 0){
$System_ratting2 = round($TotalSysemtRatting2/$CountSystemt2,2);
$ratting2 = $System_ratting2.'<a href="manage-system-category.php?type=Finance&category='.$topic2.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting2=$ratting2;	
$ratting2 = $System_ratting2.'<a href="manage-system-category.php?type=Finance&category='.$topic2.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output2 .= '<tr><td>'.$topic2.'</td><td>'.$ratting2.'</td></tr>';
$total_ratting2 = $total_ratting2 + $System_ratting2;
}
}

$sel_hr=mysqli_query($conn,"select * from wob where 1=1 and type='HR' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system3=mysqli_query($conn,"select count(*) as TotalRows3, COALESCE(sum(ratting),0) as TotalSystemRatting3 from wob where 1=1 and type='HR' and category='$topic3' and mobile='$tmobile' order by id asc"); 
$rowsystem3 = mysqli_fetch_array($sel_system3);
$CountSystemt3 = $rowsystem3['TotalRows3'];
$TotalSysemtRatting3 = $rowsystem3['TotalSystemRatting3'];
if($CountSystemt3 >> 0){
$System_ratting3 = round($TotalSysemtRatting3/$CountSystemt3,2);
$ratting3 = $System_ratting3.'<a href="manage-system-category.php?type=HR&category='.$topic3.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting3=$ratting3;	
$ratting3 = $System_ratting3.'<a href="manage-system-category.php?type=HR&category='.$topic3.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output3 .= '<tr><td>'.$topic3.'</td><td>'.$ratting3.'</td></tr>';
$total_ratting3 = $total_ratting3 + $System_ratting3;
}
}

?>

<? if($msg !=''){ ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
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

<div class="col-md-6  mob-spc wow fadeInUp" >
<div class="card bg-theme  bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="khm-head"><? if(mysqli_num_rows($sel_operation) == 0){  ?>Operation<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Operation</th>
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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay="0.2s">
<div class="card bg-theme  bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="khm-head"><? if(mysqli_num_rows($sel_marketting) == 0){  ?>Marketing<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Marketing</th>
<th class="text-center"><?=round($total_ratting1/$SNo1,2); ?></th>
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


<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay="0.4s">
<div class="card  bg-theme  bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="khm-head"><? if(mysqli_num_rows($sel_finance) == 0){  ?>Finance<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Finance</th>
<th class="text-center"><?=round($total_ratting2/$SNo2,2); ?></th>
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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay="0.6s">
<div class="card  bg-theme  bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="khm-head"><? if(mysqli_num_rows($sel_hr) == 0){  ?>HR<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">HR</th>
<th class="text-center"><?=round($total_ratting3/$SNo3,2); ?></th>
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