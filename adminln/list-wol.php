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

$sel_wol=mysqli_query($conn,"select avg(ratting) as WOLavg from wob where 1=1 and (type='Family' or type='Health' or type='Give' or type='WOL Finance' or type='Growth' or type='Spiritual' or type='Celebration')  and mobile='$tmobile' order by id asc");
$rows_wol=mysqli_fetch_array($sel_wol);

$sel_family=mysqli_query($conn,"select * from wob where 1=1 and type='Family' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_family)>>0){ 
$output='';
$total_ratting=0;
$SNo=0;
while($rows_family=mysqli_fetch_array($sel_family))
{ 
$SNo=$SNo+1;
$user_id=$rows_family['id'];
$topic=$rows_family['topic'];
$ratting=$rows_family['ratting'];
$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $ratting;
}
}

$sel_health=mysqli_query($conn,"select * from wob where 1=1 and type='Health' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_health)>>0){ 
$output1='';
$total_ratting1=0;
$SNo1=0;
while($rows_health=mysqli_fetch_array($sel_health))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_health['id'];
$topic1=$rows_health['topic'];
$ratting1=$rows_health['ratting'];
$output1 .= '<tr><td>'.$topic1.'</td><td>'.$ratting1.'</td></tr>';
$total_ratting1 = $total_ratting1 + $ratting1;
}
}


$sel_give=mysqli_query($conn,"select * from wob where 1=1 and type='Give' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_give)>>0){ 
$output2='';
$total_ratting2=0;
$SNo2=0;
while($rows_give=mysqli_fetch_array($sel_give))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_give['id'];
$topic2=$rows_give['topic'];
$ratting2=$rows_give['ratting'];
$output2 .= '<tr><td>'.$topic2.'</td><td>'.$ratting2.'</td></tr>';
$total_ratting2 = $total_ratting2 + $ratting2;
}
}

$sel_finance=mysqli_query($conn,"select * from wob where 1=1 and type='WOL Finance' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_finance)>>0){ 
$output3='';
$total_ratting3=0;
$SNo3=0;
while($rows_finance=mysqli_fetch_array($sel_finance))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_finance['id'];
$topic3=$rows_finance['topic'];
$ratting3=$rows_finance['ratting'];
$output3 .= '<tr><td>'.$topic3.'</td><td>'.$ratting3.'</td></tr>';
$total_ratting3 = $total_ratting3 + $ratting3;
}
}

$sel_growth=mysqli_query($conn,"select * from wob where 1=1 and type='Growth' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_growth)>>0){ 
$output4='';
$total_ratting4=0;
$SNo4=0;
while($rows_growth=mysqli_fetch_array($sel_growth))
{ 
$SNo4=$SNo4+1;
$user_id4=$rows_growth['id'];
$topic4=$rows_growth['topic'];
$ratting4=$rows_growth['ratting'];
$output4 .= '<tr><td>'.$topic4.'</td><td>'.$ratting4.'</td></tr>';
$total_ratting4 = $total_ratting4 + $ratting4;
}
}

$sel_spiritual=mysqli_query($conn,"select * from wob where 1=1 and type='Spiritual' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_spiritual)>>0){ 
$output5='';
$total_ratting5=0;
$SNo5=0;
while($rows_spiritual=mysqli_fetch_array($sel_spiritual))
{ 
$SNo5=$SNo5+1;
$user_id5=$rows_spiritual['id'];
$topic5=$rows_spiritual['topic'];
$ratting5=$rows_spiritual['ratting'];
$output5 .= '<tr><td>'.$topic5.'</td><td>'.$ratting5.'</td></tr>';
$total_ratting5 = $total_ratting5 + $ratting5;
}
}

$sel_celebration=mysqli_query($conn,"select * from wob where 1=1 and type='Celebration' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_celebration)>>0){ 
$output6='';
$total_ratting6=0;
$SNo6=0;
while($rows_celebration=mysqli_fetch_array($sel_celebration))
{ 
$SNo6=$SNo6+1;
$user_id6=$rows_celebration['id'];
$topic6=$rows_celebration['topic'];
$ratting6=$rows_celebration['ratting'];
$output6 .= '<tr><td>'.$topic6.'</td><td>'.$ratting6.'</td></tr>';
$total_ratting6 = $total_ratting6 + $ratting6;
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
<h6 class="wol-title">Wheel of Life - <span><?=round($rows_wol['WOLavg'],2); ?></span></h6>
<hr />
<div class="col-md-3">
<div class="card bg-a579d5">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Family</div> 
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
<a href="manage-operation.php?type=Family" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_family)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_family)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead>
<tr>
<th>Family</th>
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

<div class="col-md-3">
<div class="card  bg-ff6771">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Health</div> 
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
<a href="manage-operation.php?type=Health" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_health)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_health)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Health</th>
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


<div class="col-md-3">
<div class="card  bg-3999fb">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Give</div> 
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
<a href="manage-operation.php?type=Give" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_give)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_give)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Give</th>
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

<div class="col-md-3">
<div class="card  bg-86e1fb">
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
<a href="manage-operation.php?type=WOL Finance" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_finance)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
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
<div class="col-md-1"></div>
<div class="col-md-3">
<div class="card  bg-d561a5">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Growth</div> 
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
<a href="manage-operation.php?type=Growth" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_growth)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_growth)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Growth</th>
<th><?=round($total_ratting4/$SNo4,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output4; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-3">
<div class="card  bg-7cd982">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Spiritual</div> 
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
<a href="manage-operation.php?type=Spiritual" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_spiritual)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_spiritual)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Spiritual</th>
<th><?=round($total_ratting5/$SNo5,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output5; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>
<div class="col-md-3">
<div class="card  bg-ffad6e">
<div class="page-breadcrumb d-none d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Celebration</div> 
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
<a href="manage-operation.php?type=Celebration" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_celebration)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_celebration)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Celebration</th>
<th><?=round($total_ratting6/$SNo6,2); ?></th>
</tr>
</thead>
<tbody>
<?=$output6; ?>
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