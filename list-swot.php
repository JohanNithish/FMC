<?php
function main(){ 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
//ajax status activation ends
$sel_strengths=mysqli_query($conn,"select * from swot where 1=1 and type='Strengths' and mobile='$tmobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_strengths)>>0){ 
$output='';
$SNo=0;
while($rows_stengths=mysqli_fetch_array($sel_strengths))
{ 
$SNo=$SNo+1;
$user_id=$rows_stengths['id'];
$topic=$rows_stengths['topic'];
$output .= '<p class="mb-1 ds-flex"><img src="assets/images/Our/strength.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}

$sel_week=mysqli_query($conn,"select * from swot where 1=1 and type='Weaknesses' and mobile='$tmobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_week)>>0){ 
$output1='';
$SNo=0;
while($rows_week=mysqli_fetch_array($sel_week))
{ 
$SNo=$SNo+1;
$user_id=$rows_week['id'];
$topic=$rows_week['topic'];
$output1 .= '<p class="mb-1 ds-flex"><img src="assets/images/Our/weakness.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}

$sel_opp=mysqli_query($conn,"select * from swot where 1=1 and type='Opportunities' and mobile='$tmobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_opp)>>0){ 
$output2='';
$SNo=0;
while($rows_opp=mysqli_fetch_array($sel_opp))
{ 
$SNo=$SNo+1;
$user_id=$rows_opp['id'];
$topic=$rows_opp['topic'];
$output2 .= '<p class="mb-1 ds-flex"><img src="assets/images/Our/oppurtun.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}


$sel_threats=mysqli_query($conn,"select * from swot where 1=1 and type='Threats' and mobile='$tmobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_threats)>>0){ 
$output3='';
$SNo=0;
while($rows_threats=mysqli_fetch_array($sel_threats))
{ 
$SNo=$SNo+1;
$user_id=$rows_threats['id'];
$topic=$rows_threats['topic'];
$output3 .= '<p class="mb-1 ds-flex"><img src="assets/images/Our/threats.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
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

<div class="col-md-6  mb-2 mob-spc wow fadeInLeft">
<div class="pad-tb-50 strength bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class="khm-head">Strength</span><span class="bottom-0 streopp">S</span><a href="manage-swot.php?type=Strengths" class=""><? if(mysqli_num_rows($sel_strengths)>>0){  ?> <i class="fadeIn animated bx bx-pencil swot-edit-icon"></i>
<? }else{ ?> <img src="assets/images/Our/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_strengths)>>0){  ?>
<a href="manage-sort-swot.php?type=Strengths" class="">
<i class="fadeIn animated bx bx-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 


</div>
<? if(mysqli_num_rows($sel_strengths)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsives mb-8 pr-35">
<?=$output; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc wow fadeInRight" data-wow-delay="0.7s">
<div class="pad-tb-50 week bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase "><span class="khm-head">Weakness</span><span class="bottom-0 weekthreats">W</span><a href="manage-swot.php?type=Weaknesses" class=""><? if(mysqli_num_rows($sel_week)>>0){  ?> <i class="fadeIn animated bx bx-pencil swot-edit-icon"></i><? }else{ ?> <img src="assets/images/Our/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_week)>>0){  ?>
<a href="manage-sort-swot.php?type=Weaknesses" class="">
<i class="fadeIn animated bx bx-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>

</div> 

</div>
<? if(mysqli_num_rows($sel_week)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsives mb-8 ">
<?=$output1; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc wow fadeInLeft" data-wow-delay="0.7s">
<div class="pad-tb-50 oppert bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class=" khm-head">Opportunities</span><span class="top-0 streopp">O</span><a href="manage-swot.php?type=Opportunities" class=""><? if(mysqli_num_rows($sel_opp)>>0){  ?> <i class="fadeIn animated bx bx-pencil swot-edit-icon"></i><? }else{ ?> <img src="assets/images/Our/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_opp)>>0){  ?>
<a href="manage-sort-swot.php?type=Opportunities" class="">
<i class="fadeIn animated bx bx-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 


</div>
<? if(mysqli_num_rows($sel_opp)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsives pr-35">

<?=$output2; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc wow fadeInRight" >
<div class="pad-tb-50 pl-50s threats bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class=" khm-head">Threats</span><span class="top-0 weekthreats">T</span><a href="manage-swot.php?type=Threats" class=""><? if(mysqli_num_rows($sel_threats)>>0){  ?> <i class="fadeIn animated bx bx-pencil swot-edit-icon"></i><? }else{ ?> <img src="assets/images/Our/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_threats)>>0){  ?>
<a href="manage-sort-swot.php?type=Threats" class="">
<i class="fadeIn animated bx bx-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 

</div>
<? if(mysqli_num_rows($sel_threats)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsivess">
<?=$output3; ?>
</div>
</div><? } ?>
</div>
</div>

</div>

<?php
}
include 'template.php';
?>