<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
$Type = $_GET['type'];
$ID=$_GET['id'];
$ACT=$_GET['act'];
$Group=$_GET['group'];
if($Type !='')
{
$subqry = "and type='$Type'";
}else{
$Type="Pillars";	
$subqry = "and type='$Type'";
}
 
$sel_hr=mysqli_query($conn,"select * from hr where type='$Type' and group_name='$Group' and mobile='$tmobile' order by id asc"); 
$Counthr = mysqli_num_rows($sel_hr);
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

</div>
<div class="row justify-content-center">
<div class="col-md-8 mt-5 mob-spc  wow fadeInUp">
<div class="card">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><?=$Type; ?><i class="lni lni-chevron-right fs-6"></i><small><?=$Group; ?></small></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto ">
<div class="col">
<div class="ms-auto">
<div class="col">
	<a href="list-hr.php?type=<?=$Type; ?>" class="btn btn-danger">Back</a>
</div>
</div>
</div>
</div>
</div>

<? if(mysqli_num_rows($sel_hr)>>0){  ?>
<div class="row card-body pb-1 pt-1 ">

<div class="card-body col-lg-4 pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>

<th style="width:30%;">Topic</th>
<th class="">Description</th>
</tr> 
</thead>
<tbody>
	<? 
while($row_hr=mysqli_fetch_array($sel_hr)){ 
$SNo = $SNo + 1; 
$topic=$row_hr['topic'];
$description=$row_hr['description'];

?>
<tr>
<td>
<?=$topic;?>
</td>
<td>
<?=$description;?>
</td>
</tr>

	<?  } ?>
</tbody>
</table>
</div>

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