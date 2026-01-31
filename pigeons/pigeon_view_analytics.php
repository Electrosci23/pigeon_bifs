<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
	
	
	
	
	
	
	
	
	$qry1 = $conn->query("SELECT SUM(CASE WHEN d.`w_remarks` = 'Win' THEN 1 ELSE 0 END) AS total_wins,
								 SUM(CASE WHEN d.`w_remarks` = 'Lose' THEN 1 ELSE 0 END) AS total_lose,
								 SUM(CASE WHEN d.`remarks` = '3rd Place Finish' THEN 1 ELSE 0 END) AS total_finish,
								 SUM(d.`p_id`) as total_count,
								 SUM(d.`d_cover`) as total_d_cover,
								 SUM(d.`ave_speed`) as total_ave_speed
								 FROM `race_event` AS d 
								 JOIN `pigeons` AS p 
								 ON d.`p_id` = p.`p_id` 
								 WHERE d.`p_id` = '{$_GET['id']}'");
    if($qry1->num_rows > 0){
        foreach($qry1->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
        echo "<script> alert('Unkown Pigeon ID.'); location.replace('./?page=pigeons/pigeons') </script>";
        exit;
    }
	
	
	}else{
    echo "<script> alert('Pigeon ID is required.'); location.replace('./?page=pigeons/pigeons') </script>";
    exit;
}
?>
 
<style>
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



<div class="container-fluid">

	<div class="row"> 

<div class="col-md-6">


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
            <td><?= isset($total_d_cover) ? $total_d_cover : "" ?></td> <!-- Replace with actual number -->
        </tr>
        <tr>
            <td>Average Speed in Races (km/h)</td>
            <td><?= isset($total_ave_speed) ? $total_ave_speed : "" ?></td> <!-- Replace with actual number -->
        </tr>
        <tr>
            <td>Number of Health Issues</td>
            <td>0</td> <!-- Replace with actual number -->
        </tr>
    </tbody>
</table>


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


</div>
<div class="col-md-6">

<h2>Performance Graphs</h2>

<canvas id="barChart"></canvas>
<canvas id="pieChart"></canvas>
<canvas id="cognitiveChart"></canvas>



</div>
	
	
	
	</div>
	<div class="clear-fix mb-3"></div>
	<div class="text-right">
		<button class="btn btn-default bg-gradient-dark btn-sm btn-flat" type="button" data-dismiss="modal"><i class="fa f-times"></i> Close</button>
	</div>
	

</div>






<script>
    // Bar Chart
    var ctxBar = document.getElementById('barChart').getContext('2d');
    var barChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Races Participated', 'Wins', 'Lose', 'Distance Covered (km)', 'Average Speed (km/h)', 'Health Issues'],
            datasets: [{
                label: 'Performance',
                data: [<?= isset($total_count) ? $total_count : "" ?>, <?= isset($total_wins) ? $total_wins : "" ?>, <?= isset($total_lose) ? $total_lose : "" ?>, <?= isset($total_d_cover) ? $total_d_cover : "" ?>, <?= isset($total_ave_speed) ? $total_ave_speed : "" ?>, 0], // Replace with actual numbers
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
					'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 159, 64, 1)',
					'rgba(255, 99, 132, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(54, 162, 235, 1)',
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