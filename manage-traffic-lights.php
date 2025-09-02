<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$Traffic = $_GET['traffic'];
$view = $_GET['view'];
$SelLight = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$tmobile' and title='$Traffic'");
$Selperiod = mysqli_query($conn,"SELECT * FROM traffic_group where mobile='$tmobile' and title='$Traffic'");
$rowtime = mysqli_fetch_array($Selperiod);
$Time_Period = $rowtime['time_period'];

$Sel_date = mysqli_query($conn,"SELECT MAX(traffic_date) AS max_date FROM traffic_points where  mobile='$tmobile' and title='$Traffic'");
$row_date= mysqli_fetch_array($Sel_date);
$max_Date = $row_date['max_date'];


// if($Time_Period=='Daily' && $max_Date!=''){
// $max_Date=date('Y-m-d', strtotime('+1 days', strtotime($max_Date))); 
// }
// elseif($Time_Period=='Weekly' && $max_Date!=''){
// $max_Date= date('Y-m-d', strtotime('+7 days', strtotime($max_Date)));
// }
// elseif($Time_Period=='Monthly' && $max_Date!=''){
// $max_Date= date('Y-m-d', strtotime('+1 month', strtotime($max_Date)));
// }else{
// $date_min=''; 
// // $max_Date = $currentDate;
// }

if(mysqli_num_rows($SelLight) == 0){
header("location:manage-traffic-topics.php?traffic=".$Traffic);
}

