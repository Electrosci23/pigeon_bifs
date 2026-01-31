
<style>
/* Base styles */
h1 {
  text-align: center;
  font-size: 24px; /* Adjust font size as needed */
  margin: 20px 0;
}

/* Media queries for responsiveness */
@media only screen and (max-width: 600px) {
  /* Adjust styles for screens up to 600px wide (typically mobile devices) */
  h1 {
    font-size: 18px; /* Decrease font size for smaller screens */
  }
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
        <div class="card-body">
            <div class="container-fluid">
                <div id="msg"></div>
              
                   
				   <h1 class="">Welcome to <?php echo $_settings->info('name') ?> - Client Side</h1>
				   
				   
		<div class="row">
				  <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-dove"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Sire</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(s_id) as total FROM sire where `client_id` = '{$_settings->userdata('id')}' ")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-dove"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Dam</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(d_id) as total FROM dam where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				  
				  
				   <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-dove"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Pigeon</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(p_id) as total FROM pigeons where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>

				 <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-list"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Breeding</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(b_id) as total FROM breed where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				   <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-bacteria"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Deworming</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(de_id) as total FROM deworming where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				 
				    <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-syringe"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Vaccination</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(v_id) as total FROM vaccination where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				  
					
					

				  
				   <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-utensils"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Feeding</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(f_id) as total FROM feeding where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				  
				  
				   <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-calendar"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Event</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(r_id) as total FROM race_event where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				  
				  <div class="col-12 col-sm-4 col-md-4">
					<div class="info-box">
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-notes-medical"></i></span>

					  <div class="info-box-content">
						<span class="info-box-text">Total Health</span>
						<span class="iinfo-box-number text-right h4">
						  <?php 
							$total = $conn->query("SELECT count(h_id) as total FROM health where `client_id` = '{$_settings->userdata('id')}'")->fetch_assoc()['total'];
							echo format_num($total);
						  ?>
						  <?php ?>
						</span>
					  </div>
					  <!-- /.info-box-content -->
					</div>
					<!-- /.info-box -->
				  </div>
				  
				  
				  
				  
				  
				  
				  

		</div>
				   
				   
				   
                 </div>
            </div>
        </div>
    </div>
	
	
	</div>
</div>










