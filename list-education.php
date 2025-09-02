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
$Type=$_GET['type'];
$ikigai=$_GET['ikigai'];
if($ikigai=='Excellence'){
$subqury=" and excellence!=''";
}
elseif($ikigai=='Market Need'){
$subqury=" and market_need!=''";
}else{
$subqury=" and passion!=''";	
$ikigai='Passion';
}
$sel_education=mysqli_query($conn,"select * from about where 1=1 and type='Education' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_education)>>0){ 
$output='';
$total_ratting=0;
$SNo=0;
while($rows_education=mysqli_fetch_array($sel_education))
{ 
$SNo=$SNo+1;
$user_id=$rows_education['id'];
$about_from=$rows_education['about_from'];
$about_to=$rows_education['about_to'];
$what=$rows_education['what'];
$output .= '<tr><td>'.$about_from.'</td><td>'.$about_to.'</td><td>'.$what.'</td></tr>';
}
}

$sel_ikigai=mysqli_query($conn,"select * from about where 1=1 and type='Ikigai'  and mobile='$tmobile' $subqury order by id asc"); 
if(mysqli_num_rows($sel_ikigai)>>0){ 
$output1='';
$SNo1=0;
while($rows_ikigai=mysqli_fetch_array($sel_ikigai))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_ikigai['id'];
$passion=$rows_ikigai['passion'];
$excellence=$rows_ikigai['excellence'];
$market_need=$rows_ikigai['market_need'];
if($ikigai=='Excellence'){
$output1 .= '<tr><td>'.$excellence.'</td></tr>';
}elseif($ikigai=='Market Need'){
$output1 .= '<tr><td>'.$market_need.'</td></tr>';
}
else{
	$output1 .= '<tr><td>'.$passion.'</td></tr>';
}

}
}

$sel_business=mysqli_query($conn,"select * from about where 1=1 and type='Business'  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_business)>>0){ 
$output2='';
$SNo2=0;
while($rows_business=mysqli_fetch_array($sel_business))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_business['id'];
$about_from=$rows_business['about_from'];
$about_to=$rows_business['about_to'];
$what=$rows_business['what'];
$years=$rows_business['years'];
$why_you_quit=$rows_business['why_you_quit'];
$output2 .= '<tr><td>'.$about_from.'</td><td>'.$about_to.'</td><td>'.$years.'</td><td>'.$what.'</td><td>'.$why_you_quit.'</td></tr>';
}
}


$sel_family=mysqli_query($conn,"select * from about where 1=1 and type='Family'  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_family)>>0){ 
$output3='';
$SNo3=0;
while($rows_family=mysqli_fetch_array($sel_family))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_family['id'];
$who=$rows_family['who'];
$what=$rows_family['what'];
$output3 .= '<tr><td>'.$who.'</td><td>'.$what.'</td></tr>';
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
 <div class="text-uppercase khm-head">Education</div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-education.php?type=Education" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_education)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_education)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">From</th>
<th class="text-center">To</th>
<th class="text-center">What</th>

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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".6s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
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
<a href="manage-family.php?type=Family" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_family)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_family)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Who</th>
<th class="text-center">What</th>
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


<div class="col-md-8 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Business</div> 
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
<a href="manage-business.php?type=Business" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_business)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_business)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">From</th>
<th class="text-center">To</th>
<th class="text-center">Years / Months</th>
<th class="text-center">What</th>
<th class="text-center">Why you Quit</th>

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