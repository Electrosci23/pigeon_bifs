
	<?php
	// CHECK EVENT BY DATE START AND DATE END
	$labels = [];
	$distanceData = [];
	$speedData = [];
		
	$id = isset($_GET['id']) ? $_GET['id'] : '';
	$condition = "WHERE p.`p_id` = '$id'";


	if(isset($_GET['by_date_start']) && isset($_GET['by_date_end'])){
		$start_date = $_GET['by_date_start'];
		$end_date = $_GET['by_date_end'];
		$condition .= " AND d.`r_date` BETWEEN '$start_date' AND '$end_date'";
	}

	$qry1 = $conn->query("SELECT SUM(CASE WHEN d.`w_remarks` = 'Win' THEN 1 ELSE 0 END) AS total_wins,
								 SUM(CASE WHEN d.`w_remarks` = 'Lose' THEN 1 ELSE 0 END) AS total_lose,
								 SUM(CASE WHEN d.`remarks` = '3rd Place Finish' THEN 1 ELSE 0 END) AS total_finish,
								 COUNT(d.`p_id`) as total_count,
								 (d.`r_date`) as r_date,
								 AVG(d.`d_cover`) as total_d_cover,
								 AVG(d.`ave_speed`) as total_ave_speed
								 FROM `race_event` AS d 
								 JOIN `pigeons` AS p 
								 ON d.`p_id` = p.`p_id` 
								 $condition");
		if($qry1->num_rows > 0){
			foreach($qry1->fetch_assoc() as $k => $v){
				$$k=$v;
				
			
			
			}

		}else{
			echo "<script> alert('Unkown Pigeon ID.'); location.replace('./?page=pigeons/pigeons_analytics_data') </script>";
			exit;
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

<script src="<?php echo base_url ?>plugins/chart.js/chart.js"></script>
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



	#uni_modal .modal-footer{
		display:none
	}
	
		table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            text-align: left;
			
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
			border: 1px solid #dddddd;
        }
        th {
            background-color: #338ff2;
			color: white;
			
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        canvas {
            max-width: 600px;
            margin: 20px auto;
        }
        
        #barChart, #pieChart, #cognitiveChart {
            width: 100%;
            height: 100%;
            border: 1px solid #ccc; /* Optional: Add border for visualization */
            margin-bottom: 20px; /* Optional: Add some margin for spacing */
        }
		
		@media screen and (max-width: 800px) {
			  th, td, #barChart, #pieChart, #cognitiveChart {
				width: 100%; /* The width is 100%, when the viewport is 800px or smaller */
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
	
	<div class="card-header">
		<h3 class="card-title">Pigeon Analytics Data</h3>
	
	</div>
	
	
        <div class="card-body">
            <div class="container-fluid">
                <div id="msg"></div>
              
                   
				   
				   
				   
				<!-- Your HTML table with added data-label attributes for responsive display -->
				<div class="table-responsive" style="height:auto;">
   


				 <form action="#" method="get">
				
				 
					<input type="hidden" name="page" value="pigeons/pigeons_analytics_data">
					
					
						<label for="s_code" class="control-label">Pigeon Code</label>
						<select type="text" id="id" name="id" class="form-control-border select2" required>
							<option value=""  disabled <?= !isset($id) ? 'selected' : "" ?>>Please Select</option>
							<?php 
							$breed = $conn->query("SELECT * FROM `pigeons` where p_category = 'Champions' and client_id= '{$_settings->userdata('id')}'");
							while($row = $breed->fetch_assoc()):
							?>
							<option value="<?= $row['p_id'] ?>" <?= isset($p_id) && $p_id == $row['p_id'] ? 'selected': '' ?>><?= $row['p_code'] ?></option>
							<?php endwhile; ?>
						</select>
						
						
						
						
					<label for="by_date_start">Start Date:</label>
					<input type="date" name="by_date_start" id="by_date_start" required class=" form-control-border"   value="<?php echo isset($_GET['by_date_start']) ? $_GET['by_date_start'] : ''; ?>" >
					<label for="by_date_end">End Date:</label>
					<input type="date" name="by_date_end" id="by_date_end"  required class="   form-control-border"  value="<?php echo isset($_GET['by_date_end']) ? $_GET['by_date_end'] : ''; ?>" >
					<input type="submit" value="Filter" class=" form-control-border " >
				</form>


   </br>
   
   
   <?php
   
	if(isset($_GET['id']) && $_GET['id'] > 0){
   
   
	if ( isset($total_count) && $total_count == 0) {
   ?>
   
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb;">
    <h4>No data available.</h4>
		</div>
   <?php
   }else{
	?>
         <h2>Performance Table</h2>	
<table>
    <thead >
        <tr >
            <th>Criteria</th>
            <th>Performance</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Number of Event Races Participated</td>
            <td><?= isset($total_count) ? $total_count : "" ?></td> <!-- Replace with actual number -->
        </tr>
        <tr>
            <td>Number of Wins</td>
            <td><?= isset($total_wins) ? $total_wins : "" ?></td> <!-- Replace with actual number -->
        </tr>
		<tr>
            <td>Number of Lose</td>
            <td><?= isset($total_lose) ? $total_lose : "" ?></td> <!-- Replace with actual number -->
        </tr>
		<tr>
            <td>Distance Covered in Races (km)</td>
            <td><?= isset($total_health) ? $total_d_cover : "" ?> </td> <!-- Replace with actual number -->
        </tr>
		
		<tr>
            <td>Average Speed in Races (km/h)</td>
            <td><?= isset($total_health) ? $total_ave_speed : "" ?> </td> <!-- Replace with actual number -->
        </tr>
       <tr>
            <td>Number of Health Issues</td>
            <td><?= isset($total_health) ? $total_health : "" ?> </td> <!-- Replace with actual number -->
        </tr>
    </tbody>
</table>







<h2>Performance Graphs</h2>

<canvas id="raceChart"></canvas>
<canvas id="barChart"></canvas>
<canvas id="pieChart"></canvas>
<canvas id="cognitiveChart"></canvas>


<h2>Performance Evaluation</h2>

<p>
    Based on the analytics for the current month, the pigeon's performance can be categorized as:
</p>

<ul>
    <li>
        <strong>Excellent</strong>: The pigeon has shown outstanding performance with frequent wins and consistent success.
    </li>
    <li>
        <strong>Good</strong>: The pigeon has performed well with a good number of wins.
    </li>
    <li>
        <strong>Moderate</strong>: The pigeon has an average performance with some wins.
    </li>
    <li>
        <strong>Needs Improvement</strong>: The pigeon's performance is below average and requires improvement in races.
    </li>
</ul>
	<?php
   }
  
  
   }else{
	   
  ?>
  
  
<div style="background-color: #2789f1; color: #ffffff; padding: 15px; border-radius: 5px; border: 1px solid #2789f1;">
    <h5>Select the Pigeon code, start date, and end date to view analytics data.</h5>
</div>




  <?php

	    }
  

       ?>
  

   
</div>
				   
				   
				   
         </div>
         </div>
         </div>
         </div>
	
	
	</div>
</div>

<script>
    function submitForm() {
        const form = document.getElementById('filterForm');
        const id = form.querySelector('select[name="id"]').value;
        const startDate = form.querySelector('input[name="by_date_start"]').value;
        const endDate = form.querySelector('input[name="by_date_end"]').value;
        
        const url = `?page=${form.querySelector('input[name="page"]').value}&id=${id}&by_date_start=${startDate}&by_date_end=${endDate}`;
        
        window.location.href = url;
    }
</script>




<script>
    var labels = <?php echo $labelsJSON; ?>;
    var distanceData = <?php echo $distanceDataJSON; ?>;
    var speedData = <?php echo $speedDataJSON; ?>;

    var ctx = document.getElementById('raceChart').getContext('2d');
    var raceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Distance Covered in Races (km)',
                data: distanceData,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                pointRadius: 5,
                pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                pointBorderColor: 'rgba(75, 192, 192, 1)',
                pointHoverRadius: 8,
                pointHoverBackgroundColor: 'rgba(75, 192, 192, 1)',
                pointHoverBorderColor: 'rgba(75, 192, 192, 1)',
            },
            {
                label: 'Average Speed in Races (km/h)',
                data: speedData,
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                pointRadius: 5,
                pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                pointBorderColor: 'rgba(255, 99, 132, 1)',
                pointHoverRadius: 8,
                pointHoverBackgroundColor: 'rgba(255, 99, 132, 1)',
                pointHoverBorderColor: 'rgba(255, 99, 132, 1)',
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Value'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 14
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Race Analytics',
                    font: {
                        size: 18
                    }
                }
            }
        }
    });

