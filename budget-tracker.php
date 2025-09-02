<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentMonth = date('F');
$currentYear = date('Y');

$sel_expense = mysqli_query($conn,"select * from budget_wallet where type='Expense' and monthname(budget_date)='March'");

$tmobile = $_SESSION['PHNUMBER'];
if($Filter=='Submit')
{
$currentYear = $getyear;
$currentMonth = $getmonth;
}

$timestamp = strtotime("$currentMonth");
$previousMonth = date('F', strtotime('-1 month', $timestamp));

$sel_sweet = mysqli_query($conn,"select * from sweet where mobile='$tmobile'");
if(mysqli_num_rows($sel_sweet) >> 0){
$rowsweet=mysqli_fetch_array($sel_sweet);
foreach($rowsweet as $K1=>$V1) $$K1 = $V1;
}

$selOpeningBalance = mysqli_query($conn,"SELECT type,COALESCE(sum(amount),0) as TotalOpeningAmount FROM `budget_wallet` WHERE 1 and mobile='$tmobile' and Monthname(budget_date) = '$previousMonth' and Year(budget_date)='$currentYear' group by type");
if(mysqli_num_rows($selOpeningBalance) >> 0){
while($row_openingbalance = mysqli_fetch_array($selOpeningBalance)){
if($row_openingbalance['type'] == 'Income'){
$IncomeOpening = $row_openingbalance['TotalOpeningAmount'];
}else if($row_openingbalance['type'] == 'Expense'){
$ExpensesOpening = $row_openingbalance['TotalOpeningAmount'];	
}else if($row_openingbalance['type'] == 'Others'){
$OthersOpening = $row_openingbalance['TotalOpeningAmount'];	
}
}
}
if($IncomeOpening !=''){
$IncomeOpening=$IncomeOpening;
}else{
$IncomeOpening=0;
}
if($ExpensesOpening !=''){
$ExpensesOpening=$ExpensesOpening;
}else{
$ExpensesOpening=0;
}
if($OthersOpening !=''){
$OthersOpening=$OthersOpening;
}else{
$OthersOpening=0;
}
$OpeningBalance = ($IncomeOpening+$OthersOpening)-$ExpensesOpening;

$sel_income=mysqli_query($conn,"select coalesce(sum(amount),0) as TotalAmount from budget_wallet where 1=1 and type='Income' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_income)>>0){ 
$rows_income=mysqli_fetch_array($sel_income);
$total_amount = $rows_income['TotalAmount'];
}

$sel_incomecat=mysqli_query($conn,"select *, sum(amount) as TotalAmount from budget_wallet where 1=1 and type='Income' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' group by category order by id asc"); 

