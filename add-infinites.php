<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$countwhat = count($session);
for($i=0; $i<$countwhat; $i++)
{
$Session=addslashes($session[$i]);
$From_time=addslashes($from_time[$i]);
$To_time=addslashes($to_time[$i]);
$Program=addslashes($program[$i]);
$From_min=addslashes($from_min[$i]);
$To_min=addslashes($to_min[$i]);
$From_mer=addslashes($from_mer[$i]);
$To_mer=addslashes($to_mer[$i]);
if($Program!=''){
$insert_infinite=mysqli_query($conn,"INSERT INTO infinite set mobile='$tmobile', session='$Session', from_time='$From_time', to_time='$To_time', from_min='$From_min', to_min='$To_min', from_meridiem='$From_mer', to_meridiem='$To_mer', day='$Type', program='$Program', created_datetime='$currentTime'");
}
}
if($insert_infinite)
{
$msg = 'Infinite Added Successfully';

header('Location:infinites.php?day='.$Type.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_education = mysqli_query($conn,"delete from infinite where day = '$Type' and  mobile = '$tmobile'");

$tot_count = 0;
$countwhat = count($session);

for($i=0; $i<$countwhat; $i++)
{
$Session=addslashes($session[$i]);
$From_time=addslashes($from_time[$i]);
$To_time=addslashes($to_time[$i]);
$From_min=addslashes($from_min[$i]);
$To_min=addslashes($to_min[$i]);
$Program=addslashes($program[$i]);
$From_mer=addslashes($from_mer[$i]);
$To_mer=addslashes($to_mer[$i]);
if($Program!=''){
$update_infinite=mysqli_query($conn,"INSERT INTO infinite set mobile='$tmobile', session='$Session', from_time='$From_time', from_min='$From_min', to_time='$To_time',to_min='$To_min', from_meridiem='$From_mer', to_meridiem='$To_mer', day='$Type', program='$Program', created_datetime='$currentTime'");
}
}
if($update_infinite)
{
$msg = 'Infinites Updated Successfully';
header('Location:infinites.php?day='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_values=mysqli_query($conn,"select * from infinite where day='$Type' and mobile='$tmobile' order by id asc"); 
$CountAbout = mysqli_num_rows($sel_values); 
?>

<body >
<form action="#" method="post" enctype="multipart/form-data" name="form1">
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
<div class="col-xl-11  wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<h3 class="mb-0 text-uppercase"><?=$Type; ?> </span></h3>
<a href="infinites.php?day=<?=$Type;?>" class="btn btn-danger">Back</a>

</div>

<hr/>
<div class="card-body col-lg-12 pb-1 pt-1">
<div class="table-responsive">
<table id="" class="wobtbl table table-striped table-bordered " style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="table-infinite vertical-middle">
<div class="text-center">
	<label class="form-label color-fff">Session</label>
</div>
</th>
<th class="table-infinite vertical-middle text-center">
<div class=" ">
<label class="form-label color-fff mb-0">From Time</label>
<br>
<hr class="w-100 m-0">
<div class="row">
<div class="w-40">
<label class="form-label color-fff mb-0">Hours</label>
</div>
<div class="w-30 ps-0">
<label class="form-label color-fff mb-0">Minutes</label>
</div>
<div class="w-30 ps-0">
<label class="form-label color-fff mb-0">Meridiem</label>
</div>
</div>
</div>
</th>
<th class="table-infinite vertical-middle text-center">
<div class=" ">
<label class="form-label color-fff">To Time</label>
<hr class="w-100 m-0">
<div class="row">
<div class="w-40">
<label class="form-label color-fff mb-0">Hours</label>
</div>
<div class="w-30 ps-0">
<label class="form-label color-fff mb-0">Minutes</label>
</div>
<div class="w-30 ps-0">
<label class="form-label color-fff mb-0">Meridiem</label>
</div>
</div> 
</div>
</th>
<th class="vertical-middle text-center">
<div class="">
	<label class="form-label color-fff">Program</label>
</div>
</th>
</tr>
</thead>
</div>
<tbody>
<? if($CountAbout == 0){
	for ($i = 1; $i <= 8; $i++){

?>

	<tr>
<td>
<div class=" align-self-center ">
<h6>Session <?=$i ?></h6>
<input type="hidden" name="session[]" id="session" value="Session <?=$i ?>" >
<!-- <input type="hidden" name="timing[]" id="timing" value="<? if($i<=3){echo "AM";}else{echo "PM";}  ?>" > -->
</div>
</td>
<td>
<div class=" d-flex gap-2 mb-2 ">
<select class="form-select w-40" name="from_time[]" id="from_time" >
<option value="">hrs</option>
<? for ($x = 1; $x <= 12; $x++) {?>
<option value="<?=$x?>" <? if($from_time==$x){echo "selected";} ?>><?=$x?></option>
<? } ?>
</select>
<select class="form-select w-30 spc-space" name="from_min[]" id="from_min" >
<option value="">min</option>
<option value="00" <? if($from_min=="00" || $from_min==""){echo "selected";} ?>>00</option>
<option value="15" <? if($from_min=="15"){echo "selected";} ?>>15</option>
<option value="30" <? if($from_min=="30"){echo "selected";} ?>>30</option>
<option value="45" <? if($from_min=="45"){echo "selected";} ?>>45</option>
</select>
<select class="form-select w-30 spc-space" name="from_mer[]" id="from_mer" >
<option value="AM" <? if($timing=="AM" || $timing==""){echo "selected";} ?>>AM</option>
<option value="PM" <? if($timing=="PM"){echo "selected";} ?>>PM</option>
</select>
</div>
</td>
<td>
<div class=" d-flex gap-2 mb-2 ">
<select class="form-select w-40" name="to_time[]" id="to_time" >
<option value="">hrs</option>
<? for ($y = 1; $y <= 12; $y++) {?>
<option value="<?=$y?>"><?=$y?></option>
<? } ?>
</select>
<select class="form-select w-30" name="to_min[]" id="to_min" >
<option value="">min</option>
<option value="00" <? if($to_min=="00" || $to_min==""){echo "selected";} ?>>00</option>
<option value="15" <? if($to_min=="15"){echo "selected";} ?>>15</option>
<option value="30" <? if($to_min=="30"){echo "selected";} ?>>30</option>
<option value="45" <? if($to_min=="45"){echo "selected";} ?>>45</option>
</select>
<select class="form-select w-30 spc-space" name="to_mer[]" id="to_mer" >
<option value="AM" <? if($timing=="AM" || $timing==""){echo "selected";} ?>>AM</option>
<option value="PM" <? if($timing=="PM"){echo "selected";} ?>>PM</option>
</select>
</div>
</td>
<td>
<div class=" mb-2 ">
<input type="text" class="form-control"   id="program" name="program[]" placeholder="Programs" >
</div>
</td>
</tr>

<? }  ?></tbody><? }else{?><tbody><?
for ($i = 1; $i <= 8; $i++){
$newSess="Session ".$i;
$sel_values=mysqli_query($conn,"select * from infinite where day='$Type' and mobile='$tmobile' and session='$newSess' order by id asc");
$row_infinite=mysqli_fetch_array($sel_values);
$SNo = $SNo + 1; 
$session=$row_infinite['session'];
$day=$row_infinite['day'];
$from_time=$row_infinite['from_time'];
$to_time=$row_infinite['to_time'];
$from_min=$row_infinite['from_min'];
$to_min=$row_infinite['to_min'];
$to_meridiem=$row_infinite['to_meridiem'];
$from_meridiem=$row_infinite['from_meridiem'];
$program=$row_infinite['program'];
?>

	<tr>
<td>
<div class="align-self-center">
<h6><?=$newSess ?></h6>
<input type="hidden" name="session[]" id="session" value="<?=$newSess ?>" >
</div>
</td>
<td>
<div class="mb-2 d-flex gap-2">
<select class="form-select w-40" name="from_time[]" id="from_time" >
<option value="">hrs</option>
<? for ($x = 1; $x <= 12; $x++) {?>
<option value="<?=$x?>" <? if($from_time==$x){echo "selected";} ?>><?=$x?></option>
<? } ?>
</select>
<select class="form-select w-30" name="from_min[]" id="from_min" >
<option value="">min</option>
<option value="00" <? if($from_min=="00"){echo "selected";} ?>>00</option>
<option value="15" <? if($from_min=="15"){echo "selected";} ?>>15</option>
<option value="30" <? if($from_min=="30"){echo "selected";} ?>>30</option>
<option value="45" <? if($from_min=="45"){echo "selected";} ?>>45</option>
</select>
<select class="form-select w-30 spc-space" name="from_mer[]" id="from_mer" >
<option value="AM" <? if($from_meridiem=="AM" || $from_meridiem==""){echo "selected";} ?>>AM</option>
<option value="PM" <? if($from_meridiem=="PM"){echo "selected";} ?>>PM</option>
</select>
</div>
</td>
<td>
<div class="mb-2 d-flex gap-2">
<select class="form-select w-40" name="to_time[]" id="to_time" >
<option value="">hrs</option>
<? for ($y = 1; $y <= 12; $y++) {?>
<option value="<?=$y?>" <? if($to_time==$y){echo "selected";} ?>><?=$y?></option>
<? } ?>
</select>
<select class="form-select w-30" name="to_min[]" id="to_min" >
<option value="">min</option>
<option value="00" <? if($to_min=="00"){echo "selected";} ?>>00</option>
<option value="15" <? if($to_min=="15"){echo "selected";} ?>>15</option>
<option value="30" <? if($to_min=="30"){echo "selected";} ?>>30</option>
<option value="45" <? if($to_min=="45"){echo "selected";} ?>>45</option>
</select>
<select class="form-select w-30 spc-space" name="to_mer[]" id="to_mer" >
<option value="AM" <? if($to_meridiem=="AM" || $to_meridiem==""){echo "selected";} ?>>AM</option>
<option value="PM" <? if($to_meridiem=="PM"){echo "selected";} ?>>PM</option>
</select>
</div>
</td>
<td>
<div class="mb-2 d-flex gap-2">
<input type="text" class="form-control" value="<?=$program ?>"  id="program" name="program[]" placeholder="Programs" >
</div>
</td>
</tr>
</div>
	<? }?></tbody> <?} ?>
</table>
</div>
</div>
<div class="col-12 text-center">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountAbout >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div></div></div></div></div>
</form>
<script src="assets/js/addmore.js"></script>
<?php

}

include 'template.php';

?>