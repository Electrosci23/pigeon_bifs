<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT * FROM breed WHERE b_id = '{$_GET['id']}'");
    if($qry1->num_rows > 0){
        foreach($qry1->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
        echo "<script> alert('Unkown Breed ID.'); location.replace('./?page=pigeons/breed') </script>";
        exit;
    }
}else{
    echo "<script> alert('Breed ID is required.'); location.replace('./?page=pigeons/breed') </script>";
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
        <dt class="text-muted">Sire Code</dt>
        <dd class="pl-3"><?= isset($sire_code) ? $sire_code : "" ?></dd>
		
		<dt class="text-muted">Dam Code</dt>
        <dd class="pl-3"><?= isset($dam_code) ? $dam_code : "" ?></dd>
		
	    <dt class="text-muted">Date Breed</dt>
        <dd class="pl-3"><?= isset($b_date) ? date("F j, Y", strtotime($b_date)) : "" ?></dd>

	
       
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




