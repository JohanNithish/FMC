<?
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDay = date('Y-m-d');

$tmobile = $_POST['phone'];
$sel_ValueTimes=mysqli_query($conn,"select * from value_time where  mobile='$tmobile' order by id asc"); 
if(mysqli_num_rows($sel_ValueTimes)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
$rows_Valuetimes=mysqli_fetch_array($sel_ValueTimes);
$SNo=$SNo+1;
$DOB=$rows_Valuetimes['dob'];
$LifeTimes=$rows_Valuetimes['lifetime'];
 
 function calc_age($date)
{
   return((int)date_diff(date_create($date),date_create('today'))->y);
}
$AGe = calc_age($DOB);
$date_birth=date('Y-m-d '.$DOB);
$BalLifeTimes = $LifeTimes - $AGe;
// $LivingHrs = ($BalLifeTimes * 365) *24;

$futureDate=date('Y-m-d', strtotime('+'.$LifeTimes.' year', strtotime($DOB)));
$d1= new DateTime($futureDate." 00:00:00"); 
$d2= new DateTime(date('Y-m-d H:i:s')); 
$interval= $d1->diff($d2); 
// echo DateTime(date($interval));
 $TotHrs = $interval->format('%d date %m month %Y year %d days : %h hrs : %i min');
$LivingHrs = ($interval->days * 24) + $interval->h; 
$LivingMin = round(($interval->i /(365*24)) + $interval->i,1);
$LivingSec = round(($interval->s /(365*24*60)) + $interval->s,1);

$ActualLivingHrs = $LivingHrs / 2;

$datetime1 = date('Y-m-d H:i:s');
$datetime2 =  $futureDate." 00:00:00";
$timestamp1 = strtotime($datetime1);
$timestamp2 = strtotime($datetime2);
$averageTimestamp = ($timestamp1 + $timestamp2) / 2;
$middleDatetime = new DateTime(date("Y-m-d H:i:s", $averageTimestamp));
$avgInterval= $middleDatetime->diff($d2);
$AvgHrs = $avgInterval->format('%d date %m month %Y year %d days : %h hrs : %i min');
$AvgLivingHrs = ($avgInterval->days * 24) + $avgInterval->h;
$AvgLivingMin = round(($avgInterval->i /(365*24)) + $avgInterval->i,1);
$AvgLivingSec = round(($avgInterval->s /(365*24*60)) + $avgInterval->s,1);

$countdown1=$LivingHrs . " hrs : " . $LivingMin . " min : " . $LivingSec . " sec";
$countdown2=$AvgLivingHrs . " hrs : " . $AvgLivingMin . " min : " . $AvgLivingSec . " sec";

}

?>
<script type="text/javascript">
	$("#countdown1").html("<?=$countdown1;?>");
$("#countdown2").html("<?=$countdown2;?>");
</script>