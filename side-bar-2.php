<?
$Pagename=basename($_SERVER['PHP_SELF']); 
$ContactUserName = $_SESSION['PHNUMBER'];
$select_clarity=mysqli_query($conn,"select * from answer where phone_number = '$ContactUserName'");
$num_clarity=mysqli_num_rows($select_clarity);

$select_plan_category=mysqli_query($conn,"SELECT registration.*, plan.category FROM `registration` inner join plan on plan.plan=registration.plan WHERE phone_number='$ContactUserName'");
$row_plan_category=mysqli_fetch_array($select_plan_category);
$PlanCategoryName = $row_plan_category['category'];
$categories = explode(',', $PlanCategoryName);

$sel_catpages = mysqli_query($conn,"select category from pages where page='$Pagename' limit 1"); 
if(mysqli_num_rows($sel_catpages) >> 0){
$row_catepages=mysqli_fetch_array($sel_catpages);
$PageInCategory = $row_catepages['category'];
if (! in_array($PageInCategory, $categories)) {
header('Location:home.php');
}
}

?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
	<div class="wow zoomIn" data-wow-delay=".4s">
<a href="home.php">	<img src="assets/images/Our/logo.png" style="width:80px;"></a>
</div>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard <?=$sad; ?></div>
</a>
</li>
<? /* if($num_clarity >> 0){?>
<li class="<? if($Pagename=='view-claritysheet.php' || $Pagename=='answer.php') { ?>mm-active<? } ?>">
<a href="view-claritysheet.php">
<div class="parent-icon"><i class="bx bx-comment"></i>
</div>
<div class="menu-title">Affirmation</div>
</a>
</li>
<? }else{  ?>
<li class="<? if($Pagename=='answer.php') { ?>mm-active<? } ?>">
<a href="answer.php">
<div class="parent-icon"><i class="bx bx-comment"></i>
</div>
<div class="menu-title">Clarity Sheet</div>
</a>
</li>
<? } */ ?>
<li  class="<? if($Pagename=='sub-edit-khm.php' || $Pagename=='sub-view-khm.php' ||$Pagename=='sub-khm.php' || $Pagename=='edit-khm.php'|| $Pagename=='group-khm.php' || $Pagename=='khm.php' || $Pagename=='add-khm.php' || $Pagename=='view-khm.php') { ?>mm-active<? } ?>">
<a href="group-khm.php" id="<? if (! in_array('TO-Do List (KHM)', $categories)) {  echo 'disabled'; }else { echo "";}?>">
<div class="parent-icon"><i class="fadeIn animated bx bx-list-check"></i>
</div>
<div class="menu-title">To-Do list (KHM)</div>
</a>
</li>

<? if (! in_array('Wheel of Business', $categories)) { ?>
<li  class="#">
<a href="#" id="disabled">
<div class="parent-icon"><i class="fadeIn animated bx bx-list-check"></i>
</div>
<div class="menu-title">Wheel of Business</div>
</a>
</li>
 <? }else { ?>

<li>
<a href="javascript:;" class="has-arrow <? if($Pagename=='manage-operation.php' ||  $Pagename=='manage-system-category.php') { ?>bg-wob<? } ?>" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-cog"></i>
</div>
<div class="menu-title">Wheel of Business</div>
</a>
<ul>
<li class="<? if($Pagename=='list-operation.php' ) { ?>mm-active<? } ?>"> <a href="list-operation.php"><i class="bx bx-right-arrow-alt"></i>Business</a>
</li>

<li class="<? if($Pagename=='list-wol.php') { ?>mm-active<? } ?>"> <a href="list-wol.php"><i class="bx bx-right-arrow-alt"></i>Wheel of Life</a>
</li>
<li class="<? if($Pagename=='list-crystal.php?type=Crystal Clear Clarity') { ?>mm-active<? } ?>"> <a href="list-crystal.php?type=Crystal Clear Clarity"><i class="bx bx-right-arrow-alt"></i>Crystal Clear Clarity</a>
</li>
<li class="<? if($Pagename=='list-crystal.php?type=System') { ?>mm-active<? } ?>"> <a href="list-crystal.php?type=System"><i class="bx bx-right-arrow-alt"></i>System</a>
</li>
<li class="<? if($Pagename=='list-crystal.php?type=Personal Branding') { ?>mm-active<? } ?>"> <a href="list-crystal.php?type=Personal Branding"><i class="bx bx-right-arrow-alt"></i>Personal Branding</a>
</li>
<li class="<? if($Pagename=='list-ecosystem.php') { ?>mm-active<? } ?>"> <a href="list-ecosystem.php"><i class="bx bx-right-arrow-alt"></i>Eco System</a>
</li>
</ul>
</li>
<? } ?>

<li class="<? if($Pagename=='list-wop.php' || $Pagename=='wop.php' || $Pagename=='add-wop.php' || $Pagename=='view-wop.php') { ?>mm-active<? } ?>">
<a href="list-wop.php" id="<? if (! in_array('Wheel of Process', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-spinner"></i>
</div>
<div class="menu-title">Wheel of Process</div>
</a>
</li>


