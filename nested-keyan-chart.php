<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$tmobile = $_SESSION['PHNUMBER'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Type="nested";

$topic_name=$_GET['topic_name'];

$select_group_name=mysqli_query($conn,"select * from group_keyan_chart where mobile='$tmobile' and topic_name='$topic_name' group by topic_name order by id  desc ");
$row_group_name=mysqli_fetch_array($select_group_name);
$group_name=$row_group_name['group_name'];
if($Submit=='Save')
{
$tot_count = 0;
$countwhat = count($keyan_value);
for($i=0; $i<$countwhat; $i++)
{
$Keyan_value=addslashes($keyan_value[$i]);
$Keyan_title=addslashes($keyan_title[$i]);
$insert_infinite=mysqli_query($conn,"INSERT INTO keyan_chart set mobile='$tmobile', keyan_topic='$topic_name',  type='$Type', group_name='$group_name', keyan_title='$Keyan_title', keyan_value='$Keyan_value', created_datetime='$currentTime'");
}
if($insert_infinite)
{
$msg = 'Nested Keyan Chart Added Successfully';

header('Location:add-keyan-chart.php?group_name='.$group_name.'&msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{

	$del_education = mysqli_query($conn,"delete from keyan_chart where keyan_topic = '$topic_name' and  type = '$Type' and  mobile = '$tmobile'");
$countwhat = count($keyan_value);

for($i=0; $i<$countwhat; $i++)
{
$Keyan_value=addslashes($keyan_value[$i]);
$Keyan_title=addslashes($keyan_title[$i]);
$update_infinite=mysqli_query($conn,"INSERT INTO keyan_chart set mobile='$tmobile', keyan_topic='$topic_name', group_name='$group_name', type='$Type', keyan_value='$Keyan_value', keyan_title='$Keyan_title', created_datetime='$currentTime'");
}
if($update_infinite)
{
$msg = 'Nested Keyan Chart Updated Successfully';
header('Location:add-keyan-chart.php?group_name='.$group_name.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_values=mysqli_query($conn,"select * from keyan_chart where mobile='$tmobile' and keyan_topic='$topic_name' and type='$Type' order by id asc"); 
$CountAbout = mysqli_num_rows($sel_values); 
if($CountAbout==0 && $Type=='nested'){
$sel_nested1=mysqli_query($conn,"select * from keyan_chart where mobile='$tmobile' and keyan_topic='$topic_name' and keyan_title='Fortuner Mindset' order by id asc"); 
$rowsnested1=mysqli_fetch_array($sel_nested1);
$keyan_value_nested1=$rowsnested1['keyan_value'];
$sel_nested2=mysqli_query($conn,"select * from keyan_chart where mobile='$tmobile' and keyan_topic='$topic_name' and keyan_title='Crystal Clear Clarity' order by id asc"); 	
$rowsnested2=mysqli_fetch_array($sel_nested2);
$keyan_value_nested2=$rowsnested2['keyan_value'];
}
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
<div class="col-xl-11 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center justify-space-between">
<h3 class="mb-0 text-uppercase"><?if($Type=='nested'){echo "Nested ";}?>Keyan Chart <small class="fs-5 text-capitalize">(<?=$topic_name ;?>)</small></h3>
<div>
	<?if($CountAbout!=0 || $Type=='nested'){?>
<a href="keyan-chart.php?topic_name=<?=$topic_name;?>" class="btn btn-primary">Keyan Chart</a>
<?}?>
<a href="add-keyan-chart.php?group_name=<?=$group_name;?>" class="btn btn-danger">Back</a>
</div>
</div>

<hr/>
<div class="row align-items-center">
<div class="col-lg-6">
<img src="assets/images/Our/keyan.png" width="100%">
</div>
<? if($CountAbout==0){ ?>
<div class="col-lg-6 gap-3 keyan row">
<input type="hidden" name="keyan_title[]" value="Becoming Fortuner through franchises" >
<input type="text" name="keyan_value[]" placeholder="KEYAN CHART..."s value="<?=$keyan_value_nested2;?>" class="form-control mb-3 w-70 " required>
<input type="hidden" name="keyan_title[]" value="Performance marketing & Branding">
<input type="text" name="keyan_value[]" value="" placeholder="KEYAN CHART..." class="form-control mb-3 w-70" required>
<input type="hidden" name="keyan_title[]" value="Culture & System">
<input type="text" name="keyan_value[]" value="" placeholder="KEYAN CHART..." class="form-control mb-3 w-70" required>
<input type="hidden" name="keyan_title[]" value="Crystal Clear Clarity">
<input type="text" name="keyan_value[]" value="" placeholder="KEYAN CHART..." class="form-control mb-3 w-70" required>
<input type="hidden" name="keyan_title[]" value="Fortuner Mindset">
<input type="text" name="keyan_value[]" placeholder="KEYAN CHART..." value="<?=$keyan_value_nested1;?>" class="form-control w-70" required>
</div>
<?}else{?>
	<div class="col-lg-6 gap-3 keyan row">
<?while($rowsinfo=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$traffic_id=$rowsinfo['id'];
$keyan_topic=$rowsinfo['keyan_topic'];
$keyan_title=$rowsinfo['keyan_title'];
$keyan_value=$rowsinfo['keyan_value'];
?>


<input type="hidden" name="keyan_title[]" value="<?=$keyan_title;?>">
<input type="text" name="keyan_value[]" value="<?=$keyan_value;?>" placeholder="KEYAN CHART..." class="form-control mb-3 w-70" required>
<?}?>
</div>
<?}?>

</div>
<div class="col-12 text-center mt-3">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($CountAbout >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div></div></div></div></div>
</form>
<script src="assets/js/addmore.js"></script>
<?php

}

include 'template.php';

?>