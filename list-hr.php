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

if($ACT != ''){
	 $delete_hr = mysqli_query($conn,"delete from hr where group_name ='$Group' and type='$Type' and mobile='$tmobile' ");
	 
	 if($delete_hr){
	 	$msg = 'HR - JD Deleted Successfully';
	 }
	 else{
	 	$alert_msg = 'Could not able to delete try once again!!!';
	 }

}
$sel_hr=mysqli_query($conn,"select * from hr where 1=1 $subqry and mobile='$tmobile'  group by group_name order by id asc"); 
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
<div class="row">
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap align-items-center title-wob">
<a href="list-hr.php?type=Pillars" class="wow fadeInLeft btn btn<? if($Type!='Pillars'){?>-outline<?}?>-secondary padx-5 radius-10">Pillars </a>

<a href="list-hr.php?type=Technical Staff" class="wow fadeInLeft btn btn<? if($Type!='Technical Staff'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".2s">Technical Staff </a>

<a href="list-hr.php?type=Supporters" class="wow fadeInLeft btn btn<? if($Type!='Supporters'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".4s">Supporters </a>

</div>
</div>
</div>

<? if(mysqli_num_rows($sel_hr)>>0){  ?>

<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card bg-theme bdr-theme bdr-theme wow fadeInDown">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>#</th>
<th class="text-center">Topic Name</th>
<th class="text-center">Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_hr=mysqli_fetch_array($sel_hr)){ 
$SNo = $SNo + 1; 
$topic=$row_hr['topic'];
$group_name=$row_hr['group_name'];
$description=$row_hr['description'];
$created_datetime=$row_wop['created_datetime'];
?>
<tr>

<td class="w-10"><a href="add-hr.php?type=<?=$Type; ?>&group=<?=$group_name; ?>" class="color-a"> <?=$SNo; ?></a></td>
<td><a href="add-hr.php?type=<?=$Type; ?>&group=<?=$group_name; ?>" class="color-a"  ><?=$group_name; ?></a></td>
<td class="w-10">
<div class="d-flex order-actions">
	<a href="view-hr.php?type=<?=$Type; ?>&group=<?=$group_name; ?>" class="btn btn-add btn-sm"><i class="lni lni-eye"></i></a>
<a href="add-hr.php?type=<?=$Type; ?>&group=<?=$group_name; ?>" class="btn btn-add btn-sm ms-2"><i class="bx bxs-edit"></i></a>
<a href="#" onclick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-hr.php?type=<?=$Type;?>&group=<?=$group_name; ?>&act=delete' }" data-toggle="modal" data-target="#customer2" class="btn btn-add btn-sm ms-2"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>


<? }else{ echo "<p class=\"mt-3\">No Records Found<p>"; }  ?>


</div>

<?php
}
include 'template.php';
?>