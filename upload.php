<?php

//upload.php

if(isset($_POST["image"]))
{
	$data = $_POST["image"];
	$idimg = $_POST["ID"];
	$image_array_1 = explode(";", $data);

	$image_array_2 = explode(",", $image_array_1[1]);

	$data = base64_decode($image_array_2[1]);

	$imageName = time() . '.jpg';

	file_put_contents('adminln/uploads/sag-images/'.$imageName, $data);

	echo '<img src="adminln/uploads/sag-images/'.$imageName.'" class="img-thumbnail" onclick="zoomImg(this);"  width="80px"/>';

}

?>
<script>
$('#file11').val('sag-images/<?=$imageName; ?>');
</script>