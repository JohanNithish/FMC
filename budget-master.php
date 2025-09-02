<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$UserName = $_SESSION['USERNAME'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($Submit=='Save')
{
$select_same=mysqli_query($conn,"select * from budget_master where mobile='$MobileNo' and category_name='$category_name' and type='$type'");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$insert_budget=mysqli_query($conn,"insert budget_master set mobile='$MobileNo', type='$type', category_name='$category_name', created_datetime='$currentTime'");
if($insert_budget)
{
$msg = 'Category Added Successfully';
header('Location:budget-master.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Already exists!!!';
}

}

if($Submit=='Update'){
 $select_same=mysqli_query($conn,"select * from budget_master where mobile='$MobileNo' and  category_name='$category_name' and type='$type' and id!= '$MenuId' ");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$update_budget=mysqli_query($conn,"update budget_master set   type='$type', category_name='$category_name' where id='$MenuId' ");

if($update_budget)
{
$msg = 'Category Updated Successfully';
header('Location:budget-master.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Already exists!!!';
}
}

if($Filter=='Submit')
{
if($Type !=''){
$subqry .= " and type='$Type'";
}
}



if($act=='delete' && $id>0) 
{

$delete_budget = mysqli_query($conn,"delete from budget_master where id ='$ID' and mobile='$MobileNo' ");
if($delete_budget)
{
$alert_msg = 'Category Deleted Successfully';
header('Location:budget-master.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:budget-master.php?alert_msg='.$alert_msg);
}
}


$currentTime = date('Y-m-d H:i:s');

$select_count=mysqli_query($conn,"select * from budget_master where mobile='$MobileNo' $subqry order by id  desc ");
$count_num = mysqli_num_rows($select_count);
?>

<style>
.ml-2{
	margin-left: 0.7rem;
}
</style>

<!-- <div class="page-breadcrumb  d-sm-flex align-items-center mb-3">
 <div class="text-uppercase khm-head">Group List </div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">

</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">

<button type="button" class="kht-group-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)"><i class="fadeIn animated bx bx-group ft-25"></i></button>
<a href="add-khm.php" class="kht-btn btn btn-primary"><i class="fadeIn animated bx bx-task ft-25"></i></a>

</div>
</div>
</div>
<hr/> -->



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
<? if($alert_msg !=''){ ?>
<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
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


<? if($count_num !=0 ){ ?>
<div class="row justify-content-center">
<div class="card col-lg-8 wow fadeInUp">
	<form action="#" class="wow fadeInLeft animated" method="post" style="visibility: visible;">
<div class="row">

<div class="col-md-2 mb-20">
<label class="form-label">Select Type</label>
<select class="form-select" name="Type" required="">
<option value="" <? if($Type == ''){ echo "selected"; }?>>Select</option>
<option value="Income" <? if($Type == 'Income'){ echo "selected";  }?>>Income</option>
<option value="Expense" <? if($Type == 'Expense'){ echo "selected";  }?>>Expense</option>
<option value="Others" <? if($Type == 'Others'){ echo "selected";  }?>>Others</option>
<!-- <option value="My Asset" <? if($Type == 'My Asset'){ echo "selected";  }?>>My Asset</option> -->
	
</select>
</div>


<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-5" name="Filter" value="Submit">

</div>
</div> 
</form>
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>#</th>
<th class="text-center">Type</th>
<th class="text-center">Category</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_traffic=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$budget_id=$row_traffic['id'];
$type=$row_traffic['type'];
$category_name=$row_traffic['category_name'];
$status=$row_traffic['status'];

$sel_budgets=mysqli_query($conn,"select * from budget_wallet where 1=1 and mobile='$MobileNo' and category='$category_name' order by id asc"); 


$Countbudget = mysqli_num_rows($sel_budgets);

?>
<tr>

<td style="width: 5%;"><?=$SNo; ?></td>
<td><?=$type; ?></td>
<td><?=$category_name; ?></td>
<td style="width: 20%;">
<div class="d-flex order-actions">

<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$budget_id; ?>)"><i class="bx bxs-edit"></i></a>
<? if($Countbudget == 0){?>
<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='budget-master.php?act=delete&id=<?=$budget_id ?> ' }"><i class="bx bxs-trash"></i></a><? } ?>
</div>
</td>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<? } else{
  echo "No Records Found";
} ?>

</div>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card bg-theme-li border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>
<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=budget_master",
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
