<style>
  .user-img{
        position: absolute;
        height: 27px;
        width: 27px;
        object-fit: cover;
        left: -7%;
        top: -12%;
  }
  .btn-rounded{
        border-radius: 50px;
  }
</style>
<!-- Navbar -->
      <style>
        #login-nav {
          position: fixed !important;
          top: 0 !important;
          z-index: 1038;
          padding: 0.3em 2.5em !important;
        }
        #top-Nav{
          top: 0.74em;
        }
        .text-sm .layout-navbar-fixed .wrapper .main-header ~ .content-wrapper, .layout-navbar-fixed .wrapper .main-header.text-sm ~ .content-wrapper {
          margin-top: calc(3.6) !important;
          padding-top: calc(2.1em) !important
      }
      </style>
      <nav class="w-100 px-2 py-1 position-fixed top-0 text-light" style="background-color: #338ff2; color: white;" id="login-nav">
        <div class="d-flex justify-content-between w-100">
          <div>
		  
          
			
			
          </div>
          <div>
            <?php if($_settings->userdata('id') > 0 && $_settings->userdata('login_type') ==3): ?>
              
              
            
			  
			  
            <?php else: ?>
              
            <?php endif; ?>
          </div>
        </div>
      </nav>
	  
	  
      <nav class="main-header navbar navbar-expand-md navbar-light border-0 text-sm bg-gradient-light shadow" id='top-Nav'>
        
        <div class="container">
          <a href="./" class="navbar-brand">
            <img src="<?php echo validate_image($_settings->info('logo'))?>" alt="Site Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span><?= $_settings->info('short_name') ?></span>
          </a>

         

          <div class="collapse navbar-collapse order-3" id="navbarCollapse">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
			
			
              <li class="nav-item">
                <a href="./" class="nav-link ">Home</a>
              </li>
			  
			  
			 
			 
			  
			  
              <li class="nav-item">
                <a href="./?page=market" class="nav-link ">Market</a>
              </li>
             
			  
              <?php if($_settings->userdata('id') > 0 && $_settings->userdata('login_type') == 3): ?>
              <li class="nav-item">
                <?php 
                $cart_count = $conn->query("SELECT sum(quantity) FROM `cart_list` where client_id = '{$_settings->userdata('id')}'")->fetch_array()[0];
                $cart_count = $cart_count > 0 ? $cart_count : 0;
                ?>
                <a href="./?page=orders/cart" class="nav-link "><span class="badge badge-secondary rounded-cirlce"><?= format_num($cart_count) ?></span> Cart</a>
              </li>
              <li class="nav-item">
                <a href="./?page=orders/my_orders" class="nav-link ">My Orders</a>
              </li>
			  
			   <li class="nav-item">
                <a href="./?page=pigeons/index" class="nav-link ">Pigeons</a>
               </li>
			   
			   	<li class="nav-item">
                <a href="./?page=searchpigeon/search" class="nav-link ">Search Pigeons</a>
                </li>
			   
			   
			    <li class="nav-item">
                <a href="./?page=chat/users" class="nav-link ">Chat Client</a>
                </li>
				
				<li class="nav-item">
                <a href="./?page=chatvendor/users" class="nav-link ">Chat Vendor</a>
                </li>
				
				
			
			  
			  
			    <li class="nav-item">
			   <div class="dropdown">
                <a href="javascript:void(0)" class="dropdown-toggle text-reset text-decoration-none" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mx-2"><img src="<?= validate_image($_settings->userdata('avatar')) ?>" class="img-thumbnail rounded-circle" alt="User Avatar" id="client-img-avatar">  <span class="mx-2">Welcome, <?= !empty($_settings->userdata('username')) ? $_settings->userdata('username') : $_settings->userdata('email') ?></span>
                </a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <a class="dropdown-item" href="./?page=manage_account" ><span class="fa fa-user" ></span>  Manage Account</a>
                  <a class="dropdown-item" href="<?= base_url.'classes/Login.php?f=logout_client&chat_rand=' . $_settings->userdata('chat_rand') ?>"><span class="fas fa-sign-out-alt"></span> Logout</a>

                </div>
              </div>
			  
			  </li>
			  
			  
			  
			  
			  
			  
			     <?php else: ?>
			    <li class="nav-item">
				<a href="./login.php" class="nav-link" >Client Login</a> 
			   </li>
			   
			    <li class="nav-item">
				<a href="./vendor" class="nav-link">Vendor Login</a> 
			   </li>
              <?php endif; ?>
            </ul>
          </div>
          <!-- Right navbar links -->
          <div class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
            <button class="navbar-toggler order-1 border-0 text-sm" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
          </div>
        </div>
      </nav>
      <!-- /.navbar -->
      <script>
        $(function(){
          
        })
      </script>