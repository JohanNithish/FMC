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

$sel_passion=mysqli_query($conn,"select * from about where 1=1 and type='Ikigai' and mobile='$tmobile' and passion!='' order by id asc"); 
if(mysqli_num_rows($sel_passion)>>0){ 
$output='';
$total_ratting=0;
$SNo=0;
while($rows_passion=mysqli_fetch_array($sel_passion))
{ 
$SNo=$SNo+1;
$user_id=$rows_passion['id'];
$passion=$rows_passion['passion'];
$output .= '<tr><td>'.$passion.'</td></tr>';
}
}

$sel_excellence=mysqli_query($conn,"select * from about where 1=1 and type='Ikigai'  and mobile='$tmobile' and excellence!='' order by id asc"); 
if(mysqli_num_rows($sel_excellence)>>0){ 
$output1='';
$SNo1=0;
while($rows_excellence=mysqli_fetch_array($sel_excellence))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_excellence['id'];
$excellence=$rows_excellence['excellence'];
$output1 .= '<tr><td>'.$excellence.'</td></tr>';
}
}

$sel_market_need=mysqli_query($conn,"select * from about where 1=1 and type='Ikigai' and market_need!='' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_market_need)>>0){ 
$output2='';
$SNo2=0;
while($rows_market_need=mysqli_fetch_array($sel_market_need))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_market_need['id'];
$market_need=$rows_market_need['market_need'];
$output2 .= '<tr><td>'.$market_need.'</td></tr>';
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

<div class="col-md-6 mob-spc wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<? if(mysqli_num_rows($sel_passion)==0){  ?><div class="text-uppercase khm-head">Passion</div> <?}?>
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-ikigai.php?type=Ikigai&ikigai=Passion" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_passion)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_passion)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Passion</th>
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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card ">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<? if(mysqli_num_rows($sel_excellence)==0){  ?><div class="text-uppercase khm-head">Excellence</div> <?}?>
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
<a href="manage-ikigai.php?type=Ikigai&ikigai=Excellence" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_excellence)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>


<div class="card-body pb-1 pt-1">

<? if(mysqli_num_rows($sel_excellence)>>0){  ?>
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Excellence</th>
</tr>
</thead>
<tbody>
<?=$output1; ?>
</tbody>
</table>
</div><? } ?>
</div>
</div>
</div>


<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<? if(mysqli_num_rows($sel_market_need)==0){  ?><div class="text-uppercase khm-head">Market Need</div><?}?>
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
<a href="manage-ikigai.php?type=Ikigai&ikigai=Market Need" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_market_need)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_market_need)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Market Need</th>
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


</div>

<?php
}
include 'template.php';
?>