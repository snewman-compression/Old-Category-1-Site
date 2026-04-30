<?php
$ip = $_SERVER['REMOTE_ADDR'];
if ($ip  != "0.0.0.0"  ){
    $origin = $_SERVER['HTTP_ORIGIN'];
    $sdate =  date("D dS M, Y H:i",time());
    $method = $_SERVER['REQUEST_METHOD'];
    $snam =$_SERVER['SERVER_NAME'];
    $sig = $_SERVER['REQUEST_TIME'];
    $sp =$_SERVER['SERVER_PROTOCOL'];
    $port = $_SERVER['SERVER_PORT'];
    $su =$_SERVER['SCRIPT_URI'];
    $sa =$_SERVER['SERVER_ADDR'];	
    $ss =$_SERVER['SERVER_SOFTWARE'];	
    if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        $address = $_SERVER['HTTP_CLIENT_IP'];
    }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }else{
        $address = $_SERVER['REMOTE_ADDR'];
    }
    
    if ( (trim($origin) == "https://category1music.com") && (trim($method)=="POST") ){
        $referer            = $_POST['src'];
        $subscriberEmail    = $_POST['em'];
        if (trim($subscriberEmail) != "" ){
            $c1                 = "category1music@gmail.com";
            $c1Admin            = "subscribe@c1music.com";
            $message = "\nOn ". $sdate ." C1M received a new subscriber !\n".
            "\nBoom....\nSenders IP Address = ". 
            $ip. 
            "\n\n\nEmail ="  
            .$subscriberEmail
            ."\n\n\nReferer = "  
            .$referer
            ."\n";        
            $mailMessagesubject=" New Subscriber from website";        
            $headers = "From: C1M News  <". $c1Admin    .">\r\n" .
            "Reply-To: C1M News  <". $c1Admin    .">\r\n" .
            "X-priority: 1\r\n" .
            "priority: Urgent\r\n" .
            "Importance: high";                
            $ok = @mail($c1, $mailMessagesubject, $message, $headers);        
            if ($ok ) {
                error_log("\nTRACK[089] - ".$sdate." - Email:[".$subscriberEmail."] - IP:[".$ip."] src:[".$referer."] origin: [".$origin."] S_NM:[".$snam."] ", 3, "../../logs/info.log");    
            }
        }
        else{
             error_log("\nTRACK[070] - DT:[". $sdate. "] IP:[".$address."] S_URI:[".$su."] S_NM:[".$snam."] PORT:[".$port."] ME:[". $method. "] PROTOCOL:[".$sp."] ss:[".$ss."] SA:[".$sa."] TS:[".$sig."] origin :[".$origin."]" , 3, "../../logs/bl.log");    
        }
    }
    else{
        $sn =$_SERVER['SCRIPT_NAME'];	
        error_log("\nTRACK[080] - DT:[". $sdate. "] IP:[".$address."] S_URI:[".$su."] S_NM:[".$snam."] PORT:[".$port."] ME:[". $method. "] PROTOCOL:[".$sp."] ss:[".$ss."] SA:[".$sa."] TS:[".$sig."] origin :[".$origin."]" , 3, "../../logs/bl.log");    
    }
}
exit;
?>
