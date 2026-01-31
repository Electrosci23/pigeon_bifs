<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT * FROM pigeons WHERE p_id = '{$_GET['id']}'");
    if($qry1->num_rows > 0){
        foreach($qry1->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
?>
		<center>Unknown</center>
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
 
<div class="container-fluid">
	<form action="" id="product-form">
		<input type="hidden" name ="id" value="<?php echo isset($p_id) ? $p_id : '' ?>">
		<input type="hidden" name ="client_id" value="<?= $_settings->userdata('id') ?>">
		<div class="row">
			<div class="col-md-6">
			
				<div class="form-group">
					<label for="p_code" class="control-label">Pigeon Code</label>
					<input name="p_code" id="p_code" type="text"class="form-control form-control-sm form-control-border" value="<?php echo isset($p_code) ? $p_code : ''; ?>" required>
				</div>
			
			
				<div class="form-group">
					<label for="p_name" class="control-label">Pigeon Name</label>
					<input name="p_name" id="p_name" type="text"class="form-control form-control-sm form-control-border" value="<?php echo isset($p_name) ? $p_name : ''; ?>" required>
				</div>
					
				
				<div class="form-group">
						<label for="s_code" class="control-label">Pigeon Category</label>
						<select type="text" id="p_category" name="p_category" class="form-control form-control-sm form-control-border select2" required>
							<option value="" disabled <?= !isset($p_category) ? 'selected' : "" ?>>Please Select</option>
							<option value="Squabs" <?= isset($p_category) && $p_category == 'Squabs' ? 'selected': '' ?>>Squabs</option>
							<option value="Champions" <?= isset($p_category) && $p_category == 'Champions' ? 'selected': '' ?>>Champions</option>
						</select>
				</div>
				
				
				<div class="form-group">
						<label for="d_code" class="control-label">Sire Code</label>
						<select type="text" id="p_sire" name="p_sire" class="form-control form-control-sm form-control-border select2" required>
							<option value="" disabled <?= !isset($p_sire) ? 'selected' : "" ?>>Please Select</option>
							<?php 
							$breed = $conn->query("SELECT * FROM `sire` where client_id= '{$_settings->userdata('id')}'");
							while($row = $breed->fetch_assoc()):
							?>
							<option value="<?= $row['s_code'] ?>" <?= isset($s_code) && $s_code == $row['s_code'] ? 'selected': '' ?>><?= $row['s_code'] ?></option>
							<?php endwhile; ?>
						</select>
				</div>
			
			
			
				<div class="form-group">
						<label for="p_s_code" class="control-label">Dam Code</label>
						<select type="text" id="p_dam" name="p_dam" class="form-control form-control-sm form-control-border select2" required>
							<option value="" disabled <?= !isset($p_dam) ? 'selected' : "" ?>>Please Select</option>
							<?php 
							$breed = $conn->query("SELECT * FROM `dam` where client_id= '{$_settings->userdata('id')}'");
							while($row = $breed->fetch_assoc()):
							?>
							<option value="<?= $row['d_code'] ?>" <?= isset($d_code) && $d_code == $row['d_code'] ? 'selected': '' ?>><?= $row['d_code'] ?></option>
							<?php endwhile; ?>
						</select>
				</div>
				
			
				<div class="form-group">
					<label for="p_bloodline" class="control-label">Pigeon Bloodline</label>
					<input name="p_bloodline" id="p_bloodline" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($p_bloodline) ? $p_bloodline : ''; ?>" required>
				</div>


				<div class="form-group">
					<label for="p_cage" class="control-label">Pigeon Cage</label>
						<input name="p_cage" id="p_cage" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($p_cage) ? $p_cage : ''; ?>" required>
				</div>
				
				<div class="form-group">
					<label for="p_age" class="control-label">Age</label>
						<input name="p_age" id="p_age" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($p_age) ? $p_age : ''; ?>" required>
				</div>


				<div class="form-group">
					<label for="p_date" class="control-label">Date Hatch</label>
						<input name="p_hatch" id="p_hatch" type="date"class="form-control form-control-sm form-control-border" value="<?php  echo isset($p_hatch) ? $p_hatch : ''; ?>" required>
				</div>


				
				
				<div class="form-group">
					<label for="p_date" class="control-label">Barcode</label>
						<input name="barcode" id="barcode" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($barcode) ? $barcode : ''; ?>" required>
				</div>


				<div class="form-group">
					<label for="p_description" class="control-label">Description</label>
					<textarea name="p_description" id="p_description" rows="4"class="form-control form-control-sm rounded-0 summernote" required><?php echo isset($p_description) ? html_entity_decode($p_description) : ''; ?></textarea>
				</div>


				
				
				
			</div>
			<div class="col-md-6">

				<div class="form-group">
					<label for="logo" class="control-label">Pigeon Body Image</label>
					<input type="file" id="logo" name="img" class="form-control form-control-sm form-control-border" onchange="displayImg(this,$(this))" accept="image/png, image/jpeg" <?= !isset($p_id) ? 'required' : '' ?>>
				</div>
				<div class="form-group col-md-6 text-center">
					<img src="<?= validate_image(isset($image_path) ? $image_path : "") ?>" alt="Product Image" id="cimg" class="border border-gray img-thumbnail">
				</div>
				
				
				<div class="form-group">
					<label for="logo" class="control-label">Pigeon Eye Image</label>
					<input type="file" id="logo" name="img2" class="form-control form-control-sm form-control-border" onchange="displayImg2(this,$(this))" accept="image/png, image/jpeg" <?= !isset($p_id) ? 'required' : '' ?>>
				</div>
				<div class="form-group col-md-6 text-center">
					<img src="<?= validate_image(isset($image_path2) ? $image_path2 : "") ?>" alt="Product Image" id="cimg2" class="border border-gray img-thumbnail">
				</div>
				
				
			    <div class="form-group">
					<label for="logo" class="control-label">Pigeon Wing Image</label>
					<input type="file" id="logo" name="img3" class="form-control form-control-sm form-control-border" onchange="displayImg3(this,$(this))" accept="image/png, image/jpeg" <?= !isset($p_id) ? 'required' : '' ?>>
				</div>
				<div class="form-group col-md-6 text-center">
					<img src="<?= validate_image(isset($image_path3) ? $image_path3 : "") ?>" alt="Product Image" id="cimg3" class="border border-gray img-thumbnail">
				</div>
				
				
				
				
				
				
			</div>
		</div>
		
	</form>
</div>


<script>
   
   
   function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }else{
	        	$('#cimg').attr('src', '<?= validate_image(isset($image_path) ? $image_path : "") ?>');
        }
	}
	
	
	 function displayImg2(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg2').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }else{
	        	$('#cimg2').attr('src', '<?= validate_image(isset($image_path2) ? $image_path2 : "") ?>');
        }
	}
	
	
		 function displayImg3(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg3').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }else{
	        	$('#cimg3').attr('src', '<?= validate_image(isset($image_path3) ? $image_path3 : "") ?>');
        }
	}
	
	
	
		$(document).ready(function(){
		$('#uni_modal_d').on('shown.bs.modal',function(){
			$('.summernote').summernote({
		        height: "40vh",
		        toolbar: [
		            [ 'style', [ 'style' ] ],
		            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
		            [ 'fontname', [ 'fontname' ] ],
		            [ 'fontsize', [ 'fontsize' ] ],
		            [ 'color', [ 'color' ] ],
		            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
		            [ 'table', [ 'table' ] ],
		            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
		        ]
		    })
		})
	
	$(document).ready(function(){
		
		$('#uni_modal_d #product-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			 if(_this[0].checkValidity() == false){
				 _this[0].reportValidity();
				 return false;
			 }
			var el = $('<div>')
				el.addClass("alert err-msg")
				el.hide()
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=pigeon_save",
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
				error:err=>{
					console.error(err)
					el.addClass('alert-danger').text("An error occured");
					_this.prepend(el)
					el.show('.modal')
					end_loader();
				},
				success:function(resp){
					if(typeof resp =='object' && resp.status == 'success'){
						location.reload();
					}else if(resp.status == 'failed' && !!resp.msg){
                        el.addClass('alert-danger').text(resp.msg);
						_this.prepend(el)
						el.show('.modal')
                    }else{
						el.text("An error occured");
                        console.error(resp)
					}
					$("html, body").scrollTop(0);
					end_loader()

				}
			})
			
			
		})

        
	})
	
	     
	})
</script>

