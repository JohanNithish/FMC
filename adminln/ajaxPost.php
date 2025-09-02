<?php include 'dilg/cnt/join.php';
$allData = $_POST['allData'];
$i = 1;
foreach ($allData as $key => $value) {
    $sql = "UPDATE khm SET sorting_order=".$i." WHERE id=".$value;
    $conn->query($sql);
    // echo $i.'<br>';
    
?>
<script>
$("#SetSno<?=$value; ?>").html('<?=$i; ?>');
</script>
<?
 $i++; 
}

?>