<?php
	require_once('../config.php'); 
    $outgoing_id = $_settings->userdata('chat_rand');
    $sql = "SELECT * FROM client_list WHERE NOT chat_rand = {$outgoing_id} ORDER BY id DESC";
    $query = mysqli_query($conn, $sql);
    $output = "";
    if(mysqli_num_rows($query) == 0){
        $output .= "No users are available to chat";
    }elseif(mysqli_num_rows($query) > 0){
        include_once "data.php";
    }
    echo $output;
?>