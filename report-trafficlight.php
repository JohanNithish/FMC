<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$is_active=$_GET['is_active'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];
$time_period = $_GET['time_period'];
$title = $_GET['title'];

if($Submit=='Submit')
{
if($fromDate !='' && $endDate !='')
{
$subqry =" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
$subqry1 =" and (date(session_date) BETWEEN '".$fromDate."' and '".$endDate."')";
}}

function AddPlayTime1($times) {
$minutes = 0; //declare minutes either it gives Notice: Undefined variable
// loop throught all the times
foreach ($times as $time) {
list($hour, $minute) = explode(':', $time);
$minutes += $hour * 60;
$minutes += $minute;
}
$hours = floor($minutes / 60);
$minutes -= $hours * 60;
// returns the time already formatted
return sprintf('%0d.%0d', $hours, $minutes);
}

function AddPlayTime2($times) {
$minutes = 0; //declare minutes either it gives Notice: Undefined variable
// loop throught all the times
foreach ($times as $time) {
list($hour, $minute) = explode('.', $time);
$minutes += $hour * 60;
$minutes += $minute;
}
$hours = floor($minutes / 60);
$minutes -= $hours * 60;
// returns the time already formatted
return sprintf('%0d.%0d', $hours, $minutes);
}

$currentYear = date('Y');
$currentMonth = date('n');

for ($month = 1; $month <= $currentMonth; $month++) {
    $num_days = cal_days_in_month(CAL_GREGORIAN, $month, $currentYear);
    for ($day = 1; $day <= $num_days; $day++) {
        $MOnthss = date('Y-m-d', strtotime("$currentYear-$month-$day"));
        $Montharr[] = date('d-m', strtotime("$day-$month-$currentYear"));

$sel_month = mysqli_query($conn,"SELECT count(*) as month_count, traffic_date FROM traffic_points where traffic_date = '$MOnthss' and time_period='$time_period' and title='$title' and mobile='$tmobile' $subqry1 GROUP BY traffic_date");
$tot_months = mysqli_num_rows($sel_month); 
$months_list=mysqli_fetch_array($sel_month);
if($tot_months >> 0){
$MonthsListCount =$months_list['month_count'];
$Counts = $MonthsListCount/7;
}else{
$MonthsListCount = '0';
$Counts=0;
}

$sel_month1 = mysqli_query($conn,"SELECT COALESCE(sum(points),0) as TotalPoints2, count(*) as Rowcount FROM traffic_points where traffic_date = '$MOnthss' and time_period='$time_period' and title='$title' and mobile='$tmobile' $subqry1 GROUP BY traffic_date");
$tot_months1 = mysqli_num_rows($sel_month1); 
$months_list1=mysqli_fetch_array($sel_month1);
if($tot_months1 >> 0){
$MonthsListCount1 =$months_list1['TotalPoints2'];
$MonthsListCount1 = $MonthsListCount1/$Counts;
}else{
$MonthsListCount1 = '0';
}
if($MonthsListCount1 >= 90){
$Color='green';
}else if($MonthsListCount1 >= 70 && $MonthsListCount1 <= 90){
$Color='orange';
}else{
$Color='red';
}
$dataarr[] = "{y:".$MonthsListCount1.",color:'".$Color."'}";

}
} 
$json = json_encode($dataarr);
$MonthsDatalist1 = json_encode($Montharr);
$json = str_replace('"','',$json);
//ajax status activation ends
?>
<link href="assets/plugins/highcharts/css/highcharts.css" rel="stylesheet" />
<style>
.highcharts-data-label text, text.highcharts-data-label{
fill: none;
}
.highcharts-credits{
display: none;
}
</style>
<div class="page-content">

<!-- <form action="#" method="post">
<div class="row">
<div class="col-md-4 mb-20">
<label class="form-label">From Date</label>
<input type='date' class='result form-control' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'>

</div>
<div class="col-md-4 mb-20">
<label class="form-label">To Date</label>
<input type='date' class='result form-control' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>

</div>
<div class="col-md-4 mb-20">
<label class="form-label"></label><br>
<input type="submit" class="btn btn-primary px-5 aling-cent" name="Submit" value="Submit">

</div>

</div>
</form> -->
<!--end breadcrumb-->

<!--end row-->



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


</div>
</div>

<div id="container" style="height: 400px;"></div>
<script src="assets/js/highchart.js"></script>

<script>
// Sample data for the chart
//  var data = [
//     { y: 5, color: 'red' },
//     { y: 10, color: 'green' },
//     { y: 15, color: 'orange' },
//     { y: 20, color: 'green' },
//     { y: 25, color: 'red' }
// ];
var data = <?=$json; ?>;


// Create the chart
Highcharts.chart('container', {
chart: {
type: 'column'
},
title: {
text: 'Traffic Light Chart (<?=$title; ?>)'
},
xAxis: {
categories: <?=$MonthsDatalist1; ?>
},
yAxis: {
title: {
text: 'Values'
}
},
series: [{
name: 'Yearly Charts - <?=$currentYear; ?>',
data: data,
color: '#000'// Set a specific color for all columns
}]
});
</script>
<?php

}

include 'template.php';

?>