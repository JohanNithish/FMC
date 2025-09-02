<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
$traffic=$_GET['traffic'];
if($traffic ==''){
header("Location:manage-traffic-group.php");
}
$subqry = "and title='$traffic'";
$MobileNo = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$CurrentMonthdate = date('Y-m-01');

$SelLight = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$MobileNo'");
if(mysqli_num_rows($SelLight) == 0){
header("location:manage-traffic-group.php");
}

if($fromDate !='' && $endDate !='')
{
$FromDate = $fromDate;
$EndDate = $endDate;
$Text = '';
}else{
$FromDate = $CurrentMonthdate;
$EndDate = $currentDate;
$Text = 'Current Month';
}
if($time_period==''){
	$time_period='Daily';
}
$subquery2 =" and (date(traffic_date) BETWEEN '".$FromDate."' and '".$EndDate."') and time_period='".$time_period."'";

$select_points2=mysqli_query($conn,"select COALESCE(sum(points),0) as TotalPoints2, traffic_date,created_datetime from traffic_points where mobile='$MobileNo' $subqry $subquery2  ORDER BY traffic_date desc"); 

$select_points=mysqli_query($conn,"select COALESCE(sum(points),0) as TotalPoints, traffic_date,title,created_datetime from traffic_points where mobile='$MobileNo' $subqry $subquery2 group by traffic_date, title ORDER BY traffic_date desc"); 
$count_num = mysqli_num_rows($select_points);


if(mysqli_num_rows($select_points2) >> 0){
$TotalPoints2 = 0;
while($row_points2 = mysqli_fetch_array($select_points2)){
$max_point=$count_num*100;
if($max_point>>0){
$Totalpercent = ($TotalPoints2+$row_points2['TotalPoints2'])/$max_point*100;
$TotalPoints2 = $TotalPoints2+$row_points2['TotalPoints2'];
}
}

$MonthPoint  = round($Totalpercent/mysqli_num_rows($select_points2),2);
if($MonthPoint >= 90){
$ColorImage='<img src="assets/images/Our/green-light.png" width="40px" class="ml-1">';
}else if($MonthPoint >= 70 && $MonthPoint <= 90){
$ColorImage='<img src="assets/images/Our/orange-light.png" width="40px" class="ml-1">';
}else{
$ColorImage='<img src="assets/images/Our/red-light.png" width="40px" class="ml-1">';
}
}
?>

<style>
.datainputs{
margin-top:5px;
}
.add_input, .inputRemove{
display: inline-block;
color:#3d3d3d;
text-align:center;
text-decoration:none;
width:auto;
height:40px;
line-height:40px;
border:2px solid #3d3d3d;
padding:0px 15px;
border-radius: 5px;
}
.inputRemove{
cursor:pointer;
}/*.dataTables_length,.pagination{
	display: none;
}*/.dataTables_info{
	margin-bottom: 5px;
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

<form action="#" method="post">
	<div class="card  wow fadeInDown border-top border-0 border-4 border-primary">
<div class="row p-4">
<h4><?=$traffic; ?> <hr></h4>
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="form-control" name="fromDate" value='<?php echo $FromDate; ?>'>
</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type='date' class='result form-control' value='<?php echo $EndDate; ?>' name='endDate'>

</div>
<div class="col-md-6 d-flex mb-20">
    <div class="d-none">
	<label for="inputMenu" class="form-label">Time Period</label><br>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="time_period" id="time_period1" value="Daily" <? if($time_period =='Daily' || $time_period=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="time_period1">Daily</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="time_period" id="time_period2" value="Weekly" <? if($time_period =='Weekly') { echo 'checked'; } ?>>
<label class="form-check-label" for="time_period2">Weekly</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="time_period" id="time_period3" value="Monthly" <? if($time_period =='Monthly') { echo 'checked'; } ?>>
<label class="form-check-label" for="time_period3">Monthly</label>
</div>
</div>
<div class="align-self-end mb-2 ms-4 mt-2" >
<input type="submit" class="btn btn-primary px-5 mt-4" name="Submit" value="Submit">
<a href="manage-traffic-group.php" class="btn btn-danger px-5 mt-4">Back</a>
</div>
</div>


<div class="col-md-4 mb-20">
<h5><?=$Text; ?> Points : <?=$MonthPoint; ?> <?=$ColorImage; ?> </h5>
</div>

</div>
</div>
</form>
<hr/>
<div class="row justify-content-center">

<? if($count_num !=0 ){ ?>
<div class="card col-8 wow fadeInUp">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">Sno</th>
<th class="text-center">Traffic Date</th>
<th class="text-center">Topics</th>
<th class="text-center">Points</th>
<th class="text-center">Capture Date</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_points=mysqli_fetch_array($select_points))
{ 
$SNo = $SNo + 1; 
$khm_id=$row_points['id'];
$Title=$row_points['title'];
$traffic_date=$row_points['traffic_date'];

$type=$row_points['type'];
$created_datetime=$row_points['created_datetime'];
$TotalPoints=$row_points['TotalPoints'];
if($TotalPoints >= 90){
$Color='green';
}else if($TotalPoints >= 70 && $TotalPoints <= 90){
$Color='orange';
}else{
$Color='red';
}

?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td class="w-10" style="border-left: 8px solid <?=$Color; ?>"><?=date('d-m-Y', strtotime($traffic_date))?><?=$Type; ?></td>
<td><?=$Title; ?></td>
<td><?=$TotalPoints; ?></td>
 <td class="w-10"><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>

<? } else{
  echo "No Records Found";
} ?>
</div>
<script src="assets/js/jquery-1.1-min.js"></script>

<script>

</script>

<?php
}
include 'template.php';
?>