<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    session_start();
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    
    include('connection.php');

        // vehicle id
        $sql = "select vid from vehicle order by vid desc limit 1";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
            $_SESSION['vid'] =  $vid = $data['vid'];
                
        }

        //parking_slot id
        
        $sql = "select psid from ps where status='available' limit 1";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
                $psid = $data['psid'];
                echo "<script>alert('psid');</script>";
        }

        
        //insert into transaction
        $discount=0;
        if(empty($_SESSION['discount']) || (!(isset($_SESSION['discount'])))){
            $discount=0;
        }else{
            $discount=$_SESSION['discount'];
        }
        $sql = "insert into transaction(uid,discount,amount,ptype,pdate) values('$_SESSION[uid]','$discount','$_SESSION[amount]','$_SESSION[pm]',current_date)";
        $res = mysqli_query($con,$sql);

        //occupied or reserved slot
        if(!(isset($_SESSION['reserve_block'])) || empty($_SESSION['reserve_block']) ){
            $sql = "Update ps set status='occupied',vnumber='$_SESSION[vnumber]',adate=current_date where psid='$psid'";
            $res = mysqli_query($con,$sql);
            echo "<script>alert('done')</script>";

        }else{
            $sql = "update ps set status='reserved',vnumber='$_SESSION[vnumber]',adate=current_date where block='$_SESSION[reserve_block]' and slot_number='$_SESSION[reserve_slot]'";
            $res = mysqli_query($con,$sql);

            $sql = "select * from ps where block='$_SESSION[reserve_block]' and slot_number='$_SESSION[reserve_slot]'";
            $res = mysqli_query($con,$sql);

            while(mysqli_fetch_array($res)){
                $psid = $data['psid'];
            }
            
        }

        //Insert into enty/exit
        $sql = "insert into entery(vid,psid,entry_time,exit_time,duration) values('$vid','$psid','$_SESSION[entry]','$_SESSION[exit]','$_SESSION[duration]')";
        $res = mysqli_query($con,$sql);

              
//Load Composer's autoloader
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'heartticker698@gmail.com';                     //SMTP username
    $mail->Password   = 'wcqfnnyglgplgrka';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
   
    $mail->setFrom('heartticker698@gmail.com', 'Vehicle');
    $mail->addAddress($_SESSION['email'], 'hello');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    // //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML

    $block;
    $slot;

    $sql = "select *from ps  where status='occupied' order by psid desc limit 1";
    $res = mysqli_query($con,$sql);

    while($data=mysqli_fetch_array($res)){
        $_SESSION['block'] =  $block = $data['block'];
        $_SESSION['sn'] =  $slot = $data['slot_number'];
    }

    $mail->Subject = 'Booking Confirm';
    $mail->Body    = " Your Parking slot is block=$block and slot number = ".$slot."<br> Thank you for booking";
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Check you email for parking slot Information<br>';

    


} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

header('Location:http://localhost:3000/user_reciept_send.php');
 
    ?>
    Insert More?<a href="user_vehicle.php"><br><br> click here</a>
</head>
<body>
    
</body>
</html>
<style>
    a{
        background-color: green;
        color: white;
        text-decoration: none;
        padding: 5px;
        border-radius: 5px;
        border: solid 2px black;
    }
    a:hover{
        background-color: light green;
    }
</style>