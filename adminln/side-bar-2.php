<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>
<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
<a href="home2.php">	<img src="assets/images/Our/logo.png" style="width:80px;"></a>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home2.php') { ?>mm-active<? } ?>">
<a href="home2.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>
<li class="<? if($Pagename=='answer.php') { ?>mm-active<? } ?>">
<a href="answer.php">
<div class="parent-icon"><i class="bx bx-comment"></i>
</div>
<div class="menu-title">Clarity Sheet</div>
</a>
</li>
<li class="<? if($Pagename=='sub-edit-khm.php' || $Pagename=='sub-view-khm.php' ||$Pagename=='sub-khm.php' || $Pagename=='edit-khm.php'|| $Pagename=='group-khm.php' || $Pagename=='khm.php' || $Pagename=='add-khm.php' || $Pagename=='view-khm.php') { ?>mm-active<? } ?>">
<a href="group-khm.php">
<div class="parent-icon"><i class="lni lni-question-circle"></i>
</div>
<div class="menu-title">KHM</div>
</a>
</li>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-cog"></i>
</div>
<div class="menu-title">Wheel of Business</div>
</a>
<ul>
<li class="<? if($Pagename=='list-operation.php' || $Pagename=='manage-operation.php') { ?>mm-active<? } ?>"> <a href="list-operation.php"><i class="bx bx-right-arrow-alt"></i>Business</a>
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