</script>







<script>








    // Bar Chart
    var ctxBar = document.getElementById('barChart').getContext('2d');
    var barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Races Participated', 'Wins', 'Lose', 'Health Issues'],
            datasets: [{
                label: 'Performance',
                data: [<?= isset($total_count) ? $total_count : "" ?>, <?= isset($total_wins) ? $total_wins : "" ?>, <?= isset($total_lose) ? $total_lose : "" ?>, <?= isset($total_health) ? $total_health : "" ?>], // Replace with actual numbers
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
					'rgba(255, 99, 132, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 159, 64, 1)',
					'rgba(255, 99, 132, 1)',  
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart
    var ctxPie = document.getElementById('pieChart').getContext('2d');
    var pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Wins', 'Losses'],
            datasets: [{
                data: [<?= isset($total_wins) ? $total_wins : "" ?>,  <?= isset($total_lose) ? $total_lose : "" ?>], // Replace with actual numbers
                backgroundColor: [  
                    'rgba(255, 205, 86, 0.2)',
					'rgba(255, 99, 132, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 205, 86, 1)',
					'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        }
    });

    // Cognitive Evaluation Chart
    var ctxCognitive = document.getElementById('cognitiveChart').getContext('2d');
    var cognitiveChart = new Chart(ctxCognitive, {
        type: 'doughnut',
        data: {
            labels: ['Excellent', 'Good', 'Moderate', 'Needs Improvement'],
            datasets: [{
                data: [1, 0, 0, 0], // Replace with actual numbers
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 99, 132, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Cognitive Evaluation
    var totalWins = <?= isset($total_wins) ? $total_wins : "" ?>; // Replace with actual number
    var totalLoses = <?= isset($total_wins) ? $total_lose : "" ?>; // Replace with actual number

	
    var cognitiveResult = '';

	
		if ((totalWins >= 1 && totalLoses == 0) || (totalWins >= 20 && totalLoses <= 5)) {
			cognitiveResult = 'Excellent';
		} else if ((totalWins >= 4 && totalLoses <= 2) || (totalWins >= 15 && totalLoses <= 8)) {
			cognitiveResult = 'Good';
		} else if ((totalWins >= 3 && totalLoses <= 3) || (totalWins >= 10 && totalLoses <= 15)) {
			cognitiveResult = 'Moderate';
		} else {
			cognitiveResult = 'Needs Improvement';
		}

	
	
	

	
	

    // Update the Cognitive Evaluation Chart
    if (cognitiveChart) {
        cognitiveChart.destroy(); // Destroy the existing chart
    }

    cognitiveChart = new Chart(ctxCognitive, {
        type: 'doughnut',
        data: {
            labels: ['Excellent', 'Good', 'Moderate', 'Needs Improvement'],
            datasets: [{
                data: [cognitiveResult === 'Excellent' ? 1 : 0, cognitiveResult === 'Good' ? 1 : 0, cognitiveResult === 'Moderate' ? 1 : 0, cognitiveResult === 'Needs Improvement' ? 1 : 0],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 99, 132, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        }
    });

   

</script>

