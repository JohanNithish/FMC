<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type = $_GET['type'];

if($Type == ''){
$Type = 'Income';
}else{
$Type = $Type;
}
$currentTime = date('Y-m-d H:i:s');
$currentMonth = date('F');
$currentYear = date('Y');

$tmobile = $_SESSION['PHNUMBER'];
if($Filter=='Submit')
{
$currentYear = $getyear;
$currentMonth = $getmonth;
}

$timestamp = strtotime("$currentMonth");
$previousMonth = date('F', strtotime('-1 month', $timestamp));

if($Type == 'Income' || $Type == 'Expense' || $Type == 'Others'){

$sel_income=mysqli_query($conn,"select * from budget_wallet where 1=1 and type='$Type' and mobile='$tmobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 

if(mysqli_num_rows($sel_income)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
while($rows_income=mysqli_fetch_array($sel_income))
{ 
$SNo=$SNo+1;
$user_id=$rows_income['id'];
$category=$rows_income['category'];
$amount=$rows_income['amount'];
$budget_date=$rows_income['budget_date'];
$details=$rows_income['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$expense_category=$rows_income['expense_category'];
if($Type == 'Expense'){
$LastTD = '<td>'.$expense_category.'</td>';
}else{
$LastTD='';
}
$output .= '<tr><td>'.$BudgetDate.'</td><td>'.$category.'</td><td>₹ '.$amount.'</td><td>'.wordwrap($details, 20, "<br />\n").'</td>'.$LastTD.'</tr>';
$total_amount = $total_amount + $amount;
}
}
$URL="manage-budget-tracker.php";
}else{

$sel_income=mysqli_query($conn,"select * from budget_outstanding where 1=1 and type='$Type'  and mobile='$tmobile' order by id asc"); 

if(mysqli_num_rows($sel_income)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
while($rows_outstanding=mysqli_fetch_array($sel_income))
{ 
$SNo=$SNo+1;
$user_id=$rows_outstanding['id'];
$Title=$rows_outstanding['name'];
$amount=$rows_outstanding['amount'];
$description=$rows_outstanding['description'];
$Out_Type=$rows_outstanding['type'];
$output .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td><td>'.$description.'</td></tr>';
$total_amount = $total_amount + $amount;
}
}
$URL="manage-budget-outstanding.php";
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
<div class="col-md-12">
<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap flex-wrap align-items-center title-wob">
<a href="budget-tracker-entry.php?type=Income" class="wow fadeInLeft btn btn<? if($Type!='Income'){?>-outline<?}?>-secondary padx-5 radius-10" >Income</a>
<a href="budget-tracker-entry.php?type=Expense" class="wow fadeInLeft btn btn<? if($Type!='Expense'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".2s">Expense </a>
<a href="budget-tracker-entry.php?type=Others" class="wow fadeInLeft btn btn<? if($Type!='Others'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".4s">Others</a>
<a href="budget-tracker-entry.php?type=Outstanding" class="wow fadeInLeft btn btn<? if($Type!='Outstanding'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".6s">Outstanding</a>
<a href="budget-tracker-entry.php?type=My Pending" class="wow fadeInLeft btn btn<? if($Type!='My Pending'){?>-outline<?}?>-secondary padx-5 radius-10" data-wow-delay=".8s">My Pending </a>

</div>
</div>
</div>
<div class="row justify-content-center">
<div class="col-md-8 mt-5 mob-spc  wow fadeInUp">
<div class="card">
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

<div class="col-md-12 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><?=$Type; ?> - ₹ <?=$total_amount; ?></div> 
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

<a href="<?=$URL; ?>?type=<?=$Type; ?>&month=<?=$currentMonth; ?>&year=<?=$currentYear; ?>" class="wob-editbtn btn btn-primary"> <? if(mysqli_num_rows($sel_income)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>



</div>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered" style="width:100%">
<thead class="tbl-dark">
<? if($Type == 'Income' || $Type == 'Expense' || $Type == 'Others'){ ?>
<tr>
<th class="text-center">Date</th>
<th class="text-center"><? if($Type != 'Expense'){ echo "Category"; } else { echo "Expense"; } ?></th>
<th class="text-center">Amount</th>
<th class="text-center">Details</th>
<? if($Type == 'Expense'){ ?>
<th class="text-center">Category</th>
<? } ?>
</tr><? }else{ ?>
<th class="text-center">Category</th>
<th class="text-center">Amount</th>
<th class="text-center">Description</th>
<? } ?>
</thead>
<tbody>
<?=$output; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>



</div>
</div></div>

<?php
}
include 'template.php';
?>