<li class="<? if($Pagename=='list-expenses.php'  || $Pagename=='manage-expenses.php') { ?>mm-active<? } ?>">
<a href="list-expenses.php" id="<? if (! in_array('Finance', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="fadeIn animated bx bx-dollar"></i>
</div>
<div class="menu-title">Finance</div>
</a>
</li>

<li class="<? if($Pagename=='list-swot.php'  || $Pagename=='manage-swot.php' || $Pagename=='manage-sort-swot.php') { ?>mm-active<? } ?>">
<a href="list-swot.php" id="<? if (! in_array('SWOT', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><svg width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M7 20h2V8h3L8 4L4 8h3zm13-4h-3V4h-2v12h-3l4 4z"/></svg>
</div>
<div class="menu-title">SWOT</div>
</a>
</li>

<? if (! in_array('Personal Details', $categories)) { ?>
<li  class="#">
<a href="#" id="disabled">
<div class="parent-icon"><i class="fadeIn animated lni lni-user"></i>
</div>
<div class="menu-title">About</div>
</a>
</li>
 <? }else { ?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">About</div>
</a>
<ul>
<li class="<? if($Pagename=='list-education.php' || $Pagename=='manage-education.php' || $Pagename=='manage-business.php' || $Pagename=='manage-family.php') { ?>mm-active<? } ?>"> <a href="list-education.php"><i class="bx bx-right-arrow-alt"></i>Personal Details</a>
</li>

<li class="<? if($Pagename=='list-loan.php' || $Pagename=='manage-emi.php'  || $Pagename=='manage-information.php') { ?>mm-active<? } ?>"> <a href="list-loan.php"><i class="bx bx-right-arrow-alt"></i>Personal Finance</a>
</li>
<li class="<? if($Pagename=='list-ikigai.php' || $Pagename=='manage-ikigai.php') { ?>mm-active<? } ?>"> <a href="list-ikigai.php"><i class="bx bx-right-arrow-alt"></i>Ikigai</a>
</li>
</ul>
</li>
<? } ?>
<? if (! in_array('Sweet FM', $categories)) { ?>
<li  class="#">
<a href="#" id="disabled">
<div class="parent-icon"><i class="fadeIn animated bx bx-money"></i>
</div>
<div class="menu-title">SWEET FM</div>
</a>
</li>
 <? }else { ?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-money"></i>
</div>
<div class="menu-title">SWEET FM</div>
</a>
<ul>
<li class="<? if($Pagename=='budget-master.php') { ?>mm-active<? } ?>"> <a href="budget-master.php"><i class="bx bx-right-arrow-alt"></i>Categories</a>
</li>
<li class="<? if($Pagename=='budget-tracker-entry.php') { ?>mm-active<? } ?>"> <a href="budget-tracker-entry.php"><i class="bx bx-right-arrow-alt"></i>SWEET FM Entry</a>
</li>
<li class="<? if($Pagename=='budget-tracker.php') { ?>mm-active<? } ?>"> <a href="budget-tracker.php"><i class="bx bx-right-arrow-alt"></i>View SWEET FM</a>
</li>
</ul>
</li>
<? } ?>
<li class="<? if($Pagename=='manage-traffic-group.php' || $Pagename=='list-traffic-points.php' || $Pagename=='manage-traffic-topics.php' || $Pagename=='manage-traffic-lights.php' || $Pagename=='report-trafficlight.php' ) { ?>mm-active<? } ?>">
<a href="manage-traffic-group.php" id="<? if (! in_array('Performance Measurement', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="fadeIn animated bx bxs-traffic"></i>
</div>
<div class="menu-title">Performance Measurement</div>
</a>
</li>
<!-- 
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bxs-traffic"></i>
</div>
<div class="menu-title">Traffic Light</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-traffic-group.php' || $Pagename=='manage-traffic-topics.php' || $Pagename=='manage-traffic-lights.php' || $Pagename=='report-trafficlight.php' ) { ?>mm-active<? } ?>"> <a href="manage-traffic-group.php"><i class="bx bx-right-arrow-alt"></i>Manage Traffic Light</a>
</li>

<li class="<? if($Pagename=='list-traffic-points.php') { ?>mm-active<? } ?>"> <a href="list-traffic-points.php"><i class="bx bx-right-arrow-alt"></i>List Points</a>
</li>
</ul>
</li> -->

