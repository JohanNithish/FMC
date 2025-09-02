<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate= date('Y-m-d');

$Type=$_GET['type'];
$Month=$_GET['month'];
$Year=$_GET['year'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$AmountCount = count($amount);
for($i=0; $i<$AmountCount; $i++)
{
$BudgetDate=addslashes($budgetdate[$i]);
$Amount=addslashes($amount[$i]);
$Details=addslashes($details[$i]);
$Category=addslashes($category[$i]);
$Expense_category=addslashes($expense_category[$i]);


$insert_monthlyincome=mysqli_query($conn,"INSERT INTO budget_wallet set type = '$Type', mobile = '$tmobile', category='$Category', expense_category='$Expense_category',  amount='$Amount', details='$Details',budget_date='$BudgetDate', created_datetime='$currentTime'");
}

if($insert_monthlyincome)
{
$msg = $Type.' Added Successfully';
header('Location:budget-tracker-entry.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_operation = mysqli_query($conn,"delete from budget_wallet where type = '$Type' and mobile = '$tmobile' and monthname(budget_date) = '$Month' and Year(budget_date)='$Year'");

$tot_count = 0;
$AmountCount = count($amount);

for($i=0; $i<$AmountCount; $i++)
{
$BudgetDate=addslashes($budgetdate[$i]);
$Amount=addslashes($amount[$i]);
$Details=addslashes($details[$i]);
$Category=addslashes($category[$i]);
$Expense_category=addslashes($expense_category[$i]);

$update_monthlyincome=mysqli_query($conn,"INSERT INTO budget_wallet set type = '$Type', mobile = '$tmobile', category='$Category', expense_category='$Expense_category',  amount='$Amount', details='$Details',budget_date='$BudgetDate', created_datetime='$currentTime'");
}

if($update_monthlyincome)
{
$msg = $Type.' Updated Successfully';
header('Location:budget-tracker-entry.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$sel_values=mysqli_query($conn,"select * from budget_wallet where 1=1 and type = '$Type' and mobile='$tmobile' and monthname(budget_date) = '$Month' and Year(budget_date)='$Year'  order by id asc"); 
$Countexpenses = mysqli_num_rows($sel_values); 
if($Type=='Expense'){
$Grid=2;
}else{
$Grid=3;
}

?>
<style>
@media screen and (max-width:600px) {
<? if($Type == 'Long Term Expense'){ ?>
.col-ms-55{
	width: 50%;
}
.col-ms-35{
	width: 25%;
}
.col-ms-22{
	width: 15%;
}
#frm_scents{
	padding: 0px;
}
#Regular{
	padding-right: 0px;
}
.col-xl-7 {
	padding-right: 0px;
}
.pad-rm-0{
	padding-right: 0px;
}

.mft-13{
font-size: 12px;
padding: 0.375rem 2px;
text-align: center;
}
.col-ms-10{
	width: 10%;
} <? }else { ?>
.col-ms-55{
	width: 55%;
}
.col-xl-7 {
	padding-right: 0px;
}
.pad-rm-0{
	padding-right: 0px;
}
.col-ms-35{
	width: 35%;
}
.mft-13{
font-size: 13px;
padding: 0.375rem 2px;
text-align: center;
}
.col-ms-10{
	width: 10%;
}
<? } ?>
}
</style>
<body>
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label ">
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
<div class="row pad-rm-0 justify-content-center">

<div class="col-xl-10 ">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="budget-tracker-entry.php?type=<?=$Type; ?>" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countexpenses =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-2 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Date</label>
</div>

<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0"><? if($Type=='Expense'){ echo "Expense"; } else{ echo "Category"; }?></label>
</div>
<div class="col-md-2 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>
</div>
<div class="col-md-<?=$Grid; ?> col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Details</label>
</div>
<? if($Type=='Expense'){?>
<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Category</label>
</div><? } ?>
<div class="col-md-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-2 col-ms-35">
<input type="date" class="date-form mft-13 form-control" id="budgetdate1" name="budgetdate[]" value="<?=$currentDate; ?>" required>
</div>

<div class="col-md-<?=$Grid; ?> col-ms-55">
<select class="form-select" name="category[]" required="">
<option value="" selected>Select </option>	
<? $selcategory = mysqli_query($conn,"select * from budget_master where type='$Type' and mobile='$tmobile'");
while($row_category=mysqli_fetch_array($selcategory)){
?>
}
<option value="<?=$row_category['category_name']; ?>" <? if($row_category['category_name'] == '$category') {?>selected<? } ?>><?=$row_category['category_name']; ?></option>
<? } ?>
</select>
</div>

<div class="col-md-2 col-ms-35">
<input type="number" class="mft-13 form-control" id="amount" name="amount[]" placeholder="Rs." required>
</div>

<div class="col-md-<?=$Grid; ?> col-ms-35">
<input type="text" class="mft-13 form-control" id="details" name="details[]" placeholder="Details" required>
</div>
<? if($Type=='Expense'){?>
<div class="col-md-<?=$Grid; ?> col-ms-55">
<select class="form-select" name="expense_category[]" required="">
<option value="" selected>Select </option>	
<option value="Support" >Support</option>
<option value="Wealth" >Wealth</option>
<option value="Fix. Expense" >Fix. Expense</option>
<option value="Var. Expense" >Var. Expense</option>
<option value="Earning" >Earning</option>
<option value="Tax" >Tax</option>
</select>
</div>
<? } ?>
<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>

<? } else { ?>
<div class="row g-2 mt-1">
<div class="col-md-2 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Date</label>
</div>
<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0"><? if($Type=='Expense'){ echo "Expense"; } else{ echo "Category"; }?></label>
</div>
<div class="col-md-2 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>
</div>
<div class="col-md-<?=$Grid; ?> col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Details</label>
</div>
<? if($Type=='Expense'){?>
<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Category</label>
</div><? } ?>
<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<? 
$SNo = 0;
while($row_tracker=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$category=$row_tracker['category'];
$budget_date=$row_tracker['budget_date'];
$amount=$row_tracker['amount'];
$details=$row_tracker['details'];
?>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-2 col-ms-55">
<input type="date" class="date-form  mft-13 form-control" id="budgetdate" name="budgetdate[]" value="<?=$budget_date; ?>" placeholder="Date" required>
</div>

<div class="col-md-<?=$Grid; ?> col-ms-55">
<select class="form-select" name="category[]" required="">
<option value="" selected>Select </option>	
<? $selcategory = mysqli_query($conn,"select * from budget_master where type='$Type' and mobile='$tmobile'");
while($row_category=mysqli_fetch_array($selcategory)){
?>
}
<option value="<?=$row_category['category_name']; ?>" <? if($row_category['category_name'] == $category) {?>selected<? } ?>><?=$row_category['category_name']; ?></option>
<? } ?>
</select>
</div>

<div class="col-md-2 col-ms-35">
<input type="number" class="mft-13 form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" id="amount" name="amount[]" value="<?=$amount; ?>"  placeholder="Rs." required>
</div>
<div class="col-md-<?=$Grid; ?> col-ms-35">
<input type="text" class="mft-13 form-control" id="details" value="<?=$details; ?>" name="details[]" placeholder="Details" required>
</div>

<? if($Type=='Expense'){?>
<div class="col-md-<?=$Grid; ?> col-ms-55">
<select class="form-select" name="expense_category[]" required="">
<option value="" selected>Select </option>	
<option value="Support" <? if($row_tracker['expense_category'] == 'Support') {?>selected<? } ?>>Support</option>
<option value="Wealth" <? if($row_tracker['expense_category'] == 'Wealth') {?>selected<? } ?>>Wealth</option>
<option value="Fix. Expense" <? if($row_tracker['expense_category'] == 'Fix. Expense') {?>selected<? } ?>>Fix. Expense</option>
<option value="Var. Expense" <? if($row_tracker['expense_category'] == 'Var. Expense') {?>selected<? } ?>>Var. Expense</option>
<option value="Earning" <? if($row_tracker['expense_category'] == 'Earning') {?>selected<? } ?>>Earning</option>
<option value="Tax" <? if($row_tracker['expense_category'] == 'Tax') {?>selected<? } ?>>Tax</option>
</select>
</div>
<? } ?>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countexpenses >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div>
</div></div></div></div></div>
</form>
<script src="assets/js/addmore.js"></script>
<script>
var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length + 1;
if(i==2){
		$('.spc_remove').hide();
	}
function addBtn() {
if(i==2){
		$('.spc_remove').show();
	}
$(
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-2 col-ms-35"><input type="date" class="date-form  mft-13 form-control"  id="amount(' +
i +
')"name="budgetdate[]" value="<?=$currentDate; ?>" required></div><div class="col-md-<?=$Grid; ?> col-ms-55"><select class="form-select" name="category[]" required=""><option value="" selected>Select </option><? $selcategory = mysqli_query($conn,"select * from budget_master where type='$Type' and mobile='$tmobile'");while($row_category=mysqli_fetch_array($selcategory)){?><option value="<?=$row_category['category_name']; ?>" <? if($row_category['category_name'] == '$category') {?>selected<? } ?>><?=$row_category['category_name']; ?></option><? } ?></select></div><div class="col-md-2 col-ms-35"><input type="number" class="mft-13 form-control"  id="amount(' +
i +
')"name="amount[]" placeholder="Rs." required></div><div class="col-md-<?=$Grid; ?> col-ms-35"><input type="text" class="mft-13 form-control"  id="details(' +
i +
')"name="details[]" placeholder="Details" required></div><? if($Type=='Expense'){?><div class="col-md-<?=$Grid; ?> col-ms-55"><select class="form-select" name="expense_category[]" required=""><option value="" selected>Select </option><option value="Support" >Support</option><option value="Wealth" >Wealth</option><option value="Fix. Expense" >Fix. Expense</option><option value="Var. Expense" >Var. Expense</option><option value="Earning" >Earning</option><option value="Tax" >Tax</option></select></div><? } ?><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}

function removeCont(_this) {
if(i==3){
$('.spc_remove').hide();
}
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

</script>  
<script>


</script> 
<?php

}

include 'template.php';

?>