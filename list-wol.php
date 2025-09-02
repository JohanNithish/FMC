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

$sel_family=mysqli_query($conn,"select * from wob where 1=1 and type='Family' and category='' and mobile='$tmobile' order by id asc"); 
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


$sel_system=mysqli_query($conn,"select count(*) as TotalRows, COALESCE(sum(ratting),0) as TotalSystemRatting from wob where 1=1 and type='Family' and category='$topic' and mobile='$tmobile' order by id asc"); 
$rowsystem = mysqli_fetch_array($sel_system);
$CountSystemt = $rowsystem['TotalRows'];
$TotalSysemtRatting = $rowsystem['TotalSystemRatting'];
if($CountSystemt >> 0){
$System_ratting = round($TotalSysemtRatting/$CountSystemt,2);
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Family&category='.$topic.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Family&category='.$topic.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $System_ratting;
}
}

$sel_health=mysqli_query($conn,"select * from wob where 1=1 and type='Health' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system1=mysqli_query($conn,"select count(*) as TotalRows1, COALESCE(sum(ratting),0) as TotalSystemRatting1 from wob where 1=1 and type='Health' and category='$topic1' and mobile='$tmobile' order by id asc"); 
$rowsystem1 = mysqli_fetch_array($sel_system1);
$CountSystemt1 = $rowsystem1['TotalRows1'];
$TotalSysemtRatting1 = $rowsystem1['TotalSystemRatting1'];
if($CountSystemt1 >> 0){
$System_ratting1 = round($TotalSysemtRatting1/$CountSystemt1,2);
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Health&category='.$topic1.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting1=$ratting1;	
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Health&category='.$topic1.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output1 .= '<tr><td>'.$topic1.'</td><td>'.$ratting1.'</td></tr>';
$total_ratting1 = $total_ratting1 + $System_ratting1;
}
}


$sel_give=mysqli_query($conn,"select * from wob where 1=1 and type='Give' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system2=mysqli_query($conn,"select count(*) as TotalRows2, COALESCE(sum(ratting),0) as TotalSystemRatting2 from wob where 1=1 and type='Give' and category='$topic2' and mobile='$tmobile' order by id asc"); 
$rowsystem2 = mysqli_fetch_array($sel_system2);
$CountSystemt2 = $rowsystem2['TotalRows2'];
$TotalSysemtRatting2 = $rowsystem2['TotalSystemRatting2'];
if($CountSystemt2 >> 0){
$System_ratting2 = round($TotalSysemtRatting2/$CountSystemt2,2);
$ratting2 = $System_ratting2.'<a href="manage-system-category.php?type=Give&category='.$topic2.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting2=$ratting2;	
$ratting2 = $System_ratting2.'<a href="manage-system-category.php?type=Give&category='.$topic2.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}


$output2 .= '<tr><td>'.$topic2.'</td><td>'.$ratting2.'</td></tr>';
$total_ratting2 = $total_ratting2 + $System_ratting2;
}
}

$sel_finance=mysqli_query($conn,"select * from wob where 1=1 and type='WOL Finance' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system3=mysqli_query($conn,"select count(*) as TotalRows3, COALESCE(sum(ratting),0) as TotalSystemRatting3 from wob where 1=1 and type='WOL Finance' and category='$topic3' and mobile='$tmobile' order by id asc"); 
$rowsystem3 = mysqli_fetch_array($sel_system3);
$CountSystemt3 = $rowsystem3['TotalRows3'];
$TotalSysemtRatting3 = $rowsystem3['TotalSystemRatting3'];
if($CountSystemt3 >> 0){
$System_ratting3 = round($TotalSysemtRatting3/$CountSystemt3,2);
$ratting3 = $System_ratting3.'<a href="manage-system-category.php?type=WOL Finance&category='.$topic3.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting3=$ratting3;	
$ratting3 = $System_ratting3.'<a href="manage-system-category.php?type=WOL Finance&category='.$topic3.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output3 .= '<tr><td>'.$topic3.'</td><td>'.$ratting3.'</td></tr>';
$total_ratting3 = $total_ratting3 + $System_ratting3;
}
}

