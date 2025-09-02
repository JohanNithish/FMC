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
$sel_emi=mysqli_query($conn,"select * from about where 1=1 and type='EMI' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_emi)>>0){ 
$output='';
$SNo=0;
$total_amount=0;
while($rows_emi=mysqli_fetch_array($sel_emi))
{ 
$SNo=$SNo+1;
$user_id=$rows_emi['id'];
$where=$rows_emi['abt_where'];
$how_much=$rows_emi['how_much'];
$years=$rows_emi['years'];
$output .= '<tr><td>'.$where.'</td><td>'.$how_much.'</td><td>'.$years.'</td></tr>';
$total_amount = $total_amount + $how_much;
}
}

$sel_loans=mysqli_query($conn,"select * from about where 1=1 and type='Loans'  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_loans)>>0){ 
$output1='';
$SNo1=0;
$total_amount1=0;
while($rows_loans=mysqli_fetch_array($sel_loans))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_loans['id'];
$where=$rows_loans['abt_where'];
$how_much=$rows_loans['how_much'];
$years=$rows_loans['years'];
$output1 .= '<tr><td>'.$where.'</td><td>'.$how_much.'</td><td>'.$years.'</td></tr>';
$total_amount1 = $total_amount1 + $how_much;
}
}

$sel_income=mysqli_query($conn,"select * from about where 1=1 and type='Income Sources'  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_income)>>0){ 
$output2='';
$SNo2=0;
$total_amount2=0;
while($rows_income=mysqli_fetch_array($sel_income))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_income['id'];
$where=$rows_income['abt_where'];
$how_much=$rows_income['how_much'];
$output2 .= '<tr><td>'.$where.'</td><td>'.$how_much.'</td></tr>';
$total_amount2 = $total_amount2 + $how_much;
}
}


$sel_information=mysqli_query($conn,"select * from about where 1=1 and type='Information'  and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_information)>>0){ 
$output3='';
$SNo3=0;
while($rows_information=mysqli_fetch_array($sel_information))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_information['id'];
$question=$rows_information['question'];
$answer=$rows_information['answer'];
$output3 .= '<tr><td>'.$SNo3.' ) '.$question.'</td></tr><tr><td class="infor-ans">'.$answer.'</td></tr>';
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

<div class="col-md-4 mob-spc wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">EMI  - <span class="color-fa513a"> ₹<?=$total_amount; ?></span><br><span class="text-lowercase">(Per Months )</span></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-emi.php?type=EMI" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_emi)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_emi)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Where</th>
<th class="text-center">How Much</th>
<th class="text-center">Years / Months</th>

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

<div class="col-md-4 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Loans  - <span class="color-fa513a"> ₹<?=$total_amount1; ?></span><br><span class="text-lowercase">(Per Months )</span></div> 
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
<a href="manage-emi.php?type=Loans" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_loans)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_loans)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Where</th>
<th class="text-center">Hom Much</th>
<th class="text-center">Years / Months</th>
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

<div class="col-md-4 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Income Sources  - <span class="color-fa513a"> ₹<?=$total_amount2; ?></span><br><span class="text-lowercase">(Per Months )</span></div> 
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
<a href="manage-emi.php?type=Income Sources" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_income)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_income)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Where</th>
<th class="text-center">How Much</th>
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

<div class="col-md-8 mob-spc wow fadeInUp" data-wow-delay=".6s">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head">Information</div> 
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
<a href="manage-information.php?type=Information" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_information)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_information)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Question & Answer</th>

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