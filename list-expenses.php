<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
$sel_monthly=mysqli_query($conn,"select * from expenses where 1=1 and type='Monthly Expense' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_monthly)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
while($rows_monthly=mysqli_fetch_array($sel_monthly))
{ 
$SNo=$SNo+1;
$user_id=$rows_monthly['id'];
$expenses_name=$rows_monthly['expenses_name'];
$amount=$rows_monthly['amount'];

$output .= '<tr><td>'.$expenses_name.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount = $total_amount + $amount;
}
}

$sel_invesment=mysqli_query($conn,"select * from expenses where 1=1 and type='Monthly Investment' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_invesment)>>0){ 
$output1='';
$total_amount1=0;
$SNo1=0;
while($rows_investment=mysqli_fetch_array($sel_invesment))
{ 
$SNo1=$SNo1+1;
$user_id1=$rows_investment['id'];
$expenses_name1=$rows_investment['expenses_name'];
$amount1=$rows_investment['amount'];

$output1 .= '<tr><td>'.$expenses_name1.'</td><td>₹ '.$amount1.'</td></tr>';
$total_amount1 = $total_amount1 + $amount1;
}
}

$sel_quaterly=mysqli_query($conn,"select * from expenses where 1=1 and type='Quaterly Expense' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_quaterly)>>0){ 
$output2='';
$total_amount2=0;
$Monthly_Total2=0;
$SNo2=0;
while($rows_quaterly=mysqli_fetch_array($sel_quaterly))
{ 
$SNo2=$SNo2+1;
$user_id2=$rows_quaterly['id'];
$expenses_name2=$rows_quaterly['expenses_name'];
$amount2=$rows_quaterly['amount'];
$monthly_amount2=$rows_quaterly['monthly_amount'];
$output2 .= '<tr><td>'.$expenses_name2.'</td><td>₹ '.$monthly_amount2.'</td><td>₹ '.$amount2.'</td></tr>';
$total_amount2 = $total_amount2 + $amount2;
$Monthly_Total2 = $Monthly_Total2 + $monthly_amount2;
}
}

$sel_yearly=mysqli_query($conn,"select * from expenses where 1=1 and type='Yearly Expense' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_yearly)>>0){ 
$output3='';
$total_amount3=0;
$SNo3=0;
$Monthly_Total3=0;
while($rows_yearly=mysqli_fetch_array($sel_yearly))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_yearly['id'];
$expenses_name3=$rows_yearly['expenses_name'];
$amount3=$rows_yearly['amount'];
$monthly_amount3=$rows_yearly['monthly_amount'];
$output3 .= '<tr><td>'.$expenses_name3.'</td><td>₹ '.$monthly_amount3.'</td><td>₹ '.$amount3.'</td></tr>';
$total_amount3 = $total_amount3 + $amount3;
$Monthly_Total3 = $Monthly_Total3 + $monthly_amount3;
}
}

$sel_longterm=mysqli_query($conn,"select * from expenses where 1=1 and type='Long Term Expense' and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_longterm)>>0){ 
$output4='';
$total_amount4=0;
$Monthly_Total4=0;
$SNo4=0;
while($rows_longterm=mysqli_fetch_array($sel_longterm))
{ 
$SNo4=$SNo4+1;
$user_id4=$rows_longterm['id'];
$expenses_name4=$rows_longterm['expenses_name'];
$years4=$rows_longterm['years'];
$amount4=$rows_longterm['amount'];
$monthly_amount4=$rows_longterm['monthly_amount'];
$Monthly_Total4 = $Monthly_Total4 + $monthly_amount4;
$output4 .= '<tr><td>'.$expenses_name4.'</td><td>'.$years4.'</td><td>₹ '.$monthly_amount4.'</td><td>₹ '.$amount4.'</td></tr>';
$total_amount4 = $total_amount4 + $amount4;
}
}

$sel_TotalAmount=mysqli_query($conn,"select COALESCE(sum(monthly_amount),0) as MonthlyTotal from expenses where mobile='$tmobile'");
$rowtotal = mysqli_fetch_array($sel_TotalAmount);

