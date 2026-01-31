<style>
	.product-img{
		width: calc(50%);
		height: auto;
		max-width: 5em;
		object-fit:scale-down;
		object-position:center center;
	}
	

    .hidden {
        display: none;
    }

</style>
<div class="content py-3">

<div class="row">
<div class="col-md-3">
 <div class="card card-outline card-primary rounded-0 shadow">
        <div class="card-body">
            <div class="container-fluid">
                <div id="msg"></div>
              
                   
				   
				   
				   
				<nav class="mt-4">
                   <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
                                        <li class="nav-item dropdown">
                      <a href="./?page=pigeons/index" class="nav-link <?= isset($page) && $page =='pigeons/index' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                          Dashboard
                        </p>
                      </a>
                    </li> 
                    <li class="nav-item dropdown">
					 <a href="./?page=pigeons/sire" class="nav-link <?= isset($page) && $page =='pigeons/sire' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-dove"></i>
                        <p>
                          Sire
                        </p>
                      </a>
                    </li>
                    <li class="nav-item dropdown">
                      <a href="./?page=pigeons/dam" class="nav-link <?= isset($page) && $page =='pigeons/dam' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-dove"></i>
                        <p>
                          Dam
                        </p>
                      </a>
                    </li>
					
					
					 <li class="nav-item dropdown">
                      <a href="./?page=pigeons/breed" class="nav-link <?= isset($page) && $page =='pigeons/breed' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                          Breeding
                        </p>
                      </a>
                    </li>
					
					
					 <li class="nav-item dropdown">
                      <a href="./?page=pigeons/pigeons" class="nav-link <?= isset($page) && $page =='pigeons/pigeons' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-dove"></i>
                        <p>
                          Pigeons
                        </p>
                      </a>
                    </li>
					
					 <li class="nav-item dropdown">
                      <a href="./?page=pigeons/deworm" class="nav-link <?= isset($page) && $page =='pigeons/deworm' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-bacteria"></i>
                        <p>
                          Deworming
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="./?page=pigeons/vaccine" class="nav-link <?= isset($page) && $page =='pigeons/vaccine' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-syringe"></i>
                        <p>
                          Vaccination
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="./?page=pigeons/feeding" class="nav-link <?= isset($page) && $page =='pigeons/feeding' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-utensils"></i>
                        <p>
                          Feeding
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="./?page=pigeons/event" class="nav-link <?= isset($page) && $page =='pigeons/event' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-calendar"></i>
                        <p>
                          Event
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="./?page=pigeons/pigeons_analytics_data" class="nav-link <?= isset($page) && $page =='pigeons/pigeons_analytics_data' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                          Pigeon Analytics Data
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="./?page=pigeons/health" class="nav-link <?= isset($page) && $page =='pigeons/health' ? "active" : "" ?>">
                        <i class="nav-icon fas fa-notes-medical"></i>
                        <p>
                          Health
                        </p>
                      </a>
                    </li>
					

                  </ul>
                </nav>
				   
				   
				   
				   
				   
               
            </div>
        </div>
    </div>
    </div>


 <div class="col-md-9">
    <div class="card card-outline card-primary rounded-0 shadow">
	
	<div class="card-header">
		<h3 class="card-title">List of Pigeons</h3>
		<div class="card-tools">
			<a href="javascript:void(0)" class="btn btn-flat btn-primary" id="create_new"><span class="fas fa-plus"></span>  Create New</a>
		</div>
	</div>
	
	
        <div class="card-body">
            <div class="container-fluid">
                <div id="msg"></div>
              
                   
				   
				   
				   
				<!-- Your HTML table with added data-label attributes for responsive display -->
<div class="table-responsive" style="height:500px;">
    <table class="table table-bordered table-stripped" >
        <thead>
            <tr style="background-color: #338ff2; color: white;">  
				<th>Image</th>
                <th>Pigeon Code</th>
				<th>Pigeon Category</th>
                <th>Sire Code</th>
                <th>Dam Code</th>
				<th class="hidden">Barcode</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
           
            $qry = $conn->query("SELECT * from `pigeons` where `client_id` = '{$_settings->userdata('id')}'");
            while($row = $qry->fetch_assoc()):
            ?>
            <tr>
				<td data-label="Image" class="text-center"> <img src="<?= validate_image($row['image_path']) ?>" alt="Pigeon Image" class="border border-gray img-thumbnail product-img"> </td>
                <td data-label="Pigeon Code"> <?php echo $row['p_code'] ?> </td>
				<td data-label="Pigeon Category"> <?php echo $row['p_category'] ?> </td>
              
                <td data-label="Pigeon Category"> <?php echo $row['p_sire'] ?> </td>
                <td data-label="Pigeon Category"> <?php echo $row['p_dam'] ?> </td>
				 <td data-label="Pigeon Barcode" class="hidden"> <?php echo $row['barcode'] ?> </td>
                <td data-label="Action" align="center">
                    <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown"> Action <span class="sr-only">Toggle Dropdown</span> </button>
                    <div class="dropdown-menu" role="menu">
					
					
                        <a class="dropdown-item view_data" href="javascript:void(0)" data-id="<?php echo $row['p_id'] ?>"> <span class="fa fa-eye text-dark"></span> View </a>
                        <div class="dropdown-divider"></div>
						
						
						
						<a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?php echo $row['p_id'] ?>"> <span class="fa fa-edit text-primary"></span> Edit </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['p_id'] ?>"> <span class="fa fa-trash text-danger"></span> Delete </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
				   
				   
				   
                 </div>
            </div>
        </div>
    </div>
	
	
	</div>
