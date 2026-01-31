<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT * FROM sire WHERE s_id = '{$_GET['id']}'");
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
		<input type="hidden" name ="id" value="<?php echo isset($s_id) ? $s_id : '' ?>">
		<input type="hidden" name ="client_id" value="<?= $_settings->userdata('id') ?>">
		<div class="row">
			<div class="col-md-6">
			
				<div class="form-group">
					<label for="name" class="control-label">Code</label>
					<input name="s_code" id="s_code" type="text"class="form-control form-control-sm form-control-border" value="<?php echo isset($s_code) ? $s_code : ''; ?>" required>
				</div>
			
			
				<div class="form-group">
					<label for="name" class="control-label">Name</label>
					<input name="s_name" id="s_name" type="text"class="form-control form-control-sm form-control-border" value="<?php echo isset($s_name) ? $s_name : ''; ?>" required>
				</div>
			
			
				<div class="form-group">
					<label for="name" class="control-label">Bloodline</label>
					<input name="s_bloodline" id="s_bloodline" type="text"class="form-control form-control-sm form-control-border" value="<?php echo isset($s_bloodline) ? $s_bloodline : ''; ?>" required>
				</div>
				
				
				<div class="form-group">
					<label for="name" class="control-label">Date Registered</label>
					<input name="s_datereg" id="s_datereg" type="date"class="form-control form-control-sm form-control-border" value="<?php  echo isset($s_datereg) ? $s_datereg : ''; ?>" required>
				</div>
				
				
				<div class="form-group">
					<label for="name" class="control-label">Age</label>
					<input name="s_age" id="s_age" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($s_age) ? $s_age : ''; ?>" required>
				</div>
				
				<div class="form-group">
					<label for="name" class="control-label">Cage</label>
					<input name="s_cage" id="s_cage" type="text"class="form-control form-control-sm form-control-border" value="<?php  echo isset($s_cage) ? $s_cage : ''; ?>" required>
				</div>
				
				
				<div class="form-group">
					<label for="description" class="control-label">Description</label>
					<textarea name="s_description" id="s_description" rows="4"class="form-control form-control-sm rounded-0 summernote" required><?php echo isset($s_description) ? html_entity_decode($s_description) : ''; ?></textarea>
				</div>
				

				
				
			</div>
			<div class="col-md-6">
				
			
			
				<div class="form-group">
					<label for="logo" class="control-label">Pigeon Body Image</label>
					<input type="file" id="logo" name="img" class="form-control form-control-sm form-control-border" onchange="displayImg(this,$(this))" accept="image/png, image/jpeg" <?= !isset($s_id) ? 'required' : '' ?>>
				</div>
				<div class="form-group col-md-6 text-center">
					<img src="<?= validate_image(isset($image_path) ? $image_path : "") ?>" alt="Product Image" id="cimg" class="border border-gray img-thumbnail">
				</div>
				
				
				<div class="form-group">
					<label for="logo" class="control-label">Pigeon Eye Image</label>
					<input type="file" id="logo" name="img2" class="form-control form-control-sm form-control-border" onchange="displayImg2(this,$(this))" accept="image/png, image/jpeg" <?= !isset($s_id) ? 'required' : '' ?>>
				</div>
				<div class="form-group col-md-6 text-center">
					<img src="<?= validate_image(isset($image_path2) ? $image_path2 : "") ?>" alt="Product Image" id="cimg2" class="border border-gray img-thumbnail">
				</div>
				
				
			    <div class="form-group">
					<label for="logo" class="control-label">Pigeon Wing Image</label>
					<input type="file" id="logo" name="img3" class="form-control form-control-sm form-control-border" onchange="displayImg3(this,$(this))" accept="image/png, image/jpeg" <?= !isset($s_id) ? 'required' : '' ?>>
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
		$('#uni_modal_p').on('shown.bs.modal',function(){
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
		
		$('#uni_modal_p #product-form').submit(function(e){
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
				url:_base_url_+"classes/Master.php?f=save_pigeon",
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

