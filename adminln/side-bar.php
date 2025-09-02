<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
<a href="home.php">	<img src="assets/images/Our/logo.png" style="width:80px;"></a>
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
<div class="menu-title">Dashboard</div>
</a>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-question-circle"></i>
</div>
<div class="menu-title">Master</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-question.php') { ?>mm-active<? } ?>"> <a href="manage-question.php"><i class="bx bx-right-arrow-alt"></i>Question Master</a>
</li>
<li class="<? if($Pagename=='manage-information.php') { ?>mm-active<? } ?>"> <a href="manage-information.php"><i class="bx bx-right-arrow-alt"></i>Information Master</a>
</li>
<li class="<? if($Pagename=='manage-plan.php' || $Pagename=='add-plan.php') { ?>mm-active<? } ?>"> <a href="manage-plan.php"><i class="bx bx-right-arrow-alt"></i>Plan Master</a>
</li>

</ul>
</li>


<li class="<? if($Pagename=='view-answer.php') { ?>mm-active<? } ?>">
<a href="view-answer.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">View Answers</div>
</a>
</li>

<li class="<? if($Pagename=='view-charity.php') { ?>mm-active<? } ?>">
<a href="view-charity.php">
<div class="parent-icon"><i class="lni lni-revenue"></i>
</div>
<div class="menu-title">View Charity</div>
</a>
</li>

<li class="<? if($Pagename=='create-user.php') { ?>mm-active<? } ?>">
<a href="create-user.php">
<div class="parent-icon"><i class="bx bx-user"></i>
</div>
<div class="menu-title">Manage User</div>
</a>
</li>


<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-calendar"></i>
</div>
<div class="menu-title">Forms</div>
</a>
<ul>
<!-- <li class="<? if($Pagename=='survey-form.php') { ?>mm-active<? } ?>"> <a href="survey-form.php"><i class="bx bx-right-arrow-alt"></i>Survey</a>
</li> -->
<li class="<? if($Pagename=='sweet-spotter.php') { ?>mm-active<? } ?>"> <a href="sweet-spotter.php"><i class="bx bx-right-arrow-alt"></i>Sweet Spotter</a>
</li>

<li class="<? if($Pagename=='survey.php') { ?>mm-active<? } ?>"> <a href="survey.php"><i class="bx bx-right-arrow-alt"></i>KYC</a>
</li>

</ul>
</li>

<li class="<? if($Pagename=='api-value.php') { ?>mm-active<? } ?>">
<a href="api-value.php">
<div class="parent-icon"><i class="bx bx-user"></i>
</div>
<div class="menu-title">API Document</div>
</a>
</li>

<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
<a href="change-password.php">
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