<li class="<? if($Pagename=='infinites.php' || $Pagename=='add-infinites.php') { ?>mm-active<? } ?>">
<a href="infinites.php" id="<? if (! in_array('Infinites', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-infinite"></i>
</div>
<div class="menu-title">Infinites</div>
</a>
</li>
<li class="<? if($Pagename=='weekly-theme.php' || $Pagename=='monthly-theme.php' || $Pagename=='add-monthly-theme.php' || $Pagename=='add-weekly-theme.php' || $Pagename=='yearly-theme.php' || $Pagename=='add-yearly-theme.php' || $Pagename=='quarterly-theme.php' || $Pagename=='add-quarterly-theme.php') { ?>mm-active<? } ?>">
<a href="weekly-theme.php" id="<? if (! in_array('Themes', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="bx bx-sitemap"></i>
</div>
<div class="menu-title">Themes</div>
</a>
</li>
<li class="<? if($Pagename=='group-keyan-chart.php' || $Pagename=='keyan-chart.php' || $Pagename=='add-keyan-chart.php' || $Pagename=='nested-keyan-chart.php') { ?>mm-active<? } ?>">
<a href="group-keyan-chart.php" id="<? if (! in_array("Keyan Chart", $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-pie-chart"></i>
</div>
<div class="menu-title">Keyan's Chart</div>
</a>
</li>

<li class="<? if($Pagename=='add-milestone.php') { ?>mm-active<? } ?>">
<a href="add-milestone.php" id="<? if (! in_array('PASS for a Milestone', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-ticket-alt"></i>
</div>
<div class="menu-title">PASS for a Milestone</div>
</a>
</li>

<li class="<? if($Pagename=='core-values.php'|| $Pagename=='add-core-values.php') { ?>mm-active<? } ?>">
<a href="core-values.php" id="<? if (! in_array('Core Values', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-invest-monitor"></i>
</div>
<div class="menu-title">Core Values</div>
</a>
</li>
<li class="<? if($Pagename=='bulb-on.php' || $Pagename=='add-bulb-on.php') { ?>mm-active<? } ?>">
<a href="bulb-on.php" id="<? if (! in_array('Bulb On', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-invention"></i>
</div>
<div class="menu-title">Bulb On (Idea Bank)</div>
</a>
</li>

<li class="<? if($Pagename=='value-time.php') { ?>mm-active<? } ?>">
<a href="value-time.php" id="<? if (! in_array('Value of Time', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-timer"></i>
</div>
<div class="menu-title">Value of Time</div>
</a>
</li>


<li class="<? if($Pagename=='list-hr.php'|| $Pagename=='add-hr.php' || $Pagename=='view-hr.php') { ?>mm-active<? } ?>">
<a href="list-hr.php" id="<? if (! in_array('HR - JD', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="bx bx-user-plus"></i>
</div>
<div class="menu-title">HR - JD</div>
</a>
</li>

<? if (! in_array('Fortuner Visualization', $categories)) { ?>
<li  class="#">
<a href="#" id="disabled">
<div class="parent-icon"><i class="fadeIn animated bx bx-spreadsheet"></i>
</div>
<div class="menu-title">Fortuner Visualization</div>
</a>
</li>
 <? }else { ?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-spreadsheet"></i>
</div>
<div class="menu-title">Fortuner Visualization</div>
</a>
<ul>
<li class="<? if($Pagename=='fortuner-visualization.php' ) { ?>mm-active<? } ?>"> <a href="fortuner-visualization.php"><i class="bx bx-right-arrow-alt"></i>Add Fortuner Visualization</a>
</li>

<li class="<? if($Pagename=='list-fortuner-visualization.php') { ?>mm-active<? } ?>"> <a href="list-fortuner-visualization.php"><i class="bx bx-right-arrow-alt"></i>View Fortuner Visualization</a>
</li> 
</ul>
</li>
<? } ?>

<li class="<? if($Pagename=='list-problems.php') { ?>mm-active<? } ?>">
<a href="list-problems.php" id="<? if (! in_array('101 Problems', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="bx bx-trim"></i>
</div>
<div class="menu-title">101 Problems</div>
</a>
</li>


<li class="<? if($Pagename == 'list-code-ethics.php'  || $Pagename == 'add-code-ethics.php'  || $Pagename == 'view-code-ethics.php') { ?>mm-active<? } ?>">
<a href="list-code-ethics.php" id="<? if (! in_array('Code of Ethics', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-dropbox-original"></i>
</div>
<div class="menu-title">Code of Ethics</div>
</a>
</li>


<li class="<? if($Pagename == 'manage-charity.php'  || $Pagename == 'add-charity.php') { ?>mm-active<? } ?>">
<a href="manage-charity.php" id="<? if (! in_array('Charity', $categories)) {  echo 'disabled'; }?>">
<div class="parent-icon"><i class="lni lni-revenue"></i>
</div>
<div class="menu-title">Charity</div>
</a>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-spreadsheet"></i>
</div>
<div class="menu-title">Forms</div>
</a>
<ul>

<li class="<? if($Pagename=='survey.php' ) { ?>mm-active<? } ?>"> <a href="survey.php"><i class="bx bx-right-arrow-alt"></i>KYC</a>
</li>

<li class="<? if($Pagename=='sweet-spotter.php' ) { ?>mm-active<? } ?>"> <a href="sweet-spotter.php"><i class="bx bx-right-arrow-alt"></i>Sweet Spotter</a>
</li>
</ul>
</li>

<li class="<? if($Pagename=='user-change-password.php') { ?>mm-active<? } ?>">
<a href="user-change-password.php">
<div class="parent-icon"><i class="lni lni-key"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>