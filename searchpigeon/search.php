
	<?php
	// CHECK EVENT BY DATE START AND DATE END
	$labels = [];
	$distanceData = [];
	$speedData = [];
		
	$id = isset($_GET['id']) ? $_GET['id'] : '';
	$barcode = isset($_GET['barcode']) ? $_GET['barcode'] : '';
	



	$qry1 = $conn->query("SELECT 
		p.p_code as p_code,
		p.p_name as p_name,
		p.p_category as p_category,
		p.p_sire as p_sire,
		p.p_dam as p_dam,
		p.p_bloodline as p_bloodline,
		p.p_hatch as p_hatch,
		p.p_age as p_age,
		p.image_path as image_path,
		p.image_path2 as image_path2,
		p.image_path3 as image_path3,
		p.p_description as p_description,
		
		c.firstname as firstname,
		c.middlename as middlename,
		c.lastname as lastname,
		c.contact as contact,
		COUNT(p.`p_id`) as total_count
		FROM `pigeons` AS p
		JOIN `client_list` AS c
		 ON c.`id` = p.`client_id` 
		
		
		WHERE barcode ='$barcode'");
		if($qry1->num_rows > 0){
			foreach($qry1->fetch_assoc() as $k => $v){
				$$k=$v;
				
			
			
			}

		}else{
			//echo "<script> alert('Unkown Pigeon Barcode.'); location.replace('./?page=searchpigeon/search') </script>";
			//exit;
		}
	
	
	// CHECK EVENT BY DATE START AND DATE END
	
	// HEALTH CHECK
	
	$condition2 = "WHERE pp.`p_id` = '$id'";
	if(isset($_GET['by_date_start']) && isset($_GET['by_date_end'])){
		$start_date = $_GET['by_date_start'];
		$end_date = $_GET['by_date_end'];
		$condition2 .= " AND dd.`h_date` BETWEEN '$start_date' AND '$end_date'";
	}

	$qry11 = $conn->query("SELECT COUNT(dd.`h_id`) as total_health
								 FROM `health` AS dd 
								 JOIN `pigeons` AS pp 
								 ON dd.`p_id` = pp.`p_id` 
								 $condition2");
		if($qry11->num_rows > 0){
			foreach($qry11->fetch_assoc() as $k => $v){
				$$k=$v;
				
			
			
			}

		}else{
			
		}
	
	// HEALTH CHECK
	
	
	
	// CHECK EVENT BY DATE START AND DATE END
	$condition1 = "WHERE `p_id` = '$id'";
	
	if(isset($_GET['by_date_start']) && isset($_GET['by_date_end'])){
    $start_date = $_GET['by_date_start'];
    $end_date = $_GET['by_date_end'];
    $condition1 .= " AND `r_date` BETWEEN '$start_date' AND '$end_date'";
	}
	
	
	$sql = "SELECT * FROM race_event $condition1";
	$result = $conn->query($sql);

	$labels = [];
	$distanceData = [];
	$speedData = [];

	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
			$labels[] =  $row["r_date"] ;
			$distanceData[] = $row["d_cover"];
			$speedData[] = $row["ave_speed"];
		}
	} else {
		
	}
	
	
	
	
	$labelsJSON = json_encode($labels);
	$distanceDataJSON = json_encode($distanceData);
	$speedDataJSON = json_encode($speedData);
	
	// CHECK EVENT BY DATE START AND DATE END
	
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
	
	.no-data {
	 position: relative;
	 left: 20%;
	 background-color: #f8d7da;
	 color: #721c24; 
	 padding: 15px; 
	 border-radius: 5px; 
	 border: 1px solid #f5c6cb;
	 max-width: 100%; /* Maximum width of the element */
     margin: 15px auto; /* Center the element horizontally with some margin */
	} 
	
	

	
	.search-data{
		position: relative;
		left: 10%;
		background-color: #2789f1;
		color: #ffffff;
		padding: 15px;
		border-radius: 5px;
		border: 1px solid #2789f1;
		max-width: 100%; /* Maximum width of the element */
		margin: 15px auto; /* Center the element horizontally with some margin */
	}
	
	@media (max-width: 768px) { /* Adjust breakpoint as needed */
    .search-data, .no-data {
        left: 15%;
        max-width: 100%;
        padding: 10px;
    }

</style>


<div class="card card-outline card-primary rounded-0 shadow">
	
	<div class="card-header">
		<h3 class="card-title">Search Pigeon</h3>
	
	</div>
	
	
	
<div class="container-fluid">
			</br>
			<center>
				<form action="#" method="get" id="filterForm">
					<input type="hidden" name="page" value="searchpigeon/search">
					
					<label for="barcode">Barcode:</label>
					<input type="text" name="barcode" id="barcode" required class="form-control-border" value="<?php echo isset($_GET['barcode']) ? $_GET['barcode'] : ''; ?>" onkeydown="if(event.keyCode==13) { submitForm(); return false; }">
					
					<input type="submit" value="Search" class="form-control-border">
				</form>
			</center>
			</br>
			

	</br>
	<div class="row"> 
	
	<?php
   
	if(isset($_GET['barcode']) && $_GET['barcode'] > 0){
   
   
	if ( isset($total_count) && $total_count == 0) {
   ?>
   
        <div>
				<h4 class="no-data">No data available.</h4>
		</div>
   <?php
   }else{
	?>
			
	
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
	
		<dt class="text-muted">Pigeon Code</dt>
        <dd class="pl-3"><?= isset($p_code) ? $p_code : "" ?></dd>
		
		<dt class="text-muted">Pigeon Name</dt>
        <dd class="pl-3"><?= isset($p_name) ? $p_name : "" ?></dd>
	
		<dt class="text-muted">Pigeon Category</dt>
        <dd class="pl-3"><?= isset($p_category) ? $p_category : "" ?></dd>
	
        <dt class="text-muted">Sire Code</dt>
        <dd class="pl-3"><?= isset($p_sire) ? $p_sire : "" ?></dd>
		
		<dt class="text-muted">Dam Code</dt>
        <dd class="pl-3"><?= isset($p_dam) ? $p_dam : "" ?></dd>
		
        <dt class="text-muted">Pigeon Bloodline</dt>
        <dd class="pl-3"><?= isset($p_bloodline) ? $p_bloodline : "" ?></dd>
		
	    <dt class="text-muted">Date Hatch</dt>
        <dd class="pl-3"><?= isset($p_hatch) ? date("F j, Y", strtotime($p_hatch)) : "" ?></dd>
		
		<dt class="text-muted">Age</dt>
        <dd class="pl-3"><?= isset($p_age) ? $p_age : "" ?></dd>
		
		<dt class="text-muted">Owner</dt>
        <dd class="pl-3"><?= isset($firstname) ? $firstname : "" ?> <?= isset($middlename) ? $middlename : "" ?> <?= isset($lastname) ? $lastname : "" ?></dd>

		
		<dt class="text-muted">Phone Number</dt>
        <dd class="pl-3"><?= isset($contact) ? $contact : "" ?></dd>
		</dl>
	</div>
	
	<div class="col-md-3">
	<dl>
        <dt class="text-muted">Description</dt>
        <dd class="pl-3"><?= isset($p_description) ? html_entity_decode($p_description) : "" ?></dd>
    </dl>
	</div>
	
	<?php
   }
  
  
   }else{
	   
  ?>
  
  
	<div >
		<h5 class="search-data">Search the Pigeon using barcode to view details.</h5>
	</div>




  <?php

	    }
  

       ?>
	
	</div>
	<div class="clear-fix mb-3"></div>
	
	

</div>

	
	</div>


<script>
    function submitForm() {
        const form = document.getElementById('filterForm');
        const barcode = form.querySelector('input[name="barcode"]').value;
        const url = `?page=${form.querySelector('input[name="page"]').value}&barcode=${barcode}`;
        
        window.location.href = url;
    }
</script>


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






