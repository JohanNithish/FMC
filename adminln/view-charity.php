<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$currentDate = date('Y-m-d');



if($fromDate !='' && $endDate !='')
{
$subquery .=" and (date(charity_date) BETWEEN '".$fromDate."' and '".$endDate."')";
}

if($subquery ==''){
$subquery = ' and date(charity_date) between (CURDATE() - INTERVAL 1 MONTH ) and CURDATE()';
$fromDate=date("Y-m-d", strtotime("-1 month", strtotime($currentDate)));
$endDate=$currentDate;
}

if($client_name !='')
{
$subquery .=" and mobile='$client_name' ";
}
$select_charity=mysqli_query($conn,"select * from charity where 1=1 $subquery order by charity_date desc ");
$count_num = mysqli_num_rows($select_charity);
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Manage Charity </div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">View Charity</li>
</ol>
</nav>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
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
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="row g-3">
  <h5 class="heading-5">View Charity</h5>
<div class="col-md-10 mar-t-5">
  <div class="row">
    

<div class="col-md-5 mb-4 self-center">
  <label for="inputFirstName" class="form-label" >Select Client</label>
<select class="form-select fm-cnt" name="client_name" id="client_name" required>
<option selected="">Select Client</option>
<? 
$sql=mysqli_query($conn,"select * from  registration  ORDER BY name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['phone_number']?>" <? if($row['phone_number'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($row['name']); echo '-'; echo $row['phone_number'];?></option>
 
<?
}
?>  </select>
</div>

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate;?>" name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate;?>" name="endDate">
</div>

<div class="col-md-1 d-flex gap-2 mar-t-5 self-center">
  <input type="Submit" name="Submit" class="btn btn-primary f-l aling-cent" onClick="getid(0)"  value="Submit"  style="width: 100%;">
  <a href="view-charity.php" ><input type="button" name="button" class="btn btn-danger f-l aling-cent" value="Clear" ></a>

</div>


</div>



</div>
  </div>
  </div>

  </div>


<? if($count_num !=0 ){ ?>
   <div class="row justify-content-center">
<div class="col-lg-8">
<div class="card bg-theme bdr-theme bdr-theme wow fadeInDown">
<div class="card-body p-3 pb-2">
  <div class="text-end">
    <h5 class="txt-org fw-normal">Total: <span class="fw-bolder" id="total_amount">₹850000 </span></h5>
  </div>
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">#</th>
<?if($client_name =='')
{?>
<th>Name</th><?}?>
<th>Charity Date</th>
<th>Category</th>
<th>Amount</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
$TotAmount=0;
while($row_charity=mysqli_fetch_array($select_charity))
{ 
$SNo = $SNo + 1; 
$charity_id=$row_charity['id'];
$charity_date=$row_charity['charity_date'];
$amount=$row_charity['amount'];
$category=$row_charity['category'];
$mobile=$row_charity['mobile'];
$created_datetime=$row_charity['created_datetime'];
$TotAmount=$TotAmount+$amount;
$select_Name=mysqli_query($conn,"select * from registration where phone_number='$mobile'  "); 
$row_Name=mysqli_fetch_array($select_Name);
$name=$row_Name['name'];
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<?if($client_name =='')
{?>
<td><?=$name; ?><br><?=$mobile; ?></td><?}?>
<td><?=date("d-m-Y",strtotime($charity_date)); ?></td>
<td><?=$category; ?></td>
<td>₹<?=$amount; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<script>

$("#total_amount").html('₹<?=$TotAmount;?>');
alert('sad');
</script>
<? } else{
  echo "No Records Found";
} ?>


 
</form>

<?php
}
include 'template.php';
?>