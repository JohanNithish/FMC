<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$ACT=$_GET['act'];
$UserName = $_SESSION['USERNAME'];
$Type_del=$_GET['type'];
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');

if($Submit=='Save')
{
$insert_charity=mysqli_query($conn,"INSERT INTO charity set charity_date = '$charity_date', mobile = '$MobileNo', amount='$amount', category='$category', created_datetime='$currentTime'");
if($insert_charity)
{
$msg = 'Charity Added Successfully';
header('Location:manage-charity.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}

}


if($Submit=='Update')
{
$update_charity=mysqli_query($conn,"UPDATE charity set charity_date = '$charity_date', mobile = '$MobileNo', amount='$amount', category='$category', modified_datetime='$currentTime' where id='$MenuId' ");

if($update_charity)
{
$msg = 'Charity Updated Successfully';
//header('Location:manage-charity.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}

}


if($fromDate !='' && $endDate !='')
{
$subquery =" and (date(charity_date) BETWEEN '".$fromDate."' and '".$endDate."')";
}

if($subquery ==''){
$subquery = ' and date(charity_date) between (CURDATE() - INTERVAL 1 MONTH ) and CURDATE()';
$fromDate=date("Y-m-d", strtotime("-1 month", strtotime($currentDate)));
$endDate=$currentDate;
}
$select_charity=mysqli_query($conn,"select * from charity where mobile='$MobileNo' $subquery order by charity_date desc ");
$count_num = mysqli_num_rows($select_charity);
?>

<style>
.dataTables_info{
	display: none;
}
.paging_simple_numbers{
	display: none;
}
.dataTables_length{
	display: none;
}
	input[type=date] {
	 border-radius: unset;
    padding: 0.375rem 0.75rem;
text-align: left !important;
padding-left: 10px !important;
    border-radius: 7px;
    border-bottom: 1px solid #7aa5fc !important;
    border-top: 0px solid #7aa5fc !important;
    border-left: 0px solid #7aa5fc !important;
    border-right: 0px solid #7aa5fc !important;
    padding: 5px 0px;
    text-align: center;
    background: #0000;
    color: #fff;
    color-scheme: dark;
}
</style>
 <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery-ui.min.js"></script>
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
</div>
 <? } ?>


<form action="manage-charity.php" class="wow fadeInLeft" method="post">
<div class="row">

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate;?>" name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate;?>" name="endDate">

</div>

<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-5" name="Submit" value="Submit">

</div>
</div> 
</form>




<? if($count_num !=0 ){ ?>
	 <div class="row justify-content-center">
<div class="col-lg-8">
<div class="card bg-theme bdr-theme bdr-theme wow fadeInDown">
<div class="card-body p-3 pb-2">
	<div class="text-end">
		<h5 class="txt-org">Total: <span class="text-white" id="total_amount">₹850000 </span></h5>
	</div>
<div class="table-responsive">
<table class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="d-none">#</th>
<th class="text-center">Charity Date</th>
<th class="text-center">Category</th>
<th class="text-center">Amount</th>
<th class="text-center">Edit</th>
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
$created_datetime=$row_charity['created_datetime'];
$TotAmount=$TotAmount+$amount;
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date("d-m-Y",strtotime($charity_date)); ?></td>
<td><?=$category; ?></td>
<td>₹<?=$amount; ?></td>
<td class="order-actions"><a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$charity_id; ?>)"><i class="bx bxs-edit"></i></a></td>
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
$("#total_amount").html('₹'+<?=$TotAmount;?>);</script>
<? } else{
  echo "No Records Found";
} ?>

</div>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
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
<div class="fmc-img">
<img src="assets/images/Our/fmc-1.png">
</div>
</div>
<script>
function getedit(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=charity",
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