$sel_growth=mysqli_query($conn,"select * from wob where 1=1 and type='Growth' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system4=mysqli_query($conn,"select count(*) as TotalRows4, COALESCE(sum(ratting),0) as TotalSystemRatting4 from wob where 1=1 and type='Growth' and category='$topic4' and mobile='$tmobile' order by id asc"); 
$rowsystem4 = mysqli_fetch_array($sel_system4);
$CountSystemt4 = $rowsystem4['TotalRows4'];
$TotalSysemtRatting4 = $rowsystem4['TotalSystemRatting4'];
if($CountSystemt4 >> 0){
$System_ratting4 = round($TotalSysemtRatting4/$CountSystemt4,2);
$ratting4 = $System_ratting4.'<a href="manage-system-category.php?type=Growth&category='.$topic4.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting4=$ratting4;	
$ratting4 = $System_ratting4.'<a href="manage-system-category.php?type=Growth&category='.$topic4.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}


$output4 .= '<tr><td>'.$topic4.'</td><td>'.$ratting4.'</td></tr>';
$total_ratting4 = $total_ratting4 + $System_ratting4;
}
}

$sel_spiritual=mysqli_query($conn,"select * from wob where 1=1 and type='Spiritual' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system5=mysqli_query($conn,"select count(*) as TotalRows5, COALESCE(sum(ratting),0) as TotalSystemRatting5 from wob where 1=1 and type='Spiritual' and category='$topic5' and mobile='$tmobile' order by id asc"); 
$rowsystem5 = mysqli_fetch_array($sel_system5);
$CountSystemt5 = $rowsystem5['TotalRows5'];
$TotalSysemtRatting5 = $rowsystem5['TotalSystemRatting5'];
if($CountSystemt5 >> 0){
$System_ratting5 = round($TotalSysemtRatting5/$CountSystemt5,2);
$ratting5 = $System_ratting5.'<a href="manage-system-category.php?type=Spiritual&category='.$topic5.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting5=$ratting5;	
$ratting5 = $System_ratting5.'<a href="manage-system-category.php?type=Spiritual&category='.$topic5.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output5 .= '<tr><td>'.$topic5.'</td><td>'.$ratting5.'</td></tr>';
$total_ratting5 = $total_ratting5 + $System_ratting5;
}
}

$sel_celebration=mysqli_query($conn,"select * from wob where 1=1 and type='Celebration' and category='' and mobile='$tmobile' order by id asc"); 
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

$sel_system6=mysqli_query($conn,"select count(*) as TotalRows6, COALESCE(sum(ratting),0) as TotalSystemRatting6 from wob where 1=1 and type='Celebration' and category='$topic6' and mobile='$tmobile' order by id asc"); 
$rowsystem6 = mysqli_fetch_array($sel_system6);
$CountSystemt6 = $rowsystem6['TotalRows6'];
$TotalSysemtRatting6 = $rowsystem6['TotalSystemRatting6'];
if($CountSystemt6 >> 0){
$System_ratting6 = round($TotalSysemtRatting6/$CountSystemt6,2);
$ratting6 = $System_ratting6.'<a href="manage-system-category.php?type=Celebration&category='.$topic6.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting6=$ratting6;	
$ratting6 = $System_ratting6.'<a href="manage-system-category.php?type=Celebration&category='.$topic6.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output6 .= '<tr><td>'.$topic6.'</td><td>'.$ratting6.'</td></tr>';
$total_ratting6 = $total_ratting6 + $System_ratting6;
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
<h6 class="wol-title  pt-5">Wheel of Life - <span><?=round($rows_wol['WOLavg'],2); ?></span></h6>
<hr />
<div class="col-md-3 mob-spc wow fadeInUp">
<div class="card bg-theme bdr-theme">
<div class="page-breadcrumb d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_family) == 0){  ?>Family<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Family</th>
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

<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="0.2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_health) == 0){  ?>Health<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Health</th>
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

<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="0.4s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_give) == 0){  ?>Give<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Give</th>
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

<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="0.6s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_finance) == 0){  ?>Finance<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Finance</th>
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

<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="0.8s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_growth) == 0){  ?>Growth<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Growth</th>
<th class="text-center"><?=round($total_ratting4/$SNo4,2); ?></th>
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

<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="1s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_spiritual) == 0){  ?>Spiritual<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Spiritual</th>
<th class="text-center"><?=round($total_ratting5/$SNo5,2); ?></th>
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
<div class="col-md-3 mob-spc wow fadeInUp" data-wow-delay="1.2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_celebration) == 0){  ?>Celebration<? } ?></div> 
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
<thead class="tbl-dark">
<tr>
<th class="text-center">Celebration</th>
<th class="text-center"><?=round($total_ratting6/$SNo6,2); ?></th>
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