<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Days = $_GET['day'];
if($Days !='')
{
$subqry = "and day='$Days'";
}else{
$Days = date('l');
if($Days=='Sunday'){
$Days="Monday";	
}
$subqry = "and day='$Days'";
}

$tmobile = $_SESSION['PHNUMBER'];
$sel_monday=mysqli_query($conn,"select * from infinite where 1=1 $subqry and mobile='$tmobile' order by id asc"); 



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
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap align-items-center title-wob">
<a href="infinites.php?day=Monday" class="wow fadeInLeft btn btn<? if($Days!='Monday'){?>-outline<?}?>-secondary  padx-5 radius-10" >Monday </a>

<a href="infinites.php?day=Tuesday" class="wow fadeInLeft btn btn<? if($Days!='Tuesday'){?>-outline<?}?>-secondary  padx-5 radius-10" data-wow-delay=".2s">Tuesday </a>

<a href="infinites.php?day=Wednesday" class="wow fadeInLeft btn btn<? if($Days!='Wednesday'){?>-outline<?}?>-secondary  padx-5 radius-10"data-wow-delay=".4s">Wednesday </a>

<a href="infinites.php?day=Thursday" class="wow fadeInLeft btn btn<? if($Days!='Thursday'){?>-outline<?}?>-secondary  padx-5 radius-10" data-wow-delay=".6s">Thursday </a>


<a href="infinites.php?day=Friday" class="wow fadeInLeft btn btn<? if($Days!='Friday'){?>-outline<?}?>-secondary  padx-5 radius-10" data-wow-delay=".8s">Friday </a>


<a href="infinites.php?day=Saturday" class="wow fadeInLeft btn btn<? if($Days!='Saturday'){?>-outline<?}?>-secondary  padx-5 radius-10" data-wow-delay="1s">Saturday </a>

</div>
</div>
</div>
<div class="col-md-12 mt-5 mob-spc wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><?=$Days; ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<div class="ms-auto">
<div class="col">
<a href="add-infinites.php?type=<?=$Days; ?>" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_monday)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div>
</div>
</div>
</div>
<div class="row card-body pb-1 pt-1 ">
<? 

	while($row_infinite=mysqli_fetch_array($sel_monday)){ 
$SNo = $SNo + 1; 
$session=$row_infinite['session'];
$day=$row_infinite['day'];
$from_time=$row_infinite['from_time'];
$to_time=$row_infinite['to_time'];
$Program=$row_infinite['program'];
$from_meridiem=$row_infinite['from_meridiem'];
$to_meridiem=$row_infinite['to_meridiem'];
$exp_program = explode(",", $Program);
?>
<div class="col-lg-3 pb-1 pt-1 wow fadeInUp" data-wow-delay=".<?=$SNo;?>s">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center"><?=$from_time ?><?=$from_meridiem; ?> - <?=$to_time ?><?=$to_meridiem;?></th>
</tr>
</thead>
<tbody>
<?
foreach($exp_program as $final_program){
echo '<tr><td>'.$final_program.'</td></tr>'; }
  ?></tbody>
</table>
</div>

</div>
	<? }  ?>
</div>

</div>
</div>



</div>

<?php
}
include 'template.php';
?>