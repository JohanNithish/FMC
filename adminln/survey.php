<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($Submit=='Submit')
{
if($client_name != ''){
$Subqry .= " and mobile = '" .$client_name. "'";
}
$SubQrys = [];
if ($SurveyZone != '') {
    $SubQrys[] = "(q_no = '4' and answer = '" .$SurveyZone. "')";
}
if ($BusinessCatgory != '') {
    $SubQrys[] = "(q_no = '7' and answer = '" .$BusinessCatgory. "')";
}
if ($Employee != '') {
    $SubQrys[] = "(q_no = '10' and answer = '".$Employee."')";
}
if($Turnover !=''){
$SubQrys[] .= " ( q_no = '11' and answer = '".$Turnover."' )";
}if($Profit !=''){
$SubQrys[] .= " ( q_no = '12' and answer = '".$Profit."' )";
}if($SocialLinks !=''){
$SubQrys[] .= " ( q_no = '14' and answer = '".$SocialLinks."' )";
}
if (!empty($SubQrys)) {
    $Subqry .= " and (" .implode(' or ', $SubQrys). ")";
}
}
?>  
<!--breadcrumb-->
<h6>KYC</h6>
<hr/>
<form action="#" method="post">
<div class="row">
<div class="col-md-3 mb-20">
<label class="form-label">Select Client</label>
 <select class="multiple-select" name="client_name"  id="client_name">

