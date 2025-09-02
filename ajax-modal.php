<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
$ID = $_POST['id'];
$MobileNo = $_SESSION['PHNUMBER'];
$Group_name = $_POST['group_name'];
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');


if($_POST['act']=='charity') 
{ 
if($ID !='0') {
$select_charity=mysqli_query($conn,"select * from charity where id='$ID' "); 
$row_charity=mysqli_fetch_array($select_charity);
foreach($row_charity as $K1=>$V1) $$K1 = $V1;
}
if($charity_date==''){
$charity_date=$currentDate;
}else{
$charity_date=$charity_date;
}

?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($ID=='0'){ echo "Add"; } else{ echo "Update"; } ?> Charity</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Date</label>
<input type="date" class="form-control text-left" id="charity_date1" name="charity_date" value="<?=$charity_date;?>" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" required>
</div>
<div class="col-md-12 col-ms-68">
<label for="inputMenu"class="form-label">Select Category</label>
<select class="form-select" name="category" >
<option value="">Select Category</option>
<option value="Food Relief"<?if($category=="Food Relief"){echo"selected";}?> >Food Relief</option>
<option value="Education" <?if($category=="Education"){echo"selected";}?>>Education</option>
<option value="Spiritual Places" <?if($category=="Spiritual Places"){echo"selected";}?>>Spiritual places</option>
<option value="Healthcare" <?if($category=="Healthcare"){echo"selected";}?>>Healthcare</option>
<option value="Environment" <?if($category=="Environment"){echo"selected";}?>>Environment</option>
<option value="Arts and Culture" <?if($category=="Arts and Culture"){echo"selected";}?>>Arts and Culture</option>
<option value="Animal Care" <?if($category=="Animal Caref"){echo"selected";}?>>Animal Care</option>
<option value="Others" <?if($category=="Others"){echo"selected";}?>>Others</option>
</select>
</div>
<div class="col-md-12 col-ms-68">
<label for="inputMenu" class="form-label ">Amount</label>
<input type="number" class="form-control" id="amount1" name="amount"  placeholder="Rs." value="<?=$amount;?>" required>
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>

<? }
if($_POST['act']=='groupKeyan') 
{ 
if($ID !='0') {
$select_chart=mysqli_query($conn,"select * from group_keyan_chart where id='$ID' "); 
$chart=mysqli_fetch_array($select_chart);
foreach($chart as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($chart==''){ echo "Add"; } else{ echo "Update"; } ?>  Keyan Chart</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Group Name</label>
<input type="text" class="form-control" id="group_name" name="group_name" value="<?=$group_name; ?>" placeholder="Group Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_name" value="<?=$group_name; ?>">
</div>
<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } 

if($_POST['act']=='keyan_chart') 
{ 
if($ID !='0') {
$select_chart=mysqli_query($conn,"select * from group_keyan_chart where id='$ID' "); 
$chart=mysqli_fetch_array($select_chart);
foreach($chart as $K1=>$V1) $$K1 = $V1;
$GroupName=$group_name;
}
?>
<form action="add-keyan-chart.php" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($chart==''){ echo "Add"; } else{ echo "Update"; } ?>  Keyan Chart</h5>
</div>
<hr>
<div class="col-md-12">
<label class="form-label ">Select Group</label>
<select class="form-select" name="group_name">
 <option value="">Select Group</option> 
<?
$select_num_counts=mysqli_query($conn,"select * from group_keyan_chart where mobile='$MobileNo' group by group_name order by id  desc ");

while($row_keyans=mysqli_fetch_array($select_num_counts))
{ 
$group_name=$row_keyans['group_name'];
?>
 <option value="<?=$group_name;?>" <? if($Group_name==$group_name){echo "selected";}?> ><?=$group_name;?></option>
 <?}?>
</select>
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Topic Name</label>
<input type="text" class="form-control" id="topic_name" name="topic_name" value="<?=$topic_name; ?>" placeholder="Topic Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_name" value="<?=$topic_name; ?>">
</div>
<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } if($_POST['act']=='image') 
{ 
if($ID !='0') {
$select_bulb=mysqli_query($conn,"select * from bulb_on where id='$ID' "); 
$bulb_on=mysqli_fetch_array($select_bulb);
foreach($bulb_on as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($bulb_on==''){ echo "Add"; } else{ echo "Update"; } ?> Topics</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Plan</label>
<input type="text" class="form-control" id="plan" name="plan" value="<?=$plan; ?>" placeholder="Plan" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="type" value="SAG">
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Image</label>
<input type="file" class="form-control" id="file11" name="file11" value="<?=$image; ?>" placeholder="Image" required >
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Description</label>
<input type="text" class="form-control" id="description" name="description" value="<?=$description; ?>" placeholder="Discription" required >
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? } 
if($_POST['act']=='problem') 
{ 
if($ID !='0') {
$select_prob=mysqli_query($conn,"select * from problem where id='$ID' "); 
$prob=mysqli_fetch_array($select_prob);
foreach($prob as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" onsubmit="checkForm();" id="myForm" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center  justify-space-between">
    <div class="d-flex  align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($prob==''){ echo "Add"; } else{ echo "Update"; } ?> Problem Name</h5>
</div>

</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Problem Name</label>
<input type="text" class="form-control" id="problem_name" name="problem_name" value="<?=$problem_name; ?>" placeholder="Problem Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_problem_name" value="<?=$problem_name; ?>">
</div>

<div class="col-md-12">
<label for="inputMenu" class="form-label ">Description</label>
<textarea type="text" class="form-control" id="description" name="description"  placeholder="Description" required ><?=$description; ?></textarea>
</div>

<div class="col-md-9">
  <label for="category" class="form-label  mb-0">Urgency & Importance<br> <span class="trafic-label">(1 Less - 5 High)</span></label>
  <div class="star-col" id="category">
<input class="star star-5" id="star-5" type="radio" name="num_stars" value="5" <? if($num_stars==5){echo "checked";} ?>/>
<label class="star star-5" for="star-5"></label>
<input class="star star-4" id="star-4" type="radio" name="num_stars" value="4" <? if($num_stars==4){echo "checked";} ?>/>
<label class="star star-4" for="star-4"></label>
<input class="star star-3" id="star-3" type="radio" name="num_stars" value="3" <? if($num_stars==3){echo "checked";} ?> />
<label class="star star-3" for="star-3"></label>
<input class="star star-2" id="star-2" type="radio" name="num_stars" value="2"  <? if($num_stars==2){echo "checked";} ?>/>
<label class="star star-2" for="star-2"></label>
<input class="star star-1" id="star-1" type="radio" name="num_stars" value="1"  <? if($num_stars==1){echo "checked";} ?>/>
<label class="star star-1" for="star-1"></label>
</div>
</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" id="star-clr" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>

<? } 

if($_POST['act']=='bulb_on') 
{ 
if($ID !='0') {
$select_bulb=mysqli_query($conn,"select * from bulb_on where id='$ID' "); 
$bulb_on=mysqli_fetch_array($select_bulb);
foreach($bulb_on as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($bulb_on==''){ echo "Add"; } else{ echo "Update"; } ?> Topics</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Topic Name</label>
<input type="text" class="form-control" id="topic" name="topic" value="<?=$topic; ?>" placeholder="Topic Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_time_period" value="<?=$topic; ?>">
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } 



if($_POST['act']=='traffic') 
{ 
if($ID !='0') {
$select_traffic=mysqli_query($conn,"select * from traffic_group where id='$ID' "); 
$traffic=mysqli_fetch_array($select_traffic);
foreach($traffic as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($traffic==''){ echo "Add"; } else{ echo "Update"; } ?> Performance Measurement Topics</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Topics Name</label>
<input type="text" class="form-control" id="type" name="title" value="<?=$title; ?>" placeholder="Topics Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_title" value="<?=$title; ?>">
<input type="hidden" class="form-control"  name="old_time_period" value="<?=$time_period; ?>">
</div>
<div class="col-md-12 d-none">
<label for="inputMenu" class="form-label ">Time Period</label><br>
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



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>

<? } 
if($_POST['act']=='keyan-char') 
{ 
if($ID !='0') {
$select_keyan=mysqli_query($conn,"select * from keyan_chart where id='$ID' "); 
$keyan=mysqli_fetch_array($select_keyan);
foreach($keyan as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($keyan==''){ echo "Add"; } else{ echo "Update"; } ?> Keyan Char</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Group Name</label>
<input type="text" class="form-control" id="type" name="keyan_group" value="<?=$keyan_group; ?>" placeholder="Group Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
<input type="hidden" name="old_khm" value="<?=$khm_group; ?>" required>
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? }  if($_POST['act']=='budget_master') 
{ 
if($ID !='0') {
$select_budget=mysqli_query($conn,"select * from budget_master where id='$ID' "); 
$ro_budget=mysqli_fetch_array($select_budget);
foreach($ro_budget as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($budget_master==''){ echo "Add"; } else{ echo "Update"; } ?> Category</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Type</label><br>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type" value="Income" <? if($type =='Income' || $type=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="type">Income</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type1" value="Expense" <? if($type =='Expense') { echo 'checked'; } ?>>
<label class="form-check-label" for="type1">Expense</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type2" value="Others" <? if($type =='Others') { echo 'checked'; } ?>>
<label class="form-check-label" for="type2">Others</label>
</div>
<!-- <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type3" value="My Asset" <? if($type =='My Asset') { echo 'checked'; } ?>>
<label class="form-check-label" for="type3">My Asset</label>
</div> -->
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Category Name</label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Category Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } if($_POST['act']=='bankbalance') 
{ 
if($MobileNo !='') {
$select_balance=mysqli_query($conn,"select bank_balance1, bank_balance2 from sweet where mobile='$MobileNo' "); 
$balance=mysqli_fetch_array($select_balance);
foreach($balance as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($bank_balance1==''){ echo "Add"; } else{ echo "Update"; } ?> Bank Balance</h5>
</div>
<hr>
<div class="col-md-6">
<label for="inputMenu" class="form-label ">Bank 1 Balance</label>
<input type="number" class="form-control" id="type" name="BankBalance1" value="<?=$bank_balance1; ?>" placeholder="Bank 1 Balance" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>

</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label ">Bank 2 Balance</label>
<input type="number" class="form-control" id="type" name="BankBalance2" value="<?=$bank_balance2; ?>" placeholder="Bank 2 Balance" required >

</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" name="BankBalance" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Save"; } else echo "Save";?>" >
</div>
</form>

<? }
if($_POST['act']=='khm') 
{ 
if($ID !='0') {
$select_khm=mysqli_query($conn,"select * from group_khm where id='$ID' "); 
$khm=mysqli_fetch_array($select_khm);
foreach($khm as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($khm_group==''){ echo "Add"; } else{ echo "Update"; } ?> KHM Group</h5>
</div>
<hr>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Group Name</label>
<input type="text" class="form-control" id="type" name="khm_group" value="<?=$khm_group; ?>" placeholder="Group Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>
<input type="hidden" name="old_khm" value="<?=$khm_group; ?>" required>
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>

<? } 
$Company_name = $_POST['company_name'];
if($_POST['act']=='clientname') 
{ 
$select_client_name=mysqli_query($conn,"select * from client where company_name='$Company_name' "); 
$client_name_R=mysqli_fetch_array($select_client_name);
foreach($client_name_R as $K1=>$V1) $$K1 = $V1;
}
?>
<script type="text/javascript">
$('#client_name').val('<?=$client_name; ?>');
</script>

<?  
$Capacity = $_POST['park_name'];
if($_POST['act']=='park_name') 
{ 
$select_capacity=mysqli_query($conn,"select * from park where park_name='$park_name' "); 
$capacity_R=mysqli_fetch_array($select_capacity);
foreach($capacity_R as $K1=>$V1) $$K1 = $V1;
}
?>
<script type="text/javascript">
$('#capacity').val('<?=$capacity; ?>');
</script>
