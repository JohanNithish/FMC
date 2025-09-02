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
$sel_ecos=mysqli_query($conn,"select avg(ratting) as Ecoavg from wob where 1=1 and (type='Eco System' or type='Branding')  and mobile='$tmobile' order by id asc");
$rows_ecos=mysqli_fetch_array($sel_ecos);

$sel_ecosystem=mysqli_query($conn,"select * from wob where 1=1 and type='Eco System' and category=''  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_ecosystem)>>0){ 
$output='';
$total_ratting=0;
$SNo=0;
while($row_ecosystem=mysqli_fetch_array($sel_ecosystem))
{ 
$SNo=$SNo+1;
$user_id=$row_ecosystem['id'];
$topic=$row_ecosystem['topic'];
$ratting=$row_ecosystem['ratting'];

$sel_system=mysqli_query($conn,"select count(*) as TotalRows, COALESCE(sum(ratting),0) as TotalSystemRatting from wob where 1=1 and type='Eco System' and category='$topic' and mobile='$tmobile' order by id asc"); 
$rowsystem = mysqli_fetch_array($sel_system);
$CountSystemt = $rowsystem['TotalRows'];
$TotalSysemtRatting = $rowsystem['TotalSystemRatting'];
if($CountSystemt >> 0){
$System_ratting = round($TotalSysemtRatting/$CountSystemt,2);
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Eco System&category='.$topic.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting.'<a href="manage-system-category.php?type=Eco System&category='.$topic.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $System_ratting;
}
}


$sel_branding=mysqli_query($conn,"select * from wob where 1=1 and type='Branding' and category='' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_branding)>>0){ 
$output1='';
$total_ratting1=0;
$SNo1=0;
while($rows_branding=mysqli_fetch_array($sel_branding))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_branding['id'];
$topic1=$rows_branding['topic'];
$ratting1=$rows_branding['ratting'];

$sel_system1=mysqli_query($conn,"select count(*) as TotalRows1, COALESCE(sum(ratting),0) as TotalSystemRatting1 from wob where 1=1 and type='Branding' and category='$topic1' and mobile='$tmobile' order by id asc"); 
$rowsystem1 = mysqli_fetch_array($sel_system1);
$CountSystemt1 = $rowsystem1['TotalRows1'];
$TotalSysemtRatting1 = $rowsystem1['TotalSystemRatting1'];
if($CountSystemt1 >> 0){
$System_ratting1 = round($TotalSysemtRatting1/$CountSystemt1,2);
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Branding&category='.$topic1.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting1=$ratting1;	
$ratting1 = $System_ratting1.'<a href="manage-system-category.php?type=Branding&category='.$topic1.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output1 .= '<tr><td>'.$topic1.'</td><td>'.$ratting1.'</td></tr>';
$total_ratting1 = $total_ratting1 + $System_ratting1;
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
<h6 class="wol-title pt-5">ECO System - <span><?=round($rows_ecos['Ecoavg'],2); ?></span></h6>
<hr />
<div class="col-md-6 mob-spc wow fadeInUp">
<div class="card bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_ecosystem)==0){  ?>ECO System<? } ?></div> 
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
<a href="manage-operation.php?type=Eco System" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_ecosystem)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_ecosystem)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Eco System</th>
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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_branding)==0){  ?>Branding<? } ?></div> 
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
<a href="manage-operation.php?type=Branding" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_branding)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_branding)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Branding</th>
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


</div>

<?php
}
include 'template.php';
?>