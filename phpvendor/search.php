<?php
   
    require_once('../config.php'); 

    $outgoing_id = trim($_settings->userdata('chat_rand'));
    $searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);

    $sql = "SELECT * FROM vendor_list WHERE NOT chat_rand = {$outgoing_id} AND (shop_name LIKE '%{$searchTerm}%' OR shop_owner LIKE '%{$searchTerm}%') ";
    $output = "";
    $query = mysqli_query($conn, $sql);
    if(mysqli_num_rows($query) > 0){
        include_once "data.php";
    }else{
        $output .= 'No user found related to your search term';
    }
    echo $output;
?>