$sel_tofeed = mysqli_query($conn,"select * from tofeed where mobile='$tmobile'");
if(mysqli_num_rows($sel_tofeed) >> 0){
$rowfeed=mysqli_fetch_array($sel_tofeed);
foreach($rowfeed as $K1=>$V1) $$K1 = $V1;
$TotalExpenses = round($rowtotal['MonthlyTotal'],2);
$Turnover_percentage = round(100/$entire_expense,2);
$Turnover = round($TotalExpenses*$Turnover_percentage);
$Lognterm_Turnover = round($Turnover * 10);
}
else{
$Turnover = '-';
$Lognterm_Turnover = '-';
}

if($Submit=='Save')
{

$insert_tofeed=mysqli_query($conn,"INSERT INTO tofeed set mobile = '$tmobile', tax = '$Tax', others = '$Others', fortune = '$Fortune',  entire_expense = '$Entire_Expense',  development = '$Development', created_datetime = '$currentTime' $subQry ");

if($insert_tofeed)
{
$msg = 'Tofeed Added Successfully';
header('Location:list-expenses.php?msg='.$msg);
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
header('Location:list-expenses.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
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
</div> <? }  $sel_popup=mysqli_query($conn,"select * from tofeed where 1=1 and mobile='$tmobile' order by id asc");
$num_ins=mysqli_num_rows($sel_popup); ?>
<div class="row " >

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
			<div class="col-12"><h5>TO FEeD - <span class="mb-0 text-primary txt-org" id="rem_perc"><?if($num_ins==0){echo"0";}else{echo "100";}?></span><small class="txt-org">%</small></h5></div>
	<div class="d-flex mb-3 mt-2 bg-lit">
<div class="mb-3 ps-3"><label class="form-label">TAX</label>
	<div class="d-flex"><input type="number" name="Tax"  placeholder="Value..." value="<?=$tax; ?>"  class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Others <small class="text-capitalize">(Charity)</small></label>
	<div class="d-flex"><input type="number" name="Others"  value="<?=$others; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" required>
<span class="tofeed-percentage"> % </span>
</div>	</div>


<div class="mb-3"><label class="form-label">Fortune</label>
	<div class="d-flex"><input type="number" name="Fortune"  value="<?=$fortune; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Entire Expense</label>
	<div class="d-flex"><input type="number" name="Entire_Expense"  value="<?=$entire_expense; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center"onkeyup="addPerc();" required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Development</label>
	<div class="d-flex"><input type="number" name="Development" value="<?=$development; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" required><span class="tofeed-percentage "> % </span>
</div></div>

<div class="mb-3" style="align-self: end;">
<input type="submit" name="Submit" id="perc_submit" class="btn btn-primary px-3" value="<? if(mysqli_num_rows($sel_tofeed) >> 0){   echo  "Update"; } else echo "Save";?>" disabled></div>
</div>
</form>
	<?  
if($num_ins>>0){
 ?>
<div class="col-lg-12 row align-items-center">
<div class="col-md-6 mob-spc  mmb-0 mb-3"><div class="mtofeed-ft13 ps-3 text-start text-uppercase khm-head mb-3 shortterm-goalbtn bdr-themet lh-lg"><h5 class="text-center m-0 lh-1">Finance Goal</h5><hr class="mt-2">Working Hrs = 8 Hrs/Day<br>
Working Days = 4 Days/Week<br>
Weekly Working Hours = 32 Hrs<br>
No. of Weeks/Year = 52<br>
No. of Working Hours/Yr = 32X52 = 1664 Hrs/Yr<br>
Long Term Turnover Per Year (LTTPY) = <?=$LTTG=round(($rowtotal['MonthlyTotal']*10)/$entire_expense*100); ?><span class="txt-org"> (LTTG)</span> x 12<br>
Per Hour Value = <?=$TPY=round($LTTG*12); ?><span class="txt-org"> (LTTPY) </span>/1664</div></div>
<div class="col-md-6 mmb-0  mob-spc mb-3"><div class="mtofeed-ft13 text-uppercase khm-head mb-3 shortterm-goalbtn bdr-theme lh-lg text-start ps-3" >
	ENTIRE EXPENSE <small class="clr-org fw-normal">(Monthly)</small> = <span class="txt-org fs-17"><?=$entire_expense; ?>%</span><br>
	Salary Goal <small class="clr-org fw-normal">(Monthly)</small> = <span class="txt-org fs-17">₹  <?=round($rowtotal['MonthlyTotal']); ?></span><br>
Turn Over Goal <small class="clr-org fw-normal">(Monthly)</small> = <span class="txt-org fs-17">₹  <?=$TOG=round($rowtotal['MonthlyTotal']/$entire_expense*100); ?></span><small class="fw-normal">   (SG / EE*100)</small><br>
Long Term Turnover Goal <small class="clr-org fw-normal">(Monthly)</small> = <span class="txt-org fs-17">₹  <?=$LTTG=round(($rowtotal['MonthlyTotal']*10)/$entire_expense*100); ?></span><small class="fw-normal">   (TOG / EE*10)</small><br>
Long Term Turnover Per Year = <span class="txt-org fs-17">₹  <?=$TPY=round($LTTG*12); ?></span><small class="fw-normal">   (LTTG*12)</small><br>
Per Hour Value = <span class="txt-org fs-17">₹  <?=$PHV=round($TPY/1664); ?></span><small class="fw-normal">   (LTTPY/1664)</small></div></div>
</div>



<div class="col-md-4 mob-spc wow fadeInUp" data-wow-delay=".1s">
<div class="card bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_monthly) == 0){  ?>MOnthly Expense<? } ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-expenses.php?type=Monthly Expense" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_monthly)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_monthly)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Monthly<br>Expense</th>
<th class="text-center">₹ <?=$total_amount; ?></th>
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
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_invesment) == 0){  ?>Monthly Investment<? } ?></div> 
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
<a href="manage-expenses.php?type=Monthly Investment" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_invesment)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_invesment)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Monthly Investment</th>
<th class="text-center">₹ <?=$total_amount1; ?></th>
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


