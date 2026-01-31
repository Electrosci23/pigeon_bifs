<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry1 = $conn->query("SELECT * FROM breed WHERE b_id = '{$_GET['id']}'");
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
		<input type="hidden" name ="id" value="<?php echo isset($b_id) ? $b_id : '' ?>">
		<input type="hidden" name ="client_id" value="<?= $_settings->userdata('id') ?>">
		<div class="row">
			<div class="col-md-6">
			
			
			
				<div class="form-group">
						<label for="s_code" class="control-label">Sire Code</label>
						<select type="text" id="sire_code" name="sire_code" class="form-control form-control-sm form-control-border select2" required>
							<option value="" disabled <?= !isset($sire_code) ? 'selected' : "" ?>>Please Select</option>
							<?php 
							$breed = $conn->query("SELECT * FROM `sire` where client_id= '{$_settings->userdata('id')}'");
							while($row = $breed->fetch_assoc()):
							?>
							<option value="<?= $row['s_code'] ?>" <?= isset($s_code) && $s_code == $row['s_code'] ? 'selected': '' ?>><?= $row['s_code'] ?></option>
							<?php endwhile; ?>
						</select>
				</div>
			
			
			
				<div class="form-group">
						<label for="s_code" class="control-label">Dam Code</label>
						<select type="text" id="dam_code" name="dam_code" class="form-control form-control-sm form-control-border select2" required>
							<option value="" disabled <?= !isset($dam_code) ? 'selected' : "" ?>>Please Select</option>
							<?php 
							$breed = $conn->query("SELECT * FROM `dam` where client_id= '{$_settings->userdata('id')}'");
							while($row = $breed->fetch_assoc()):
							?>
							<option value="<?= $row['d_code'] ?>" <?= isset($d_code) && $d_code == $row['d_code'] ? 'selected': '' ?>><?= $row['d_code'] ?></option>
							<?php endwhile; ?>
						</select>
				</div>
			
				
			
			
				<div class="form-group">
					<label for="name" class="control-label">Date Breed</label>
					<input name="b_date" id="b_date" type="date"class="form-control form-control-sm form-control-border" value="<?php echo isset($b_date) ? $b_date : ''; ?>" required>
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
				url:_base_url_+"classes/Master.php?f=save_breed",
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