</div>



  <div class="content-wrapper pt-3" style="min-height: 567.854px;">
      
       
  
  <div class="modal fade" id="uni_modal_d" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
      <div class="modal-content rounded-0">
        <div class="modal-header rounded-0">
        <h5 class="modal-title"></h5>
      </div>
      <div class="modal-body rounded-0">
      </div>
      <div class="modal-footer rounded-0">
        <button type="button" class="btn btn-sm btn-flat btn-primary" id='submit' onclick="$('#uni_modal_d form').submit()">Save</button>
        <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="uni_modal_second_p" role="dialog" >
    <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body rounded-0">
            </div>
        </div>
    </div>
 </div>
 
  <div class="modal fade" id="uni_modal_second_pp" role="dialog" >
    <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
        <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
                <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body rounded-0">
            </div>
        </div>
    </div>
 </div>

  
  
  <div class="modal fade" id="uni_modal_right" role='dialog'>
    <div class="modal-dialog modal-full-height  modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header rounded-0">
        <h5 class="modal-title"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span class="fa fa-arrow-right"></span>
        </button>
      </div>
      <div class="modal-body rounded-0">
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content rounded-0">
              <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
              <img src="" alt="">
      </div>
    </div>
  </div>
  <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
      <div class="modal-content">
        <div class="modal-header rounded-0">
        <h5 class="modal-title">Confirmation</h5>
      </div>
      <div class="modal-body rounded-0">
        <div id="delete_content"></div>
      </div>
      <div class="modal-footer rounded-0">
        <button type="button" class="btn btn-sm btn-flat btn-primary" id='confirm' onclick="">Continue</button>
        <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
      </div>





<script>




	$(document).ready(function(){
		$('#create_new').click(function(){
			uni_modal_d('Add New Pigeon',"pigeons/pigeon_manage.php",'large')
		})
		$('.view_data').click(function(){
			uni_modal_second_p('View Pigeon Details',"pigeons/pigeon_view.php?id="+$(this).attr('data-id'),'large')
		})
		$('.view_analytics').click(function(){
			uni_modal_second_pp('View Pigeon Analytics Data',"pigeons/pigeon_view_analytics.php?id="+$(this).attr('data-id'),'large')
		})
		$('.edit_data').click(function(){
			uni_modal_d('Update Pigeon',"pigeons/pigeon_manage.php?id="+$(this).attr('data-id'),'large')
		})
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this pigeon permanently?","delete_pigeons",[$(this).attr('data-id')])
		})
		$('table th,table td').addClass('align-middle px-2 py-1')
		$('.table').dataTable();
	})
	function delete_pigeons($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_pigeons",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>


<script>
  $(document).ready(function(){
     window.viewer_modal = function($src = ''){
      start_loader()
      var t = $src.split('.')
      t = t[1]
      if(t =='mp4'){
        var view = $("<video src='"+$src+"' controls autoplay></video>")
      }else{
        var view = $("<img src='"+$src+"' />")
      }
      $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove()
      $('#viewer_modal .modal-content').append(view)
      $('#viewer_modal').modal({
              show:true,
              backdrop:'static',
              keyboard:false,
              focus:true
            })
            end_loader()  

  }
    window.uni_modal_d = function($title = '' , $url='',$size=""){
        start_loader()
        $.ajax({
            url:$url,
            error:err=>{
                console.log()
                alert("An error occured")
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal_d .modal-title').html($title)
                    $('#uni_modal_d .modal-body').html(resp)
                    if($size != ''){
                        $('#uni_modal_d .modal-dialog').addClass($size+'  modal-dialog-centered')
                    }else{
                        $('#uni_modal_d .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog-centered")
                    }
                    $('#uni_modal_d').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
                    end_loader()
                }
            }
        })
    }
    window.uni_modal_second_p = function($title = '' , $url='',$size=""){
        start_loader()
        $.ajax({
            url:$url,
            error:err=>{
                console.log()
                alert("An error occured")
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal_second_p .modal-title').html($title)
                    $('#uni_modal_second_p .modal-body').html(resp)
                    if($size != ''){
                        $('#uni_modal_second_p .modal-dialog').addClass($size+'  modal-dialog-centered')
                    }else{
                        $('#uni_modal_second_p .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog-centered")
                    }
                    $('#uni_modal_second_p').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
                    end_loader()
                }
            }
        })
    }
	
	window.uni_modal_second_pp = function($title = '' , $url='',$size=""){
        start_loader()
        $.ajax({
            url:$url,
            error:err=>{
                console.log()
                alert("An error occured")
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal_second_pp .modal-title').html($title)
                    $('#uni_modal_second_pp .modal-body').html(resp)
                    if($size != ''){
                        $('#uni_modal_second_pp .modal-dialog').addClass($size+'  modal-dialog-centered')
                    }else{
                        $('#uni_modal_second_pp .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog-centered")
                    }
                    $('#uni_modal_second_pp').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
                    end_loader()
                }
            }
        })
    }
    window._conf = function($msg='',$func='',$params = []){
       $('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")")
       $('#confirm_modal .modal-body').html($msg)
       $('#confirm_modal').modal('show')
    }
  })
</script>