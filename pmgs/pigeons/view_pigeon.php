<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT * FROM sire WHERE s_id = '{$_GET['id']}'");
    if($qry1->num_rows > 0){
        foreach($qry1->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
        echo "<script> alert('Unkown Pigeon ID.'); location.replace('./?page=pigeons/sire') </script>";
        exit;
    }
}else{
    echo "<script> alert('Pigeon ID is required.'); location.replace('./?page=pigeons/sire') </script>";
    exit;
}
?>
 
<style>
	#uni_modal .modal-footer{
		display:none
	}
	

	
	.pigeon-img-view {
        width: 15%;
        height: 80px;
        cursor: pointer; /* Set cursor to pointer for clickable effect */
    }
    .pigeon-img-view:hover {
        opacity: 0.7; /* Reduce opacity on hover for visual feedback */
    }

</style>



<div class="container-fluid">

	<div class="row"> 
	
	
	<div class="col-md-5">
	<center><img src="<?= validate_image(isset($image_path) ? $image_path : "") ?>" alt="Pigeon Image" class="img-thumbnail p-0 bg-gradient-gray" id="pigeon-img-view1" style="width: 80%; height: 370px;"></center>
	</br>
	
	<center>

	<img src="<?= validate_image(isset($image_path) ? $image_path : "") ?>" alt="Body Image"  id="pigeon-img-view2" style="width: 15%; height: 80px;" class="pigeon-img-view">
	<img src="<?= validate_image(isset($image_path2) ? $image_path2 : "") ?>" alt="Eye Image"  id="pigeon-img-view3" style="width: 15%; height: 80px;" class="pigeon-img-view">
	<img src="<?= validate_image(isset($image_path3) ? $image_path3 : "") ?>" alt="Wing Image"  id="pigeon-img-view4" style="width: 15%; height: 80px;" class="pigeon-img-view">

	</center>
	</div>
	<div class="col-md-3">
	<dl>
        <dt class="text-muted">Sire Code</dt>
        <dd class="pl-3"><?= isset($s_code) ? $s_code : "" ?></dd>
		
		<dt class="text-muted">Sire Name</dt>
        <dd class="pl-3"><?= isset($s_name) ? $s_name : "" ?></dd>
		
        <dt class="text-muted">Sire Bloodline</dt>
        <dd class="pl-3"><?= isset($s_bloodline) ? $s_bloodline : "" ?></dd>
		
	    <dt class="text-muted">Date Registered</dt>
        <dd class="pl-3"><?= isset($s_datereg) ? date("F j, Y", strtotime($s_datereg)) : "" ?></dd>

		
		<dt class="text-muted">Age</dt>
        <dd class="pl-3"><?= isset($s_age) ? $s_age : "" ?></dd>
		
		<dt class="text-muted">Cage</dt>
        <dd class="pl-3"><?= isset($s_cage) ? $s_cage : "" ?></dd>
		

		
        <dt class="text-muted">Description</dt>
        <dd class="pl-3"><?= isset($s_description) ? html_entity_decode($s_description) : "" ?></dd>
    </dl>
	</div>
	
	
	
	</div>
	<div class="clear-fix mb-3"></div>
	<div class="text-right">
		<button class="btn btn-default bg-gradient-dark btn-sm btn-flat" type="button" data-dismiss="modal"><i class="fa f-times"></i> Close</button>
	</div>
	

</div>

<script>
    const pigeonImgViews = [document.getElementById('pigeon-img-view1'), document.getElementById('pigeon-img-view2'), document.getElementById('pigeon-img-view3'), document.getElementById('pigeon-img-view4')];
    
    function updateProdImgView(index) {
        pigeonImgViews[0].src = pigeonImgViews[index].src;
    }

    for (let i = 1; i < pigeonImgViews.length; i++) {
        pigeonImgViews[i].addEventListener('click', () => {
            updateProdImgView(i);
        });
    }
</script>




