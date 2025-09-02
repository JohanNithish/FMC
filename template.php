<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);

$Pagename=basename($_SERVER['PHP_SELF']);
if($_SESSION['UID']=='' ) header('Location:login.php');

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

include 'dilg/cnt/join.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--favicon-->
  <link rel="icon" href="assets/images/Our/fav-icon-1.png" type="image/png" />
     
    <?php include "top-includes.php"; ?>
   </head>
  <body>
    <? if($Pagename=='home.php'){ ?>
       <div class="loader-mask">
        <div class="loader">
          <div>
           <div class="spinner">
  <div></div>
  <div></div>
  <div></div>
  <div></div>
  <div></div>
  <div></div>
</div>
</div>
        </div>
    </div>
<?}?>
  <!--wrapper-->
  <div class="wrapper">
 <?php if($_SESSION['USERTYPE'] == 0){ include "";}
 else{ 
  include "side-bar-2.php"; } ?>
  <?php include "header.php"; ?>
  <div class="page-wrapper">
      <div class="page-content" <? if($Pagename == 'view-answer.php') { echo "style=
    background:#fff"; }
      ?>>
           <?php main(); ?>
         </div>
       </div>  

         <?php include "footer.php"; ?>
      </div>
     <?php include "bottom-includes.php"; ?>
 <? if($Pagename=='home.php'){ ?>
<script type="text/javascript">
$('.loader').delay(100).fadeOut();
$('.loader-mask').delay(200).fadeOut('slow');  
</script>
<? } ?>
   </body>
</html>