<option value="" selected="">Select Client</option>
<? 
$sql=mysqli_query($conn,"SELECT f.id, f.mobile, r.name FROM form_answer f JOIN ( SELECT mobile, MAX(id) as max_id FROM form_answer WHERE type = 'Survey' and status=1 GROUP BY mobile ) latest ON f.id = latest.max_id LEFT JOIN registration r ON f.mobile = r.phone_number ORDER BY f.id DESC"); 
while($row=mysqli_fetch_array($sql))
{
$mobile = $row['mobile'];
$name = $row['name'];
?>
<option value="<?=$row['mobile']?>" <? if($row['mobile'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($name); echo '-'; echo $row['mobile'];?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3 mb-20">
<label class="form-label">Select Zone</label>
<select class="form-select single-select" name="SurveyZone" id="c" >
<option value="" <? if($SurveyZone == ''){ echo "selected";} ?>>Select Zone </option>
<option value="Chennai" <? if($SurveyZone == 'Chennai'){ echo "selected";} ?>>Chennai </option>
<option value="Coimbatore" <? if($SurveyZone == 'Coimbatore'){ echo "selected";} ?>>Coimbatore </option>
<option value="Salem" <? if($SurveyZone == 'Salem'){ echo "selected";} ?>>Salem </option>
<option value="Trichy" <? if($SurveyZone == 'Trichy'){ echo "selected";} ?>>Trichy </option>
<option value="Tirunelveli" <? if($SurveyZone == 'Tirunelveli'){ echo "selected";} ?>>Tirunelveli </option>
<option value="Madurai" <? if($SurveyZone == 'Madurai'){ echo "selected";} ?>>Madurai </option>
<option value="Other State" <? if($SurveyZone == 'Other State'){ echo "selected";} ?>>Other State </option>
<option value="Other Country" <? if($SurveyZone == 'Other Country'){ echo "selected";} ?>>Other Country </option>
 </select>
</div>
<div class="col-md-3 mb-20" id="CompanyName">
<label class="form-label">Select Business Category</label>
<select class="form-select" name="BusinessCatgory" id="Comp_Mobile" >
<option value="" <? if($BusinessCatgory == ''){ echo "selected";} ?>>Select Category </option>
<option value="Service Business" <? if($BusinessCatgory == 'Service Business'){ echo "selected";} ?>>Service Business </option>
<option value="Manufacturer" <? if($BusinessCatgory == 'Manufacturer'){ echo "selected";} ?>>Manufacturer </option>
<option value="Trading Business" <? if($BusinessCatgory == 'Trading Business'){ echo "selected";} ?>>Trading Business </option>
<option value="Planning a Business" <? if($BusinessCatgory == 'Planning a Business'){ echo "selected";} ?>>Planning a Business </option>
</select>
</div>
<div class="col-md-3 mb-20">
<label class="form-label">Select No of Employees</label>
<select class="form-select single-select" name="Employee" id="Cus_Mobile" >
<option value="">Select Employees</option>
<option value="0 - 1" <? if($Employee == '0 - 1'){ echo "selected";} ?>>0 - 1 </option>
<option value="2 - 10" <? if($Employee == '2 - 10'){ echo "selected";} ?>>2 - 10 </option>
<option value="11 - 20" <? if($Employee == '11 - 20'){ echo "selected";} ?>>11 - 20 </option>
<option value="21 - 50" <? if($Employee == '21 - 50'){ echo "selected";} ?>>21 - 50 </option>
<option value="Above 50" <? if($Employee == 'Above 50'){ echo "selected";} ?>>Above 50 </option>
 </select>
</div>
<div class="col-md-3 mb-20">
<label class="form-label">Turnover</label>
<input type='text' class='result form-control' value='<?php if(isset($_POST['Turnover'])) echo $_POST['Turnover']; ?>' oninput="this.value=this.value.replace(/[^0-9]/g,'');"  name='Turnover'>
</div>
<div class="col-md-3 mb-20">
<label class="form-label">Profit</label>
<input type='text' class='result form-control' value='<?php if(isset($_POST['Profit'])) echo $_POST['Profit']; ?>' oninput="this.value=this.value.replace(/[^0-9]/g,'');"  name='Profit'>
</div>
<div class="col-md-3 mb-20">
<label class="form-label">Select Social Links</label>
<select class="form-select single-select" name="SocialLinks" id="c" >
<option value="" <? if($SocialLinks == ''){ echo "selected";} ?>>Select All </option>
<option value="Facebook" <? if($SocialLinks == 'Facebook'){ echo "selected";} ?>>Facebook </option>
<option value="Instagram" <? if($SocialLinks == 'Instagram'){ echo "selected";} ?>>Instagram </option>
<option value="Youtube" <? if($SocialLinks == 'Youtube'){ echo "selected";} ?>>Youtube </option>
<option value="Friends" <? if($SocialLinks == 'Friends'){ echo "selected";} ?>>Friends </option>
<option value="LinkedIn" <? if($SocialLinks == 'LinkedIn'){ echo "selected";} ?>>LinkedIn </option>
<option value="Others" <? if($SocialLinks == 'Others'){ echo "selected";} ?>>Others </option>
</select>
</div>
<div class="col-md-5 mb-20">
<input type="submit" class="btn btn-primary px-5" name="Submit" value="Submit">
<a href="survey.php" class="btn btn-danger px-5" >Clear all</a>
</div>
</div>

</form>
<hr/>
<?  $select_survey=mysqli_query($conn,"select * from form_answer where 1=1 and type ='Survey' $Subqry $subquery2 group by mobile order by id desc "); 

if(mysqli_num_rows($select_survey)>>0){ 

?>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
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
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>

<tr>
<!-- <th>Date</th> -->
<th class="ds-none">SNO</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Zone</th>
<th>Address</th>
<th>GST No</th>
<th>Category</th>
<th>About your Business</th>
<th>Experience in Your Business</th>
<th>Number of Employees</th>
<th>Average Monthly Turnover</th>
<th>Average Monthly Profit</th>
<th>Are you doing More than one Business?</th>
<th>How Do You Know FMC?</th>
<th>Details</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_survey=mysqli_fetch_array($select_survey))
{ 
$SNo = $SNo + 1; 
$survey_id=$row_survey['id'];
$mobile=$row_survey['mobile'];
$sel_answer = mysqli_query($conn,"SELECT * FROM form_answer where mobile='$mobile' and type='Survey' order by q_no asc");
$output='';
while($row_answer = mysqli_fetch_array($sel_answer)){
$output .= "<td>".$row_answer['answer']."</td>";
}


?>
<tr>
<td  class="ds-none"><?=$SNo; ?></td>
<?=$output; ?>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<script>
function getcompany(val){
if(val == 'Wholesale'){
$("#CompanyName").show();
}else{
$("#CompanyName").hide(); 
$("#Comp_Mobile").val('');
}
}
</script>
<?php
}
include 'template.php';
?>