<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$countexpenses = count($expenses_name);

for($i=0; $i<$countexpenses; $i++)
{
$Expenses=addslashes($expenses_name[$i]);
$Amount=addslashes($amount[$i]);
$Years=addslashes($years[$i]);
if($Expenses !='' && $Amount !=''){
if($Type == 'Monthly Expense' || $Type == 'Monthly Investment'){
$monthly_amount = $Amount;
}else if($Type == 'Quaterly Expense'){
$monthly_amount = round($Amount / 3,2);	
}else if($Type == 'Yearly Expense'){
$monthly_amount = round($Amount / 12,2);	
}else if($Type == 'Long Term Expense'){
$Months  = $Years * 12; 
$monthly_amount = round($Amount / $Months,2);	
}

$insert_monthlyexpenses=mysqli_query($conn,"INSERT INTO expenses set type = '$Type', mobile = '$tmobile', expenses_name='$Expenses', amount='$Amount', years='$Years',monthly_amount='$monthly_amount', created_datetime='$currentTime'");
}
}
if($insert_monthlyexpenses)
{
$msg = 'Expenses Added Successfully';
header('Location:list-expenses.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_operation = mysqli_query($conn,"delete from expenses where type = '$Type' and mobile = '$tmobile'");

$tot_count = 0;
$countexpenses = count($expenses_name);

for($i=0; $i<$countexpenses; $i++)
{
$Expenses=addslashes($expenses_name[$i]);
$Amount=addslashes($amount[$i]);
$Years=addslashes($years[$i]);
if($Expenses !='' && $Amount !=''){
if($Type == 'Monthly Expense' || $Type == 'Monthly Investment'){
$monthly_amount = $Amount;
}else if($Type == 'Quaterly Expense'){
$monthly_amount = round($Amount / 3,2);	
}else if($Type == 'Yearly Expense'){
$monthly_amount = round($Amount / 12,2);	
}else if($Type == 'Long Term Expense'){
$Months  = $Years * 12; 
$monthly_amount = round($Amount / $Months,2);	
}
$update_expenses=mysqli_query($conn,"INSERT INTO expenses set  type = '$Type', mobile = '$tmobile', expenses_name='$Expenses', amount='$Amount', years='$Years',monthly_amount='$monthly_amount',  created_datetime='$currentTime'");
}
}
if($update_expenses)
{
$msg = 'Topic Updated Successfully';
header('Location:list-expenses.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$sel_values=mysqli_query($conn,"select * from expenses where 1=1 and  type = '$Type' and mobile='$tmobile' order by id asc"); 
$Countexpenses = mysqli_num_rows($sel_values); 
if($Type == 'Long Term Expense'){
$Grid=5;
}else{
$Grid=7;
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
<body >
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

<div class="col-xl-7 ">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="list-expenses.php" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countexpenses =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>
<? if($Type == 'Long Term Expense'){ ?> 
<div class="col-md-2 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Years</label>

</div><? } ?>
<div class="col-md-3 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>

</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-<?=$Grid; ?> col-ms-55">
<input type="text" class="mft-13 form-control" id="expenses_name" name="expenses_name[]" placeholder="Expenses" required>
</div>
<? if($Type == 'Long Term Expense'){ ?> 
<div class="col-md-2 col-ms-22">
<input type="number" class="mft-13 form-control" id="years" name="years[]" placeholder="" required>
</div>
<? } ?>
<div class="col-md-3 col-ms-35">
<input type="number" class="mft-13 form-control" id="amount" name="amount[]" placeholder="Rs." required>
</div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div>
</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-md-<?=$Grid; ?> col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>
</div>
<? if($Type == 'Long Term Expense'){ ?>
<div class="col-md-2 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Years</label>
</div><? } ?>

<div class="col-md-3 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>

</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<? 
$SNo = 0;
while($row_finance=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$expenses_name=$row_finance['expenses_name'];
$amount=$row_finance['amount'];
$years=$row_finance['years'];
?>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-<?=$Grid; ?> col-ms-55">
<input type="text" class="mft-13 form-control" id="expenses_name" name="expenses_name[]" value="<?=$row_finance['expenses_name']; ?>" placeholder="Topic" required>
</div>
<? if($Type == 'Long Term Expense'){ ?> 
<div class="col-md-2 col-ms-22">
<input type="number" class="mft-13 form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" id="years" name="years[]" value="<?=$years; ?>"  placeholder="" required>
</div><? } ?>

<div class="col-md-3 col-ms-35">
<input type="number" class="mft-13 form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" id="amount" name="amount[]" value="<?=$amount; ?>"  placeholder="Rs." required>
</div>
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-<?=$Grid; ?> col-ms-55"><input type="text" class="mft-13 form-control" id="expenses_name(' +
i +
')"name="expenses_name[]" placeholder="Topic" required></div><? if($Type == 'Long Term Expense'){ ?><div class="col-md-2 col-ms-22"><input type="number" class="mft-13 form-control"  id="years(' +
i +
')"name="years[]" placeholder="" required></div><? } ?><div class="col-md-3 col-ms-35"><input type="number" class="mft-13 form-control"  id="amount(' +
i +
')"name="amount[]" placeholder="Rs." required></div><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/images/Our/minus.png" width="35px;"></a></div></div>'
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