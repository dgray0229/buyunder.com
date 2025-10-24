<?php 


      
    // Storing name in $name variable 
    $fname = $_POST['fname']; 
    
    // Storing google recaptcha response 
    // in $recaptcha variable 
    $recaptcha = $_POST['g-recaptcha-response']; 
  
    // Put secret key here, which we get 
    // from google console 
    $secret_key = '6LeMTEcqAAAAALB5Lv_20O5y0k3HdlxaKX4eqNWL'; 
  
    // Hitting request to the URL, Google will 
    // respond with success or error scenario 
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
          . $secret_key . '&response=' . $recaptcha; 
  
    // Making request to verify captcha 
    $response = file_get_contents($url); 
  
    // Response return by google is in 
    // JSON format, so we have to parse 
    // that json 
    $response = json_decode($response); 
  
    // Checking, if response is true or not 
    if ($response->success == true) { 
        $ip=$_SERVER['REMOTE_ADDR'];
        $fname = htmlspecialchars($_POST['fname']);
        $lname = htmlspecialchars($_POST['lname']);
        $email = htmlspecialchars($_POST['email']);
        $dm = htmlspecialchars($_POST['dm']);
        $offer = htmlspecialchars($_POST['offer']);
        $msg = htmlspecialchars($_POST['msg']);
        $offerQuery = "
            INSERT INTO `OFFERS` (
                `id`, 
                `ip`, 
                `fname`,
                `lname`,
                `email`,
                `dm`,
                `offer`,
                `msg`,
                `date`
            )
            VALUES(
                '0',
                '$ip',
                '$fname',
                '$lname',
                '$email',
                '$dm',
                '$offer',
                '$msg',
                CURDATE()
            );
        ";
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email format";
        } else {
            include 'connect.php';
            mysqli_query($con, $offerQuery);
            echo 'Your offer has been submitted! Please wait 1-3 days for a response!';
        }
        
        
        
        
    } else { 
        echo '<script>alert("Error in Google reCAPTACHA")</script>'; 
    } 

  
?>