if($Submit=='Save')
{
	$Seldate = mysqli_query($conn,"SELECT * FROM traffic_points where mobile='$tmobile' and title='$Traffic' and traffic_date='$date'");
	if(mysqli_num_rows($Seldate) == 0){
$tot_count = 0;
$Counttopic = count($topics);
for($i=0; $i<$Counttopic; $i++)
{
$points=$_POST['points'.$i];
$Topic=addslashes($topics[$i]);
$Type=addslashes($type[$i]);
$Points=addslashes($points);
$MaxPoints=addslashes($max_points[$i]);
$insert_traffic=mysqli_query($conn,"INSERT INTO traffic_points set topic = '$Topic', mobile = '$tmobile', type='$Type', points='$Points', title='$Traffic', time_period='$Time_Period', traffic_date='$date', max_points='$MaxPoints', created_datetime='$currentTime'");
}
if($insert_traffic)
{
$msg = 'Added Successfully';

header('Location:manage-traffic-group.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}
else{
	$alert_msg = 'Points are already added at the respective date!!!';   
}
}
$date_frmt=date("Y-m-d", strtotime($view));
$sel_values=mysqli_query($conn,"select count(*) as Rowcount, Coalesce(sum(points)) as TotalPoints from traffic_points where 1=1 and mobile='$tmobile' and traffic_date='$date_frmt' and title='$Traffic' order by id asc"); 
$RowTraffic = mysqli_fetch_array($sel_values); 
$Counttraffic = $RowTraffic['Rowcount'];
$TotalPoints = $RowTraffic['TotalPoints'];
?>
<style>
.ml-2{
	margin-left: 0.7rem;
}
</style>
<body onload="get_date('<?=$currentDate; ?>');">
<form action="#" method="post"  onsubmit="checkForm();" enctype="multipart/form-data" name="form1">
<div class="row form-label">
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
<div class="row justify-content-center">
<div class="col-xl-8">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
</div>
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
	<? if($view != ''){?>
<h5 class="mb-2 mb-4 fs-3">Date : <?=$view; ?>
<label class="trafic-points">Today Points: <?=$TotalPoints; ?></label>
</h5>
<? } else{ ?>
<div class="mt-2 mb-4 d-flex align-items-center justify-space-between">
<div class="d-flex align-items-center">
<label class="fs-3 ">Date:</label>
<input type="date" name="date" max="<?=$currentDate; ?>" value="<?=$currentDate; ?>" onchange="get_date(this.value)" class="ml-2 " required>
</div>
<div>
<a href="manage-traffic-group.php" class="btn btn-danger">Back</a>	
</div>
</div>
<p class="trafic-label mb-3" id="alt_msg">Points are already added at the respective date, Kindly select another date!!!</p>
<? } ?>

<? 

$sel_traffic = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$tmobile' and title='$traffic' group by type order by id asc");
$SNo = 0;
$Sno_id = 0;
$NameNo = 0;
while($row_traffic = mysqli_fetch_array($sel_traffic)){
$SNo = $SNo+1;
?>
<? if($SNo !='1'){ echo "<hr />"; } ?>
<h5 class=""><?=$row_traffic['type']; ?></h5>
<? $sel_traffic1 = mysqli_query($conn,"SELECT * FROM traffic_light where mobile='$tmobile' and type='".$row_traffic['type']."' and title='$Traffic' order by id asc");
$SNo = 0;

while($row_traffic1 = mysqli_fetch_array($sel_traffic1)){
$SNo = $SNo+1; 
$sel_points = mysqli_query($conn,"select * from traffic_points where mobile='$tmobile' and type='".$row_traffic1['type']."' and topic='".$row_traffic1['topic']."' and traffic_date='$date_frmt' ");
$row_points = mysqli_fetch_array($sel_points);
?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-4 col-ms-22">
<input type="hidden" class="form-control" value="<?=$row_traffic1['topic']; ?>"  id="topics1" name="topics[]" placeholder="Category 1" required>
<h6><?=$SNo; ?> ) <?=$row_traffic1['topic']; ?></h6>
</div>
<div class="col-md-4 col-ms-68">

<input type="hidden" class="form-control" value="<?=$row_traffic1['type']; ?>" id="type4" name="type[]" placeholder="How Much" required>
<? if($SNo==1){
$BtnValue=20;
$BtnMinus=4;
}elseif($SNo==2){
$BtnValue=15;
$BtnMinus=3;
}elseif($SNo==3){
$BtnValue=5;
$BtnMinus=1;
}?>
<div class="star-col true-star" id="category<?=$NameNo;?>">
<input class="star star-5" id="star-<?=$Sno_id=$Sno_id+1;?>" type="radio" name="points<?=$NameNo;?>" value="<?=$BtnValue=$BtnValue;?>" <? if($num_stars==5){echo "checked";} ?>/>
<label class="star star-5" for="star-<?=$Sno_id?>"></label>
<input class="star star-4" id="star-<?=$Sno_id=$Sno_id+1;?>" type="radio" name="points<?=$NameNo;?>" value="<?=$BtnValue=$BtnValue-$BtnMinus;?>" <? if($num_stars==4){echo "checked";} ?>/>
<label class="star star-4" for="star-<?=$Sno_id?>"></label>
<input class="star star-3" id="star-<?=$Sno_id=$Sno_id+1;?>" type="radio" name="points<?=$NameNo;?>" value="<?=$BtnValue=$BtnValue-$BtnMinus;?>" <? if($num_stars==3){echo "checked";} ?> />
<label class="star star-3" for="star-<?=$Sno_id?>"></label>
<input class="star star-2" id="star-<?=$Sno_id=$Sno_id+1;?>" type="radio" name="points<?=$NameNo;?>" value="<?=$BtnValue=$BtnValue-$BtnMinus;?>" <? if($num_stars==2){echo "checked";} ?>/>
<label class="star star-2" for="star-<?=$Sno_id?>"></label>
<input class="star star-1" id="star-<?=$Sno_id=$Sno_id+1;?>" type="radio" name="points<?=$NameNo;?>" value="<?=$BtnValue=$BtnValue-$BtnMinus;?>" <? if($num_stars==1){echo "checked";} ?>/>
<label class="star star-1" for="star-<?=$Sno_id?>"></label>
</div>
<? $NameNo = $NameNo+1;?>
<input type="hidden" class="form-control" value="<?=$row_traffic1['points']; ?>" id="points1" name="max_points[]" placeholder="Points" required>

</div>
<div class="col-md-4 col-ms-68 align-self-center"><p class="trafic-label">( For <?=$row_traffic1['points']; ?> Points )</p></div>
</div>
<? } } ?>

</div>

<? if($view == ''){?>
<div class="col-12 mt-2" id="submit_btn" style="display: none;">
<input type="submit" name="Submit" id="" class="btn btn-primary px-5" value="Save" >
<? } ?>
</div> 
</div>
</div></div></div></div></div></div>
</form>
<script>
$('#submit_btn').hide();
function get_date(val){
$.ajax({
url: "ajax-traffic-date.php", 
type: "POST",
data: "traffic="+val+"&title=<?=$Traffic?>&time_period=<?=$Time_Period?>",
success: function(result){

if(result==0){
	$('#submit_btn').show();
	$('#alt_msg').hide();
}else{
	$('#submit_btn').hide();
	$('#alt_msg').show();
}
}});
}
</script>
<script type="text/javascript">
function checkForm(){
for(i=0;i<7;i++)
{
if(! $('input[name="points'+i+'"]:checked').val()) {
$('#category'+i).addClass('alert-radio');
event.preventDefault();return 
}else{
$('#category'+i).removeClass('alert-radio');
}
} 
}
</script>
<?php
}
include 'template.php';
?>