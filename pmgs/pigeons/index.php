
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
                      <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                          Breeding
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                          Feeding
                        </p>
                      </a>
                    </li>
					
					<li class="nav-item dropdown">
                      <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                          Vaccine
                        </p>
                      </a>
                    </li>
                   
				   
				   <li class="nav-item dropdown">
                      <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                          Event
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
					  <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-dove"></i></span>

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

		</div>
				   
				   
				   
                 </div>
            </div>
        </div>
    </div>
	
	
	</div>
</div>










