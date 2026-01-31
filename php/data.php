<?php
    while($row = mysqli_fetch_assoc($query)){
		
		$outgoing_id1 = $row['chat_rand'];
        $sql2 = "
		
		
		
		
		SELECT * FROM message WHERE 

		      (incoming_msg_id = {$row['chat_rand']}  OR outgoing_msg_id = {$row['chat_rand']}) 
				AND (outgoing_msg_id = {$outgoing_id} OR incoming_msg_id = {$outgoing_id}) 
				
				
				
				ORDER BY msg_id DESC LIMIT 1
				
				
				
				";
        $query2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($query2);
        (mysqli_num_rows($query2) > 0) ? $result = $row2['msg'] : $result ="No message available";
        (strlen($result) > 28) ? $msg =  substr($result, 0, 28) . '...' : $msg = $result;
        if(isset($row2['outgoing_msg_id'])){
            ($outgoing_id == $row2['outgoing_msg_id']) ? $you = "You: " : $you = "";
        }else{
            $you = "";
        }
        ($row['chat_status'] == "Offline now") ? $offline = "offline" : $offline = "";
        ($outgoing_id == $_settings->userdata('chat_rand')) ? $hid_me = "hide" : $hid_me = "";

        $output .= '<a href="./?page=chat/chat&user_id='. $row['chat_rand'] .'&user_id2='. $_settings->userdata('chat_rand').'">
                    <div class="content">
                    <img src="'. $row['avatar'] .'" alt="">
					
                    <div class="details">
                        <span>'. $row['firstname']. " " . $row['lastname'] .'</span>
                        <p>'. $you . $msg .'</p>
                    </div>
                    </div>
                    <div class="status-dot '. $offline .'"><i class="fas fa-circle"></i></div>
                </a>';
    }
?>







