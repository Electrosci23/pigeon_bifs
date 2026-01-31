<?php
require_once('../config.php');
Class Master extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	function capture_err(){
		if(!$this->conn->error)
			return false;
		else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	
	function save_shop_type(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `shop_type_list` where `name` = '{$name}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Shop Type already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `shop_type_list` set {$data} ";
			}else{
				$sql = "UPDATE `shop_type_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Shop Type successfully saved.";
				else
				$resp['msg'] = " Shop Type successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	
	function save_breed(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `breed` where `sire_code` = '{$sire_code}' and dam_code = '{$dam_code}' ".(!empty($id) ? " and b_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Breed already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `breed` set {$data} ";
			}else{
				$sql = "UPDATE `breed` set {$data} where b_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Breed Type successfully saved.";
				else
				$resp['msg'] = " Breed Type successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	function save_health(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `health` where `p_id` = '{$p_id}' and h_remarks = '{$h_remarks}' ".(!empty($id) ? " and h_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Health already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `health` set {$data} ";
			}else{
				$sql = "UPDATE `health` set {$data} where h_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Health Type successfully saved.";
				else
				$resp['msg'] = " Health Type successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	function save_event(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `race_event` where `p_id` = '{$p_id}' and event_name = '{$event_name}' and event_location = '{$event_location}' and r_date = '{$r_date}'".(!empty($id) ? " and r_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Event already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `race_event` set {$data} ";
			}else{
				$sql = "UPDATE `race_event` set {$data} where r_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Event Type successfully saved.";
				else
				$resp['msg'] = " Event Type successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	function save_deworming(){
		$_POST['d_desc'] = htmlentities($_POST['d_desc']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `deworming` where `p_id` = '{$p_id}' and `n_drug` = '{$n_drug}' ".(!empty($id) ? " and de_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Deworming already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `deworming` set {$data} ";
			}else{
				$sql = "UPDATE `deworming` set {$data} where de_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New deworming successfully saved.";
				else
				$resp['msg'] = " Deworming successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	function save_vaccine(){
		$_POST['v_desc'] = htmlentities($_POST['v_desc']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `vaccination` where `p_id` = '{$p_id}' and `v_name` = '{$v_name}' ".(!empty($id) ? " and v_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Vaccination already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `vaccination` set {$data} ";
			}else{
				$sql = "UPDATE `vaccination` set {$data} where v_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New vaccination successfully saved.";
				else
				$resp['msg'] = " Vaccination successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	function save_feeding(){
		$_POST['f_desc'] = htmlentities($_POST['f_desc']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `feeding` where `p_id` = '{$p_id}' and `f_name` = '{$f_name}' ".(!empty($id) ? " and f_id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Feeding already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `feeding` set {$data} ";
			}else{
				$sql = "UPDATE `feeding` set {$data} where f_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New feeding successfully saved.";
				else
				$resp['msg'] = " Feeding successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		
		
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	function delete_shop_type(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `shop_type_list` set delete_flag = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Shop Type successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_category(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `category_list` where `name` = '{$name}' and vendor_id = '{$vendor_id}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = " Category already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `category_list` set {$data} ";
			}else{
				$sql = "UPDATE `category_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Category successfully saved.";
				else
				$resp['msg'] = " Category successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_category(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `category_list` set delete_flag = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Category successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_product(){
		$_POST['description'] = htmlentities($_POST['description']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `product_list` where vendor_id = '{$vendor_id}' and `name` = '{$name}' and delete_flag = 0 ".(!empty($id) ? " and id != '{$id}'" : ""))->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = ' Product Name Already exists.';
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `product_list` set {$data} ";
			}else{
				$sql = "UPDATE `product_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$pid = empty($id) ? $this->conn->insert_id : $id;
				$resp['pid'] = $pid;
				$resp['status'] = 'success';
				if(empty($id))
					$resp['msg'] = " New Product successfully saved.";
				else
					$resp['msg'] = " Product successfully updated.";
				
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					if(!is_dir(base_app."uploads/products"))
					mkdir(base_app."uploads/products");
					$fname = 'uploads/products/'.($pid).'.png';
					$dir_path =base_app. $fname;
					$upload = $_FILES['img']['tmp_name'];
					$type = mime_content_type($upload);
					$allowed = array('image/png','image/jpeg');
					if(!in_array($type,$allowed)){
						$resp['msg']=" But Image failed to upload due to invalid file type.";
					}else{
						
				
						list($width, $height) = getimagesize($upload);
						$new_height = $height; 
						$new_width = $width; 
						$t_image = imagecreatetruecolor($new_width, $new_height);
						imagealphablending( $t_image, false );
						imagesavealpha( $t_image, true );
						$gdImg = ($type == 'image/png')? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
						imagecopyresampled($t_image, $gdImg, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
						if($gdImg){
								if(is_file($dir_path))
								unlink($dir_path);
								$uploaded_img = imagepng($t_image,$dir_path);
								imagedestroy($gdImg);
								imagedestroy($t_image);
								if(isset($uploaded_img) && $uploaded_img == true){
									$qry = $this->conn->query("UPDATE `product_list` set image_path = concat('{$fname}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) where id = '$pid' ");
								}
						}else{
						$resp['msg']=" But Image failed to upload due to unkown reason.";
						}
					}
					
				}
			}else{
				$resp['status'] = 'failed';
				if(empty($id))
					$resp['msg'] = " Product has failed to save.";
				else
					$resp['msg'] = " Product has failed to update.";
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}

		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	
		function save_pigeon(){
		$_POST['s_description'] = htmlentities($_POST['s_description']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
			if(empty($id)){
				$sql = "INSERT INTO `sire` set {$data} ";
			}else{
				$sql = "UPDATE `sire` set {$data} where s_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			
			if($save){
				$pid = empty($id) ? $this->conn->insert_id : $id;
				$resp['pid'] = $pid;
				$resp['status'] = 'success';
				if(empty($id))
					$resp['msg'] = " New Pigeon successfully saved.";
				else
					$resp['msg'] = " Pigeon successfully updated.";
				
				
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					if(!is_dir(base_app."uploads/products"))
					mkdir(base_app."uploads/products");
					$fname = 'uploads/products/'.($pid).'.png';
					$dir_path =base_app. $fname;
					$upload = $_FILES['img']['tmp_name'];
					$type = mime_content_type($upload);
					$allowed = array('image/png','image/jpeg');
					if(!in_array($type,$allowed)){
						$resp['msg']=" But Image failed to upload due to invalid file type.";
					}else{
						
				
						list($width, $height) = getimagesize($upload);
						$new_height = $height; 
						$new_width = $width; 
						$t_image = imagecreatetruecolor($new_width, $new_height);
						imagealphablending( $t_image, false );
						imagesavealpha( $t_image, true );
						$gdImg = ($type == 'image/png')? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
						imagecopyresampled($t_image, $gdImg, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
						if($gdImg){
								if(is_file($dir_path))
								unlink($dir_path);
								$uploaded_img = imagepng($t_image,$dir_path);
								imagedestroy($gdImg);
								imagedestroy($t_image);
								if(isset($uploaded_img) && $uploaded_img == true){
									$qry = $this->conn->query("UPDATE `sire` set image_path = concat('{$fname}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) where s_id = '$pid' ");
								}
						}else{
						$resp['msg']=" But Image failed to upload due to unkown reason.";
						}
					}
					
				}
				
				
			if(isset($_FILES['img2']) && $_FILES['img2']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname2 = 'uploads/products/'.($pid).'_img2.png'; // Change '_img2' as needed
				$dir_path2 = base_app . $fname2;
				$upload2 = $_FILES['img2']['tmp_name'];
				$type2 = mime_content_type($upload2);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type2, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width2, $height2) = getimagesize($upload2);
					$new_height2 = $height2; 
					$new_width2 = $width2; 
					$t_image2 = imagecreatetruecolor($new_width2, $new_height2);
					imagealphablending($t_image2, false);
					imagesavealpha($t_image2, true);
					$gdImg2 = ($type2 == 'image/png') ? imagecreatefrompng($upload2) : imagecreatefromjpeg($upload2);
					imagecopyresampled($t_image2, $gdImg2, 0, 0, 0, 0, $new_width2, $new_height2, $width2, $height2);
					if($gdImg2) {
						if(is_file($dir_path2)) {
							unlink($dir_path2);
						}
						$uploaded_img2 = imagepng($t_image2, $dir_path2);
						imagedestroy($gdImg2);
						imagedestroy($t_image2);
						if(isset($uploaded_img2) && $uploaded_img2 == true) {
							$qry = $this->conn->query("UPDATE `sire` SET image_path2 = concat('{$fname2}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE s_id = '$pid'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}
			
			
				if(isset($_FILES['img3']) && $_FILES['img3']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname3 = 'uploads/products/'.($pid).'_img3.png'; // Change '_img3' as needed
				$dir_path3 = base_app . $fname3;
				$upload3 = $_FILES['img3']['tmp_name'];
				$type3 = mime_content_type($upload3);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type3, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width3, $height3) = getimagesize($upload3);
					$new_height3 = $height3; 
					$new_width3 = $width3; 
					$t_image3 = imagecreatetruecolor($new_width3, $new_height3);
					imagealphablending($t_image3, false);
					imagesavealpha($t_image3, true);
					$gdImg3 = ($type3 == 'image/png') ? imagecreatefrompng($upload3) : imagecreatefromjpeg($upload3);
					imagecopyresampled($t_image3, $gdImg3, 0, 0, 0, 0, $new_width3, $new_height3, $width3, $height3);
					if($gdImg3) {
						if(is_file($dir_path3)) {
							unlink($dir_path3);
						}
						$uploaded_img3 = imagepng($t_image3, $dir_path3);
						imagedestroy($gdImg3);
						imagedestroy($t_image3);
						if(isset($uploaded_img3) && $uploaded_img3 == true) {
							$qry = $this->conn->query("UPDATE `sire` SET image_path3 = concat('{$fname3}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE s_id = '$pid'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}

				
				
				
				
				
			}else{
				$resp['status'] = 'failed';
				if(empty($id))
					$resp['msg'] = " Pigeon has failed to save.";
				else
					$resp['msg'] = " Pigeon has failed to update.";
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		

		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
		function delete_pigeon(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `sire` where s_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Pigeon successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	
	
		function pigeon_save(){
		$_POST['p_description'] = htmlentities($_POST['p_description']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
			if(empty($id)){
				$sql = "INSERT INTO `pigeons` set {$data} ";
			}else{
				$sql = "UPDATE `pigeons` set {$data} where p_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			
			if($save){
				$pid = empty($id) ? $this->conn->insert_id : $id;
				$resp['pid'] = $pid;
				$resp['status'] = 'success';
				if(empty($id))
					$resp['msg'] = " New Pigeon successfully saved.";
				else
					$resp['msg'] = " Pigeon successfully updated.";
				
				
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					if(!is_dir(base_app."uploads/products"))
					mkdir(base_app."uploads/products");
					$fname = 'uploads/products/'.($pid).'.png';
					$dir_path =base_app. $fname;
					$upload = $_FILES['img']['tmp_name'];
					$type = mime_content_type($upload);
					$allowed = array('image/png','image/jpeg');
					if(!in_array($type,$allowed)){
						$resp['msg']=" But Image failed to upload due to invalid file type.";
					}else{
						
				
						list($width, $height) = getimagesize($upload);
						$new_height = $height; 
						$new_width = $width; 
						$t_image = imagecreatetruecolor($new_width, $new_height);
						imagealphablending( $t_image, false );
						imagesavealpha( $t_image, true );
						$gdImg = ($type == 'image/png')? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
						imagecopyresampled($t_image, $gdImg, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
						if($gdImg){
								if(is_file($dir_path))
								unlink($dir_path);
								$uploaded_img = imagepng($t_image,$dir_path);
								imagedestroy($gdImg);
								imagedestroy($t_image);
								if(isset($uploaded_img) && $uploaded_img == true){
									$qry = $this->conn->query("UPDATE `pigeons` set image_path = concat('{$fname}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) where p_id = '$pid' ");
								}
						}else{
						$resp['msg']=" But Image failed to upload due to unkown reason.";
						}
					}
					
				}
				
				
			if(isset($_FILES['img2']) && $_FILES['img2']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname2 = 'uploads/products/'.($pid).'_img2.png'; // Change '_img2' as needed
				$dir_path2 = base_app . $fname2;
				$upload2 = $_FILES['img2']['tmp_name'];
				$type2 = mime_content_type($upload2);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type2, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width2, $height2) = getimagesize($upload2);
					$new_height2 = $height2; 
					$new_width2 = $width2; 
					$t_image2 = imagecreatetruecolor($new_width2, $new_height2);
					imagealphablending($t_image2, false);
					imagesavealpha($t_image2, true);
					$gdImg2 = ($type2 == 'image/png') ? imagecreatefrompng($upload2) : imagecreatefromjpeg($upload2);
					imagecopyresampled($t_image2, $gdImg2, 0, 0, 0, 0, $new_width2, $new_height2, $width2, $height2);
					if($gdImg2) {
						if(is_file($dir_path2)) {
							unlink($dir_path2);
						}
						$uploaded_img2 = imagepng($t_image2, $dir_path2);
						imagedestroy($gdImg2);
						imagedestroy($t_image2);
						if(isset($uploaded_img2) && $uploaded_img2 == true) {
							$qry = $this->conn->query("UPDATE `pigeons` SET image_path2 = concat('{$fname2}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE p_id = '$pid'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}
			
			
				if(isset($_FILES['img3']) && $_FILES['img3']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname3 = 'uploads/products/'.($pid).'_img3.png'; // Change '_img3' as needed
				$dir_path3 = base_app . $fname3;
				$upload3 = $_FILES['img3']['tmp_name'];
				$type3 = mime_content_type($upload3);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type3, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width3, $height3) = getimagesize($upload3);
					$new_height3 = $height3; 
					$new_width3 = $width3; 
					$t_image3 = imagecreatetruecolor($new_width3, $new_height3);
					imagealphablending($t_image3, false);
					imagesavealpha($t_image3, true);
					$gdImg3 = ($type3 == 'image/png') ? imagecreatefrompng($upload3) : imagecreatefromjpeg($upload3);
					imagecopyresampled($t_image3, $gdImg3, 0, 0, 0, 0, $new_width3, $new_height3, $width3, $height3);
					if($gdImg3) {
						if(is_file($dir_path3)) {
							unlink($dir_path3);
						}
						$uploaded_img3 = imagepng($t_image3, $dir_path3);
						imagedestroy($gdImg3);
						imagedestroy($t_image3);
						if(isset($uploaded_img3) && $uploaded_img3 == true) {
							$qry = $this->conn->query("UPDATE `pigeons` SET image_path3 = concat('{$fname3}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE p_id = '$pid'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}

				
				
				
				
				
			}else{
				$resp['status'] = 'failed';
				if(empty($id))
					$resp['msg'] = " Pigeon has failed to save.";
				else
					$resp['msg'] = " Pigeon has failed to update.";
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		

		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	
	
	function delete_health(){
			extract($_POST);
			$del = $this->conn->query("DELETE FROM `health` where h_id = '{$id}'");
			if($del){
				$resp['status'] = 'success';
				$this->settings->set_flashdata('success'," Health successfully deleted.");
			}else{
				$resp['status'] = 'failed';
				$resp['error'] = $this->conn->error;
			}
			return json_encode($resp);

		}
	
		function delete_breed(){
			extract($_POST);
			$del = $this->conn->query("DELETE FROM `breed` where b_id = '{$id}'");
			if($del){
				$resp['status'] = 'success';
				$this->settings->set_flashdata('success'," Breed successfully deleted.");
			}else{
				$resp['status'] = 'failed';
				$resp['error'] = $this->conn->error;
			}
			return json_encode($resp);

		}
	
	
		function save_dam(){
		$_POST['d_description'] = htmlentities($_POST['d_description']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
			if(empty($id)){
				$sql = "INSERT INTO `dam` set {$data} ";
			}else{
				$sql = "UPDATE `dam` set {$data} where d_id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			
			if($save){
				$pidam = empty($id) ? $this->conn->insert_id : $id;
				$resp['pidam'] = $pidam;
				$resp['status'] = 'success';
				if(empty($id))
					$resp['msg'] = " New Pigeon successfully saved.";
				else
					$resp['msg'] = " Pigeon successfully updated.";
				
				
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					if(!is_dir(base_app."uploads/products"))
					mkdir(base_app."uploads/products");
					$fname = 'uploads/products/'.($pidam).'dam.png';
					$dir_path =base_app. $fname;
					$upload = $_FILES['img']['tmp_name'];
					$type = mime_content_type($upload);
					$allowed = array('image/png','image/jpeg');
					if(!in_array($type,$allowed)){
						$resp['msg']=" But Image failed to upload due to invalid file type.";
					}else{
						
				
						list($width, $height) = getimagesize($upload);
						$new_height = $height; 
						$new_width = $width; 
						$t_image = imagecreatetruecolor($new_width, $new_height);
						imagealphablending( $t_image, false );
						imagesavealpha( $t_image, true );
						$gdImg = ($type == 'image/png')? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
						imagecopyresampled($t_image, $gdImg, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
						if($gdImg){
								if(is_file($dir_path))
								unlink($dir_path);
								$uploaded_img = imagepng($t_image,$dir_path);
								imagedestroy($gdImg);
								imagedestroy($t_image);
								if(isset($uploaded_img) && $uploaded_img == true){
									$qry = $this->conn->query("UPDATE `dam` set image_path = concat('{$fname}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) where d_id = '$pidam' ");
								}
						}else{
						$resp['msg']=" But Image failed to upload due to unkown reason.";
						}
					}
					
				}
				
				
			if(isset($_FILES['img22']) && $_FILES['img22']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname2 = 'uploads/products/'.($pidam).'_img2dam.png'; // Change '_img2' as needed
				$dir_path2 = base_app . $fname2;
				$upload2 = $_FILES['img22']['tmp_name'];
				$type2 = mime_content_type($upload2);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type2, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width2, $height2) = getimagesize($upload2);
					$new_height2 = $height2; 
					$new_width2 = $width2; 
					$t_image2 = imagecreatetruecolor($new_width2, $new_height2);
					imagealphablending($t_image2, false);
					imagesavealpha($t_image2, true);
					$gdImg2 = ($type2 == 'image/png') ? imagecreatefrompng($upload2) : imagecreatefromjpeg($upload2);
					imagecopyresampled($t_image2, $gdImg2, 0, 0, 0, 0, $new_width2, $new_height2, $width2, $height2);
					if($gdImg2) {
						if(is_file($dir_path2)) {
							unlink($dir_path2);
						}
						$uploaded_img2 = imagepng($t_image2, $dir_path2);
						imagedestroy($gdImg2);
						imagedestroy($t_image2);
						if(isset($uploaded_img2) && $uploaded_img2 == true) {
							$qry = $this->conn->query("UPDATE `dam` SET image_path2 = concat('{$fname2}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE d_id = '$pidam'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}
			
			
				if(isset($_FILES['img33']) && $_FILES['img33']['tmp_name'] != ''){
				if(!is_dir(base_app."uploads/products")) {
					mkdir(base_app."uploads/products");
				}
				$fname3 = 'uploads/products/'.($pidam).'_img3dam.png'; // Change '_img3' as needed
				$dir_path3 = base_app . $fname3;
				$upload3 = $_FILES['img33']['tmp_name'];
				$type3 = mime_content_type($upload3);
				$allowed = array('image/png','image/jpeg');
				if(!in_array($type3, $allowed)) {
					$resp['msg']="But Image failed to upload due to an invalid file type.";
				} else {
					list($width3, $height3) = getimagesize($upload3);
					$new_height3 = $height3; 
					$new_width3 = $width3; 
					$t_image3 = imagecreatetruecolor($new_width3, $new_height3);
					imagealphablending($t_image3, false);
					imagesavealpha($t_image3, true);
					$gdImg3 = ($type3 == 'image/png') ? imagecreatefrompng($upload3) : imagecreatefromjpeg($upload3);
					imagecopyresampled($t_image3, $gdImg3, 0, 0, 0, 0, $new_width3, $new_height3, $width3, $height3);
					if($gdImg3) {
						if(is_file($dir_path3)) {
							unlink($dir_path3);
						}
						$uploaded_img3 = imagepng($t_image3, $dir_path3);
						imagedestroy($gdImg3);
						imagedestroy($t_image3);
						if(isset($uploaded_img3) && $uploaded_img3 == true) {
							$qry = $this->conn->query("UPDATE `dam` SET image_path3 = concat('{$fname3}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) WHERE d_id = '$pidam'");
						}
					} else {
						$resp['msg']="But Image failed to upload due to an unknown reason.";
					}
				}
			}

				
				
				
				
				
			}else{
				$resp['status'] = 'failed';
				if(empty($id))
					$resp['msg'] = " Pigeon has failed to save.";
				else
					$resp['msg'] = " Pigeon has failed to update.";
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		

		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	
	function delete_dam(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `dam` where d_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Dam successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	function delete_feeding(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `feeding` where f_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Feeding successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	
	function delete_pigeons(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `pigeons` where p_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Pigeon successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	function delete_deworm(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `deworming` where de_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Deworming successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	function delete_event(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `race_event` where r_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Event successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	function delete_vaccine(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `vaccination` where v_id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Vaccination successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	function delete_product(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `product_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Product successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	
	
	function add_to_cart(){
		$_POST['client_id'] = $this->settings->userdata('id');
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM cart_list where product_id = '{$product_id}' && client_id = '{$client_id}'")->num_rows;
		if($check > 0){
			$sql = "UPDATE cart_list set quantity = quantity + {$quantity} where product_id = '{$product_id}' && client_id = '{$client_id}' ";
		}else{
			$sql = "INSERT INTO cart_list set {$data}";
		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Product has added to cart.";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " The product has failed to add to the cart.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function update_cart_qty(){
		extract($_POST);
		$update_cart = $this->conn->query("UPDATE `cart_list` set `quantity` = '{$quantity}' where id = '{$cart_id}'");
		if($update_cart){
			$resp['status'] = 'success';
			$resp['msg'] = ' Product Quantity has updated successfully';
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = ' Product Quantity has failed to update';
			$resp['error'] = $this->conn->error;
		}
		
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_cart(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `cart_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$resp['msg'] = " Cart Item has been deleted successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Cart Item has failed to delete.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] =='success'){
			$this->settings->set_flashdata('success',$resp['msg']);
		}
		return json_encode($resp);
	}
	function place_order(){
		extract($_POST);
		$inserted=[];
		$has_failed=false;
		$gtotal = 0;
		$vendors = $this->conn->query("SELECT * FROM `vendor_list` where id in (SELECT vendor_id from product_list where id in (SELECT product_id FROM `cart_list` where client_id ='{$this->settings->userdata('id')}')) order by `shop_name` asc");
		$prefix = date('Ym-');
		$code = sprintf("%'.05d",1);
		while($vrow = $vendors->fetch_assoc()):
			$data = "";
			while(true){
				$check = $this->conn->query("SELECT * FROM order_list where code = '{$prefix}{$code}' ")->num_rows;
				if($check > 0){
					$code = sprintf("%'.05d",ceil($code) + 1);
				}else{
					break;
				}
			}
			$ref_code = $prefix.$code;
			$data = "('{$ref_code}','{$this->settings->userdata('id')}','{$vrow['id']}','{$this->conn->real_escape_string($delivery_address)}')";
			$sql = "INSERT INTO `order_list` (`code`,`client_id`,`vendor_id`,`delivery_address`) VALUES {$data}";
			$save = $this->conn->query($sql);
			if($save){
				$oid = $this->conn->insert_id;
				$inserted[] = $oid;
				$data = "";
				$gtotal = 0 ;
				$products = $this->conn->query("SELECT c.*, p.name as `name`, p.price,p.image_path FROM `cart_list` c inner join product_list p on c.product_id = p.id where c.client_id = '{$this->settings->userdata('id')}' and p.vendor_id = '{$vrow['id']}' order by p.name asc");
				while($prow = $products->fetch_assoc()):
					$total = $prow['price'] * $prow['quantity'];
					$gtotal += $total;
					if(!empty($data)) $data .= ", ";
						$data .= "('{$oid}', '{$prow['product_id']}', '{$prow['quantity']}', '{$prow['price']}')";
				endwhile;
				$sql2 = "INSERT INTO `order_items` (`order_id`,`product_id`,`quantity`,`price`) VALUES {$data}";
				$save2= $this->conn->query($sql2);
				if($save2){
					$this->conn->query("UPDATE `order_list` set `total_amount` = '{$gtotal}' where id = '{$oid}'");
				}else{
					$has_failed = true;
					$resp['sql'] = $sql2;
					break;
				}
			}else{
				$has_failed = true;
				$resp['sql'] = $sql;
				break;
			}
		endwhile;
		if(!$has_failed){
			$resp['status'] = 'success';
			$resp['msg'] = " Order has been placed";
			$this->conn->query("DELETE FROM `cart_list` where client_id ='{$this->settings->userdata('id')}'");
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Order has failed to place";
			$resp['error'] = $this->conn->error;
			if(count($inserted) > 0){
				$this->conn->query("DELETE FROM `order_list` where id in (".(implode(',',array_values($inserted))).") ");
			}
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);

		return json_encode($resp);
	}
	function cancel_order(){
		extract($_POST);
		$update = $this->conn->query("UPDATE `order_list` set `status` = 5 where id = '{$id}'");
		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Order has been cancelled successfully.";
		}else{
			$resp['status'] = 'success';
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function update_status(){
		extract($_POST);
		$update = $this->conn->query("UPDATE `order_list` set `status` = '{$status}' where id = '{$id}'");
		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Order Status has been updated successfully.";
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Order Status has failed to update.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'save_shop_type':
		echo $Master->save_shop_type();
	break;
	case 'delete_shop_type':
		echo $Master->delete_shop_type();
	break;
	case 'save_category':
		echo $Master->save_category();
	break;
	case 'delete_category':
		echo $Master->delete_category();
	break;
	case 'save_product':
		echo $Master->save_product();
	break;
	case 'save_pigeon':
		echo $Master->save_pigeon();
	break;
	case 'delete_pigeon':
		echo $Master->delete_pigeon();
	break;
	case 'save_dam':
		echo $Master->save_dam();
	break;
	case 'delete_dam':
		echo $Master->delete_dam();
	break;
	case 'delete_product':
		echo $Master->delete_product();
	break;
	case 'add_to_cart':
		echo $Master->add_to_cart();
	break;
	case 'update_cart_qty':
		echo $Master->update_cart_qty();
	break;
	case 'delete_cart':
		echo $Master->delete_cart();
	break;
	case 'place_order':
		echo $Master->place_order();
	break;
	
	
	case 'save_health':
		echo $Master->save_health();
	break;
	case 'save_breed':
		echo $Master->save_breed();
	break;
	
	case 'save_feeding':
		echo $Master->save_feeding();
	break;
	
	case 'pigeon_save':
		echo $Master->pigeon_save();
	break;
	

	case 'delete_event':
		echo $Master->delete_event();
	break;
	
	case 'delete_feeding':
		echo $Master->delete_feeding();
	break;
	
	case 'save_event':
		echo $Master->save_event();
	break;
	case 'delete_vaccine':
		echo $Master->delete_vaccine();
	break;
	case 'save_vaccine':
		echo $Master->save_vaccine();
	break;
	case 'save_deworming':
		echo $Master->save_deworming();
	break;
	case 'delete_pigeons':
		echo $Master->delete_pigeons();
	break;
	case 'delete_breed':
		echo $Master->delete_breed();
	break;
	case 'delete_deworm':
		echo $Master->delete_deworm();
	break;

	case 'delete_health':
		echo $Master->delete_health();
	break;
	case 'cancel_order':
		echo $Master->cancel_order();
	break;
	case 'update_status':
		echo $Master->update_status();
	break;
	default:
		// echo $sysset->index();
		break;
}