<div class="col-md-4 mob-spc wow fadeInUp" data-wow-delay=".3s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_quaterly) == 0){  ?>Quaterly Expense<? } ?></div> 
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
<a href="manage-expenses.php?type=Quaterly Expense" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_quaterly)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_quaterly)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr class="vertical-middle">
<th class="text-center">Quaterly<br>Expense</th>
<th class="text-center">
Monthly<br>₹ <?=round($Monthly_Total2);?>
</th>
<th class="text-center">₹ <?=$total_amount2; ?></th>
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
<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_yearly) == 0){  ?>Yearly Expense<? } ?></div> 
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
<a href="manage-expenses.php?type=Yearly Expense" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_yearly)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_yearly)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr class="vertical-middle">
<th class="text-center">Yearly<br>Expense</th>
<th class="text-center">
Monthly<br>₹ <?=round($Monthly_Total3);?>
</th>
<th class="text-center">₹ <?=$total_amount3; ?></th>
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

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".5s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_longterm) == 0){  ?>Long Term Expense<? } ?></div> 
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
<a href="manage-expenses.php?type=Long Term Expense" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_longterm)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_longterm)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr class="vertical-middle">
<th class="text-center">Long Term<br>Expense</th>
<th class="text-center">Years</th>
<th class="text-center">
Monthly<br>₹ <?=round($Monthly_Total4);?>
</th>
<th class="text-center">₹ <?=$total_amount4; ?></th>
</tr>
</thead>
<tbody>
<?=$output4; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>
</div>



<? }?>


<script type="text/javascript">


function addPerc(val){
var total = 0;
$('.add_perc').each(function(){
total += parseInt($(this).val()) || 0;
});
$('#rem_perc').html(total);
if(total==100 ){
$('#perc_submit').attr("disabled", false);
}else{
$('#perc_submit').attr("disabled", true);
}
}

       
</script>


<?php
}
include 'template.php';
?>
