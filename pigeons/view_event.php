<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT d.*, p.*  FROM `race_event` AS d JOIN `pigeons` AS p ON d.`p_id` = p.`p_id` WHERE d.`client_id` = '{$_settings->userdata('id')}'");
    if($qry1->num_rows > 0){
        foreach($qry1->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
        echo "<script> alert('Unkown Event ID.'); location.replace('./?page=pigeons/breed') </script>";
        exit;
    }
}else{
    echo "<script> alert('Event ID is required.'); location.replace('./?page=pigeons/breed') </script>";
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
	<div class="col-md-3">
	<dl>
        <dt class="text-muted">Pigeon Code</dt>
        <dd class="pl-3"><?= isset($p_code) ? $p_code : "" ?></dd>
		
		<dt class="text-muted">Event Name</dt>
        <dd class="pl-3"><?= isset($event_name) ? $event_name : "" ?></dd>
		
		<dt class="text-muted">Event Location</dt>
        <dd class="pl-3"><?= isset($event_location) ? $event_location : "" ?></dd>
		
	    <dt class="text-muted">Date Event</dt>
        <dd class="pl-3"><?= isset($r_date) ? date("F j, Y", strtotime($r_date)) : "" ?></dd>
		
    </dl>
	</div>
	
	<div class="col-md-3">
	<dl>
        <dt class="text-muted">Win/ Lose</dt>
        <dd class="pl-3"><?= isset($w_remarks) ? $w_remarks : "" ?></dd>
		
		<dt class="text-muted">Distance Covered in Races (km)</dt>
        <dd class="pl-3"><?= isset($d_cover) ? $d_cover : "" ?></dd>
		
		<dt class="text-muted">Average Speed in Races (km/h)</dt>
        <dd class="pl-3"><?= isset($ave_speed) ? $ave_speed : "" ?></dd>
		
	    <dt class="text-muted">Remarks</dt>
        <dd class="pl-3"><?= isset($remarks) ? date("F j, Y", strtotime($remarks)) : "" ?></dd>
		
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




