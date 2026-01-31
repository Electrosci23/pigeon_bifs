<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT p.*, c.name as `category`,v.code, v.shop_name as `vendor` from `product_list` p inner join category_list c on p.category_id = c.id inner join vendor_list v on p.vendor_id = v.id where p.id = '{$_GET['id']}' and p.delete_flag = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
?>
		<center>Unknown Category</center>
		<style>
			#uni_modal .modal-footer{
				display:none
			}
		</style>
		<div class="text-right">
			<button class="btn btndefault bg-gradient-dark btn-flat" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
		</div>
		<?php
		exit;
		}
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
		<dt class="text-muted">Code</dt>
        <dd class="pl-3"><?= isset($code) ? $code : "" ?></dd>
        <dt class="text-muted">Name</dt>
        <dd class="pl-3"><?= isset($name) ? $name : "" ?></dd>
        <dt class="text-muted">Category</dt>
        <dd class="pl-3"><?= isset($category) ? $category : "" ?></dd>
		<dt class="text-muted">Price</dt>
        <dd class="pl-3"><?= isset($price) ? format_num($price) : "" ?></dd>
        <dt class="text-muted">Description</dt>
        <dd class="pl-3"><?= isset($description) ? html_entity_decode($description) : "" ?></dd>
        <dt class="text-muted">Status</dt>
        <dd class="pl-3">
            <?php if($status == 1): ?>
                <span class="badge badge-success bg-gradient-success px-3 rounded-pill">Active</span>
            <?php else: ?>
                <span class="badge badge-danger bg-gradient-danger px-3 rounded-pill">Inactive</span>
            <?php endif; ?>
        </dd>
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