if(mysqli_num_rows($sel_incomecat)>>0){ 
$outputincome='';
$total_amountcat=0;
$SNo=0;
while($rows_incomecat=mysqli_fetch_array($sel_incomecat))
{ 
$SNo=$SNo+1;
$user_id=$rows_incomecat['id'];
$category=$rows_incomecat['category'];
$amount=$rows_incomecat['TotalAmount'];
$budget_date=$rows_incomecat['budget_date'];
$details=$rows_incomecat['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$outputincome .= '<tr><td>'.$category.'</td><td>₹ '.$amount.'</td></tr>';
$total_amountcat = $total_amountcat + $amount;
}
}

$sel_expenses=mysqli_query($conn,"select * from budget_wallet where 1=1 and type='Expense' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_expenses)>>0){ 
$output1='';
$total_amount1=0;
$SNo=0;
$FixedAmount = 0;
$VariableAmount = 0;
while($rows_expense=mysqli_fetch_array($sel_expenses))
{ 
$SNo=$SNo+1;
$user_id=$rows_expense['id'];
$category=$rows_expense['category'];
$expense_category=$rows_expense['expense_category'];
$amount=$rows_expense['amount'];
$budget_date=$rows_expense['budget_date'];
$details=$rows_expense['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$output1 .= '<tr><td>'.$BudgetDate.'</td><td>'.$category.'</td><td>₹ '.$amount.'</td><td>'.wordwrap($details, 20, "<br />\n").'</td><td>'.$expense_category.'</td></tr>';
$total_amount1 = $total_amount1 + $amount;
if($expense_category == 'Fix. Expense'){
$FixedAmount=$FixedAmount+$amount;
}else if($expense_category == 'Var. Expense'){
$VariableAmount=$VariableAmount+$amount;
}
}
}

$sel_expensescat=mysqli_query($conn,"select *, sum(amount) as totalExpenseAmount from budget_wallet where 1=1 and type='Expense' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' group by category order by id asc"); 
if(mysqli_num_rows($sel_expensescat)>>0){ 
$outputexpense='';
$total_amount1cat=0;
$SNo=0;
while($rows_expensecat=mysqli_fetch_array($sel_expensescat))
{ 
$SNo=$SNo+1;
$user_id=$rows_expensecat['id'];
$category=$rows_expensecat['category'];
$expense_category=$rows_expensecat['expense_category'];
$amount=$rows_expensecat['totalExpenseAmount'];
$budget_date=$rows_expensecat['budget_date'];
$details=$rows_expensecat['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$outputexpense .= '<tr><td>'.$category.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount1cat = $total_amount1cat + $amount;

}
}

$sel_others=mysqli_query($conn,"select coalesce(sum(amount),0) as TotalAmount from budget_wallet where 1=1 and type='Others' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_others)>>0){ 
$rows_others=mysqli_fetch_array($sel_others);
$total_amount3 = $rows_others['TotalAmount'];
}

$sel_oustanding=mysqli_query($conn,"select * from budget_outstanding where 1=1 and mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_oustanding)>>0){ 
$output4='';
$output5='';
$total_amount4=0;
$total_amount5=0;
$total_amount6=0;
$SNo=0;
while($rows_outstanding=mysqli_fetch_array($sel_oustanding))
{ 
$SNo=$SNo+1;
$user_id=$rows_outstanding['id'];
$Title=$rows_outstanding['name'];
$amount=$rows_outstanding['amount'];
$Out_Type=$rows_outstanding['type'];
if($Out_Type == 'Outstanding'){
$output4 .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount4 = $total_amount4 + $amount;
}
else if($Out_Type == 'Bank'){
$output6 .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount6 = $total_amount6 + $amount;
}
else if($Out_Type == 'My Pending'){
$output5 .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount5 = $total_amount5 + $amount;
}
}
}

// AND b.budget_date = '2025-02-20'
$sel_expense_category=mysqli_query($conn,"SELECT c.category AS expense_category, IFNULL(SUM(b.amount), 0) AS amount, CASE WHEN c.category = 'Support' THEN (s.support) WHEN c.category = 'Wealth' THEN (s.wealth) WHEN c.category = 'Expenses' THEN (s.expense) WHEN c.category = 'Earning' THEN (s.earning) WHEN c.category = 'Tax' THEN (s.tax) ELSE 0 END AS percentage_value FROM ( SELECT 'Support' AS category UNION ALL SELECT 'Wealth' UNION ALL SELECT 'Expenses' UNION ALL SELECT 'Earning' UNION ALL SELECT 'Tax' ) c LEFT JOIN `budget_wallet` b ON ( (c.category = 'Expenses' AND b.expense_category IN ('Var. Expense', 'Fix. Expense')) OR (c.category = b.expense_category AND c.category NOT IN ('Expenses')) ) AND b.type = 'Expense' AND b.mobile='$tmobile' and MONTHNAME(b.budget_date) = '$currentMonth'  and Year(b.budget_date)='$currentYear' CROSS JOIN `sweet` s WHERE s.mobile='$tmobile' GROUP BY c.category ORDER BY FIELD(c.category, 'Support', 'Wealth', 'Expenses', 'Earning', 'Tax')");

if(mysqli_num_rows($sel_expense_category)>>0){ 
$output2='';
$total_amount2=0;
$SNo=0;
while($rows_expense_category=mysqli_fetch_array($sel_expense_category))
{ 
$SNo=$SNo+1;
$user_id=$rows_expense_category['id'];
$expense_category=$rows_expense_category['expense_category'];
$SupportAmount=$rows_expense_category['amount'];
$percentage_value =$rows_expense_category['percentage_value'];
if($total_amount > 0){

$GoalPercentage = ($total_amount/100) *  $percentage_value;
$ActualPercentage = round(($SupportAmount/$total_amount) *  100);

if(($expense_category =='Expenses' || $expense_category =='Earning') && ($SupportAmount <= $GoalPercentage)){
$bgsweet='income-bg';
}else if(($expense_category =='Expenses' || $expense_category =='Earning') && ($SupportAmount > $GoalPercentage)){
$bgsweet='expense-bg';
}else if(($expense_category =='Tax' || $expense_category =='Wealth' || $expense_category =='Support') && ($SupportAmount < $GoalPercentage)){
$bgsweet='expense-bg';

}else{
$bgsweet='income-bg';
}
$output2 .= '<tr><td>'.$expense_category.'</td><td>'.$percentage_value.'%</td><td>₹ '.$GoalPercentage.'</td><td class='.$bgsweet.'>₹ '.$SupportAmount.'</td><td>'.$ActualPercentage.'%</td></tr>';
}
}
}

if($Submit=='Save')
{
$insert_sweet=mysqli_query($conn,"INSERT INTO sweet set mobile = '$tmobile', tax = '$Tax', support = '$Support', wealth = '$Wealth',  expense = '$Expense',  earning = '$Earning', created_datetime = '$currentTime'");

if($insert_sweet)
{
$msg = 'Sweet Added Successfully';
header('Location:budget-tracker.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}
}

if($Submit=='Update')
{
$update_sweet=mysqli_query($conn,"update sweet set tax = '$Tax', support = '$Support', wealth = '$Wealth',  expense = '$Expense',  earning = '$Earning' where mobile = '$tmobile'");
if($update_sweet)
{
$msg = 'Sweet Updated Successfully';
header('Location:budget-tracker.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$profit = $total_amount-$total_amount1;
$ClosingAmount = $profit+$total_amount3+$OpeningBalance;
$TotalTurnover = $total_amount+$total_amount4;

if($BankBalance=='Save')
{

$update_balance=mysqli_query($conn,"update sweet set bank_balance1 = '$BankBalance1', bank_balance2 = '$BankBalance2' where mobile = '$tmobile'");


if($update_balance)
{
$msg = 'Bank Details Updated Successfully';
header('Location:budget-tracker.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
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
</div> <? }   ?>

<form action="#" class="wow fadeInLeft animated" method="post" style="visibility: visible;">
<div class="row">

<div class="col-md-2 mb-20">
<label class="form-label">Select Month</label>
<select class="form-select" name="getmonth" required="">
<option value="January" <? if($currentMonth == 'January'){ echo "selected"; }?>>January</option>
<option value="February" <? if($currentMonth == 'February'){ echo "selected";  }?>>February</option>
<option value="March" <? if($currentMonth == 'March'){ echo "selected";  }?>>March</option>
<option value="April" <? if($currentMonth == 'April'){ echo "selected";  }?>>April</option>
<option value="May" <? if($currentMonth == 'May'){ echo "selected";  }?>>May</option>
<option value="June" <? if($currentMonth == 'June'){ echo "selected";  }?>>June</option>
<option value="July" <? if($currentMonth == 'July'){ echo "selected";  }?>>July</option>
<option value="August" <? if($currentMonth == 'August'){ echo "selected";  }?>>August</option>
<option value="September" <? if($currentMonth == 'September'){ echo "selected";  }?>>September</option>
<option value="October" <? if($currentMonth == 'October'){ echo "selected";  }?>>October</option>
<option value="November" <? if($currentMonth == 'November'){ echo "selected";  }?>>November</option>
<option value="December" <? if($currentMonth == 'December'){ echo "selected";  }?>>December</option>	
</select>
</div>

<div class="col-md-2 mb-20">
<label class="form-label">Select Year</label>
<select class="form-select" name="getyear" required="">
<? $Years1 = date('Y');
$yearsToShow = 5;
for ($i = 0; $i < $yearsToShow; $i++) {
 $Years = ($Years1 - $i);
?>
<option value="<?=$Years; ?>" <? if($currentYear == $Years){ echo "selected"; }?>><?=$Years; ?></option>
<? } ?>
</select>
</div>


<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-5" name="Filter" value="Submit">

</div>
</div> 
</form>


<?  $sel_popup=mysqli_query($conn,"select * from sweet where 1=1 and mobile='$tmobile' order by id asc");
$num_ins=mysqli_num_rows($sel_popup); ?>

<form action="#" method="post" class="row g-3" id="sweet-form" enctype="multipart/form-data" <? if(mysqli_num_rows($sel_sweet) >> 0) { ?> style="display: none;" <? } ?> >
			<div class="col-12"><h5>Sweet - <span class="mb-0 text-primary txt-org" id="rem_perc"><?if($num_ins==0){echo"0";}else{echo "100";}?></span><small class="txt-org">%</small></h5></div>
	<div class="d-flex mb-3 mt-2 bg-lit">
<div class="mb-3 ps-3"><label class="form-label">Support</label>
<div class="d-flex"><input type="text" name="Support"  placeholder="Value..." value="<?=$support; ?>"  class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Wealth</label>
<div class="d-flex"><input type="text" name="Wealth"  value="<?=$wealth; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
<span class="tofeed-percentage"> % </span>
</div>	</div>


<div class="mb-3"><label class="form-label">Expense</label>
	<div class="d-flex"><input type="text" name="Expense"  value="<?=$expense; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Earning</label>
	<div class="d-flex"><input type="text" name="Earning"  value="<?=$earning; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center"onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Tax</label>
	<div class="d-flex"><input type="text" name="Tax" value="<?=$tax; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required><span class="tofeed-percentage "> % </span>
</div></div>

<div class="mb-3" style="align-self: end;">
<input type="submit" name="Submit" id="perc_submit" class="btn btn-primary px-3" value="<? if(mysqli_num_rows($sel_sweet) >> 0){   echo  "Update"; } else echo "Save";?>" <?if($num_ins==0){ ?> disabled<? } ?>></div>
</div>
</form>

<? if(mysqli_num_rows($sel_sweet) >> 0){ ?>
<div class="row " >
<h3 class="text-center mb-3"><?=$currentMonth; ?> - <?=$currentYear; ?> SWEET FM</h3>

<div class="col-md-6 mob-spc align-self-center wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">


<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">SWEET <a href="#" class="wob-editbtn btn btn-primary" onclick="showsweet()" style="float: right;">  Edit</a></th>
<th class="text-center" colspan="2">GOAL</th>
<th class="text-center" colspan="2">Actual</th>

</tr>
</thead>
<tbody>
<?=$output2; ?>
</tbody>
</table>

<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head">Bank Balance - ₹ <?=$total_amount6; ?></div> 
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

<a href="manage-budget-outstanding.php?type=Bank" class="wob-editbtn btn btn-primary"> <? if($output6!=''){  ?> Edit<? }else{ echo "Add"; } ?></a>

</div>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Bank Name</th>
<th class="text-center">Amount</th>
</tr>
</thead>
<tbody>
<?=$output6; ?>
</tbody>
</table>
</div>
</div>
</div>
<!-- 
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr>
<th class="text-center"  colspan="2"> Bank Balance <a href="#" class="wob-editbtn btn btn-primary"  data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)" style="float: right;"> <? if(mysqli_num_rows($sel_bank_balance) >> 0){ ?> Edit<? }else{ echo "Add"; } ?></a></th>
</tr>

<tr>
<td class="text-center">Bank 1 Balance </td>
<td class="text-center" colspan="2">₹ <?=$bank_balance1; ?></td>
</tr>
<tr>
<td class="text-center">Bank 2 Balance </td>
<td class="text-center" colspan="2">₹ <?=$bank_balance2; ?></td>
</tr>

</thead>
</table> -->

</div>
</div>
</div>
</div>

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr class="opening-bg">
<td class="text-center">Opening Balance </td>
<td class="text-center" colspan="2">₹ <?=$OpeningBalance; ?></td>
</tr>
<tr class="income-bg">
<td class="text-center">Total Income </td>
<td class="text-center" colspan="2">₹ <?=$total_amount; ?></td>
</tr>
<tr class="expense-bg">
<td class="text-center">Total Expenses </td>
<td class="text-center" colspan="2">₹ <?=$total_amount1; ?></td>
</tr>
<tr class="profit-bg">
<td class="text-center">Profit </td>
<td class="text-center" colspan="2">₹ <?=$profit; ?></td>
</tr>
<tr class="other-bg">
<td class="text-center">Others </td>
<td class="text-center" colspan="2">₹ <?=$total_amount3; ?></td>
</tr>
<tr class="closing-bg">
<td class="text-center">Closing Balance </td>
<td class="text-center" colspan="2">₹ <?=$ClosingAmount; ?></td>
</tr>
</thead>
</table>
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr class="outstanding-bg">
<td class="text-center">Outstanding </td>
<td class="text-center" colspan="2">₹ <?=$total_amount4; ?></td>
</tr>
<!-- <tr class="turnover-bg">
<td class="text-center">Turn Over </td>
<td class="text-center" colspan="2">₹ <?=$TotalTurnover; ?></td>
</tr> -->
<tr class="pending-bg">
<td class="text-center">My Pending </td>
<td class="text-center" colspan="2">₹ <?=$total_amount5; ?></td>
</tr>
<tr class="fixed-bg">
<td class="text-center">Fixed Expense </td>
<td class="text-center" colspan="2">₹ <?=$FixedAmount; ?></td>
</tr>
<tr class="variable-bg">
<td class="text-center">Variable Expense </td>
<td class="text-center" colspan="2">₹ <?=$VariableAmount; ?></td>
</tr>
</thead>
</table>
</div>
</div>
</div>
</div>



<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head">Income - ₹ <?=$total_amountcat; ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
</ol>
</nav>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Category</th>
<th class="text-center">Amount</th>
</tr>
</thead>
<tbody>
<?=$outputincome; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head">Expenses - ₹ <?=$total_amount1cat; ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<!-- <div class="ms-auto">
<div class="col">
<a href="manage-budget-tracker.php?type=Expense&month=<?=$currentMonth; ?>&year=<?=$currentYear; ?>" class="wob-editbtn btn btn-primary"> <? if(mysqli_num_rows($sel_expenses)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div> -->
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>

<th class="text-center">Category</th>
<th class="text-center">Amount</th>

</tr>
</thead>
<tbody>
<?=$outputexpense; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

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
<? } ?>

<script type="text/javascript">
function addPerc(val){
var total = 0;
$('.add_perc').each(function(){
total += parseFloat($(this).val()) || 0;
});
$('#rem_perc').html(total);
if(total==100 ){
$('#perc_submit').attr("disabled", false);
}else{
$('#perc_submit').attr("disabled", true);
}
}
function showsweet(){
$("#sweet-form").show();
}

function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=bankbalance",
success: function(result){
$("#output").html(result);
}});
}

</script>
<?php
}
include 'template.php';
?>
