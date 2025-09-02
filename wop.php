<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Act=$_GET['act'];
$Type_del=$_GET['type'];
$TYPE=$_GET['types'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$tmobile = $_SESSION['PHNUMBER'];

if($Act=='delete')
{
$del_operation = mysqli_query($conn,"delete from wop where type = '$Type_del' and mobile = '$tmobile'");
if($del_operation)
{
$alert_msg = 'Wheel of Process Deleted Successfully';
header('Location:wop.php?msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to Deleted try once again!!!';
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
</div> <? } ?>
<div class="row align-items-center justify-content-center">
<?
$sel_values=mysqli_query($conn,"select * from wop where 1=1 and type='$TYPE' and category='' and mobile='$tmobile' group by type order by type asc");

$CountWop = mysqli_num_rows($sel_values); 
if($CountWop>>0){
while($row_wop=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1;
$type=$row_wop['type'];
$sel_divs=mysqli_query($conn,"select * from wop where 1=1 and category='' and type='$type' and mobile='$tmobile' group by topic order by type asc");
$row_divs = mysqli_num_rows($sel_divs);
?>
<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".<?=$SNo;?>s">
<div class="card bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
 <div class="text-uppercase khm-head"><?=$type;?></div> 

<div class="ms-auto">
<div class="col">
<a href="add-wop.php?type=<?=$type;?>" class="wob-edit btn btn btn-primary">Edit</a>
</div>
</div>
</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Topic</th>
<th class="d-flex justify-content-center">
<?
$sel_wob=mysqli_query($conn,"select * from wop where 1=1 and type='$type' and category='' and mobile='$tmobile' order by id asc"); 
$num_count=mysqli_num_rows($sel_wob);


$output='';
$total_ratting=0;
$SNo=0;
while($row_wop_list=mysqli_fetch_array($sel_wob))
{ 
$SNo = $SNo + 1; 
$topic=$row_wop_list['topic'];
$ratting=$row_wop_list['ratting'];
$sel_systems=mysqli_query($conn,"select count(*) as TotalRowss, COALESCE(sum(ratting),0) as TotalSystemRattings from wop where 1=1 and type='$type' and category='$topic' and mobile='$tmobile' order by id asc");
$rowsystems = mysqli_fetch_array($sel_systems);
$CountSystemts = $rowsystems['TotalRowss'];
$TotalSysemtRattings = $rowsystems['TotalSystemRattings'];

if($CountSystemts >> 0){
$System_ratting = round($TotalSysemtRattings/$CountSystemts,2);
$ratting = $System_ratting.'<a href="manage-wop-category.php?type='.$type.'&category='.$topic.'" class="system-add"><img src="assets/images/Our/eye.png" style="width: 25px;"></a>';

}else{
$System_ratting=$ratting;	
$ratting = $System_ratting.'<a href="manage-wop-category.php?type='.$type.'&category='.$topic.'" class="system-add"><img src="assets/images/Our/plus.png" style="width: 25px;"></a>';
}

$output .= '<tr><td>'.$topic.'</td><td>'.$ratting.'</td></tr>';
$total_ratting = $total_ratting + $System_ratting;
$ChartLable=$ChartLable.'"'.$topic.'", ';
$ChartValue=$ChartValue.''.$System_ratting.', ';

}
echo round($total_ratting/$SNo,2);
 ?>
</th>
</tr>
</thead>
<tbody>

<?=$output; ?>


</tbody>
</table>
</div>
</div>
</div>
</div>
<?if($SNo>=3){?>

<div class="col-xl-6 wow fadeInLeft" >
<div class="card">
<div class="card-body bg-theme">
<div class="chart-container1">
<canvas id="chart4" height="200"></canvas>
</div>


</div>
</div>
</div>

<?} } }else{
echo "No Records Found!!";
}?>
</div>
<script src="assets/js/jquery.min.js"></script>
<script>
$(function () {
"use strict";


new Chart(document.getElementById("chart4"), {
type: 'radar',
data: {
labels: [<?=rtrim($ChartLable, ', ');?>],
datasets: [{
fill: true,
backgroundColor: "#ffffff00",
borderColor: "#0d6efd",
pointBorderColor: "#0d6efd",
pointBackgroundColor: "#0d6efd",
pointBorderWidth:5,
data: [10,10,10,10,10,10,10,10,10,10]
}, {
label: "10",
fill: true,
backgroundColor: "#ffffff00",
borderColor: "rgb(250 81 58)",
pointBorderColor: "rgb(250 81 58)",
pointBackgroundColor: "rgb(250 81 58)",
pointBorderColor: "rgb(250 81 58)",
pointBorderWidth:5,

data: [<?=rtrim($ChartValue, ', ');?>]
}]
},
options: {
position: `left`,

scale: {
ticks: {
beginAtZero: true,
min: 0,

userCallback: function(label, index, labels) {
if (Math.floor(label) === label) {
return label;
}
},
},
pointLabels: {
fontSize: 10,
fontColor:'white'

},

gridLines: {
color: '#fff'
},
angleLines: {
color: '#fff',

}

}, legend: {

display:false
},

}
});

});


</script>
<?php
}
include 'template.php';
?>