<?php
	require_once('../config.php'); 
    $outgoing_id = $_settings->userdata('chat_rand');
    $sql = "SELECT * FROM vendor_list  ORDER BY id DESC";
    $query = mysqli_query($conn, $sql);
    $output = "";
    if(mysqli_num_rows($query) == 0){
        $output .= "No users are available to chat";
    }elseif(mysqli_num_rows($query) > 0){
        include_once "data.php";
    }
    echo $output;
?>