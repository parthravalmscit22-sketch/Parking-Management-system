<?php
    session_start();
    include("connection.php");

    // $sql = "select *from transaction where uid=$_SESSION[uid] order by uid desc limit 1";
    // $res = mysqli_query($con,$sql);

    // while($data=mysqli_fetch_array($res)){
    //         $_SESSION['pdate'] = $data['pdate'];
    //         $_SESSION['ptype'] = $data['ptype'];
    //         $_SESSION['amt']   = $data['amount'];
    // }

    $sql = "select TIME(entry_time) As login from entery where vid='$_SESSION[vid] order by vid desc limit 1'";
 $res = mysqli_query($con,$sql);

 while($data = mysqli_fetch_array($res)){
    $et = $data['login'];
 }

 $sql = "select TIME(exit_time) As login from entery where vid='$_SESSION[vid] order by vid desc limit 1'";
 $res = mysqli_query($con,$sql);

 while($data = mysqli_fetch_array($res)){
    $ext = $data['login'];
 }
date_default_timezone_set('Asia/kolkata');
$cd = date("y-m-d");

 $recipthtml = "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Document</title>

</head>
<body>

    <div class='design'>
    <form>
        <div>
            <table style='border-spacing: 5px;border:none;' >
                 <h1> PARKING PAYMENT</h1>
    
                
                    <tr> 
                        <th>Date</th> 
                        <td>$cd</td> 
                    </tr>
                 
                                        
                    
                        <tr>
                            <th>Location</th> 
                            <td>Opposit VR Mall</td>
                        </tr>
                    
                    
                    
                        <tr>
                            <th>VEHICLE</th> 
                            <td>$_SESSION[vnumber]</td>
                        </tr>
                    
                    

                    
                    
                        <tr >
                            <th class='b'>SLOT NUMBER</th>  
                            <td class='b'> $_SESSION[reserve_block]$_SESSION[slot]</td> 
                         </tr>
                    
                    
                        <tr>
                            <th style='font-size: 18px;'>Entry time</th>
                            <td>$et</td>
                        </tr>

                        <tr>
                            <th style='font-size: 18px;'>Exit time</th>
                            <td>$ext</td>
                        </tr>
                    
                        <tr>
                            <th style='font-size: 18px;' class='b'>Duration</th>
                            <td class='b'>$_SESSION[duration] hour</td>
                        </tr>

                        <tr>
                            <th style='font-size: 18px;' class='b'>Discount</th>
                            <td class='b'>$_SESSION[discount]%</td>
                        </tr>
                    
                        <th style='font-size: 22px;'>Total</th>
                        <td>$_SESSION[amount]</td>
                    

                    
                        <tr>
                            <th>PAYMENT METHOD</th>
                            <td>$_SESSION[pm]</td>
                        </tr>
                    
                </div>            
            </table>
            <div style='text-align: center;'>
                <h3>THANK YOU!</h3>
            </div>
        </div>
        </form>
    </div>
</body>
</html>

<style>
    h1{
        border-bottom: 3px black solid;
        text-align: center;
        justify-content: center;
        align-items: center;
        display: flex;
    }

    body{
       background-color: #e0e0e0;
       display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: 'Courier New', Courier, monospace;

    }
    th{
        text-align: left;
    }

    td{
        text-align: right;
        font-weight: bold;
    }

    .b{
        border-bottom: 2px dashed black;
    }
    
    .design{
        
        box-shadow: 5px 5px 5px black;
        padding: 20px;
        background-color: #e0e0e0;
       display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: 'Courier New', Courier, monospace;

    }

</style>";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;


require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
// require 'PHPMailer/SMTP.php';
require 'PHPMailer/src/SMTP.php';
require 'Dompdf/autoload.inc.php';

$dompdf = new Dompdf();
$dompdf->loadHtml($recipthtml);
$dompdf->setPaper('A4','portait');
$dompdf->render();
$pdfOutput = $dompdf->output();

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

    $mail->addStringAttachment($pdfOutput,'reciept.pdf');

    // //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                              
    //Set email format to HTML

    $mail->Subject = 'Payment Reciept';
    $mail->Body    = " Your payment reciept";
    $mail->AltBody = 'here is your payment reciept thank you parking with us !!';

    $mail->send();
    echo 'Check you email for parking slot Information<br>';

   

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
header('Location:http://localhost:3000/user_recipt.php');
?>