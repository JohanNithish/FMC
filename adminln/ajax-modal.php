<?
extract($_REQUEST);
include 'dilg/cnt/join.php';

$ID = $_POST['id'];
if($_POST['act']=='khm') 
{ 
if($ID !='0') {
$select_khm=mysqli_query($conn,"select * from group_khm where id='$ID' "); 
$khm=mysqli_fetch_array($select_khm);
foreach($khm as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  
<div class="col-md-12">
<label for="inputMenu" class="form-label">Group Name</label>
<input type="text" class="form-control" id="type" name="khm_group" value="<?=$khm_group; ?>" placeholder="Group Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? } if($_POST['act']=='question') 
{ 
if($ID !='0') {
$select_information=mysqli_query($conn,"select * from information where id='$ID' "); 
$rowsinfo=mysqli_fetch_array($select_information);
foreach($rowsinfo as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  
<div class="col-md-12">
<label for="inputMenu" class="form-label">Question</label>

<textarea class="form-control" id="inputAddress" placeholder="Question" rows="2" name="question"><?=$question; ?></textarea>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
</div>

<div class="col-md-12">
<label for="inputtext" class="form-label">Video URL</label>
<input type="text" class="form-control" id="youtube_url" name="youtube_url" placeholder="Youtube URL" value="<?=$url; ?>">

</div>

<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? } 

if($_POST['act']=='plan') 
{ 
if($ID !='0') {
$select_plan=mysqli_query($conn,"select * from plan where id='$ID' "); 
$rowsplan=mysqli_fetch_array($select_plan);
foreach($rowsplan as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  
<div class="col-md-12">
<label for="inputtext" class="form-label">Plan Name</label>
<input type="text" class="form-control" id="plan" name="plan" placeholder="Plan" value="<?=$plan; ?>" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
</div>

<div class="col-md-12">
<label for="inputtext" class="form-label">No of Days</label>
<input type="number" class="form-control" id="days" name="days" placeholder="Days" value="<?=$days; ?>" required>
</div>

<div class="col-md-12">
<label for="inputtext" class="form-label">Others</label>
<input type="text" class="form-control" id="others" name="others" placeholder="Others" value="<?=$others; ?>">
</div>

<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? } 

?>
