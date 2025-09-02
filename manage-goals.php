<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];

$sel_TotalAmount=mysqli_query($conn,"select (select COALESCE(sum(monthly_amount),0) from expenses where mobile='$tmobile' and (type='Monthly Expense' or type='Monthly Investment')) as MonthlyExpenses,(select COALESCE(sum(monthly_amount),0) from expenses where mobile='$tmobile' and type='Quaterly Expense') as QuaterlyExpenses,(select COALESCE(sum(monthly_amount),0) from expenses where mobile='$tmobile' and type='Yearly Expense') as YearlyExpenses,(select COALESCE(sum(monthly_amount),0) from expenses where mobile='$tmobile' and type='Long Term Expense') as LongTermExpenses,(select COALESCE(sum(monthly_amount),0) from expenses where mobile='$tmobile') as TotalExpenses");
$rowtotal = mysqli_fetch_array($sel_TotalAmount);

$sel_tofeed = mysqli_query($conn,"select * from tofeed where mobile='$tmobile'");
if(mysqli_num_rows($sel_tofeed) >> 0){
$rowfeed=mysqli_fetch_array($sel_tofeed);
foreach($rowfeed as $K1=>$V1) $$K1 = $V1;
$TotalExpenses = round($rowtotal['TotalExpenses'],2);
$Turnover_percentage = round(100/$entire_expense,2);
$Turnover = round($TotalExpenses*$Turnover_percentage,2);
$Lognterm_Turnover = round($Turnover * 10,2);
}
else{
$Turnover = '-';
$Lognterm_Turnover = '-';
}

$sel_turnover = mysqli_query($conn,"select * tofeed where tax = '$Tax'");

if($Submit=='Add')
{

$insert_tofeed=mysqli_query($conn,"INSERT INTO tofeed set mobile = '$tmobile', tax = '$Tax', others = '$Others', fortune = '$Fortune',  entire_expense = '$Entire_Expense',  development = '$Development', created_datetime = '$currentTime' $subQry ");

if($insert_tofeed)
{
$msg = 'Tofeed Added Successfully';
header('Location:manage-goals.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}
}

if($Submit=='Update')
{
$update_tofeed=mysqli_query($conn,"update tofeed set tax = '$Tax', others = '$Others', fortune = '$Fortune',  entire_expense = '$Entire_Expense',  development = '$Development', created_datetime = '$currentTime' where mobile = '$tmobile'");
if($update_tofeed)
{
$msg = 'Tofeed Updated Successfully';
header('Location:manage-goals.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

?>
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
<div class="row">

<div class="col-md-12 mob-spc">
<div class="card bg-a579d5">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">

<div class="ms-auto">
<div class="col">

<!-- Modal -->
</div>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead>
<tr>
<th class="bg-f4636f ft-14">Monthly Expense</th>
<th class="bg-f4636f ft-14">
	₹ <?=round($rowtotal['MonthlyExpenses'],2); ?> <span class="ft-12">( <?=getIndianCurrency(round($rowtotal['MonthlyExpenses'],2)); ?> ) </span> </th>
</tr>
<tr>
<th style="background: #069fc2;font-size: 14px;">Quaterly Expense</th>
<th style="background: #069fc2;font-size: 14px;">₹ <?=round($rowtotal['QuaterlyExpenses'],2); ?> <span class="ft-12">( <?=getIndianCurrency(round($rowtotal['QuaterlyExpenses'],2)); ?> )</span></th>
</tr>
<tr>
<th style="background: #fca62f;font-size: 14px;">Yearly Expense</th>
<th style="background: #fca62f;font-size: 14px;">₹ <?=round($rowtotal['YearlyExpenses'],2); ?> <span class="ft-12">( <?=getIndianCurrency(round($rowtotal['YearlyExpenses'],2)); ?> )</span></th>
</tr>
<tr>
<th style="background: #6cb764;font-size: 14px;">Long Term Expense</th>
<th style="background: #6cb764;font-size: 14px;">₹ <?=round($rowtotal['LongTermExpenses'],2); ?> <span class="ft-12">( <?=getIndianCurrency(round($rowtotal['LongTermExpenses'],2)); ?> )</span></th>
</tr>
</thead>

</table>
</div>
</div>
</div>
</div>


<div class="col-md-12 mob-spc">

<div class="card">

<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">

<div class="ms-auto">
<div class="col">
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">TOFEED</button>
<!-- Modal -->
</div>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead>
<tr>
<th colspan="2" class="text-center color-000">GOALS</th>

</tr>
<tr>
<th style="background: #fb0015;font-size: 14px;">Short Term Financial Goal</th>
<th style="background: #fb0015;font-size: 14px;">₹ <?=round($Turnover,2); ?> <span class="ft-12">( <?=getIndianCurrency(round($Turnover,2)); ?> )</span></th>
</tr>
<tr>
<th style="background: #12bb00;font-size: 14px;">Long Term Financial Goal</th>
<th style="background: #12bb00;font-size: 14px;">₹ <?=round($Lognterm_Turnover,2); ?> <span class="ft-12">( <?=getIndianCurrency(round($Lognterm_Turnover,2)); ?> )</span></th>
</tr>

</thead>

</table>
</div>
</div>
</div>
</div>

</div>

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card ">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div>
</div>
<h5 class="mb-0 text-primary color-000">TOFEED</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="table-responsive bg-a579d5" >
<table class="wobtbl table table-striped table-bordered ">
<tbody>
<tr>
<td class="tbl-tofeed text-uppercase">Tax</td>
<td><div class="d-flex"><input type="number" name="Tax"  placeholder="" value="<?=$tax; ?>"  class="tofeed-text form-control" ><span class="tofeed-percentage"> % </span>
</div>
</td>
</tr>
<tr>
<td class="tbl-tofeed text-uppercase">Others</td>
<td><div class="d-flex"><input type="number" name="Others"  value="<?=$others; ?>"  placeholder="" class="tofeed-text form-control" >
<span class="tofeed-percentage"> % </span>
</div>	
</td>
</tr>
<tr>
<td class="tbl-tofeed text-uppercase">Fortune</td>
<td><div class="d-flex"><input type="number" name="Fortune"  value="<?=$fortune; ?>"  placeholder="" class="tofeed-text form-control" ><span class="tofeed-percentage"> % </span>
</div>
</td>
</tr>
<tr>
<td class="tbl-tofeed text-uppercase">Entire Expense</td>
<td><div class="d-flex"><input type="number" name="Entire_Expense"  value="<?=$entire_expense; ?>"  placeholder="" class="tofeed-text form-control" ><span class="tofeed-percentage"> % </span>
</div>
</td>
</tr>
<tr>
<td class="tbl-tofeed text-uppercase">Development</td>
<td><div class="d-flex"><input type="number" name="Development" value="<?=$development; ?>"  placeholder="" class="tofeed-text form-control"><span class="tofeed-percentage"> % </span>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if(mysqli_num_rows($sel_tofeed) >> 0){   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>

<script>
getsubmit(){
alert('sad');
}
</script>
<?php
}
include 'template.php';
?>