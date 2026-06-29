<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.15.1/jquery.validate.min.js"></script>
<link href="https://fonts.googleapis.com/css?family=Kaushan+Script" rel="stylesheet">
      <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

      <link rel="stylesheet" href="login.css">
      <?php
      use PHPMailer\PHPMailer\PHPMailer;
      use PHPMailer\PHPMailer\SMTP;
      use PHPMailer\PHPMailer\Exception;
      
        session_start();
        include('connection.php');
        $eemai = $epw="";
        $femai = $fpw=0;
        $attemp = $_SESSION['attemp'];

        if($_SESSION['attemp'] == -1 || $_SESSION['attemp']>3){
            echo  "<script>alert('Only 3 wrong attemp allowed')</script>";
            $_SESSION['attemp'] =0;
        }

       if($_SERVER['REQUEST_METHOD'] == "POST"){
            $sql="select *from user";
            $res = mysqli_query($con,$sql);

            while($data=mysqli_fetch_array($res)){
                if($data['email'] == $_POST['email']){
                  $femai = 1;
                  
                    if($data['password'] == $_POST['pw']){
                        $_SESSION['uid'] = $data['uid'];
                        $_SESSION['email'] = $data['email'];
                        
                        $_SESSION['last_name'] = $data['ln'] ;
                        $_SESSION['first_name'] = $data['fn'] ;
                        $_SESSION['contact']=$contact['contact'] ;
                        $_SESSION['email']=$data['email'] ;                
                        $sql = "insert into notification(uid,nmessage,status,ndate) values('$data[uid]','login','login',current_date)";
                        $res=mysqli_query($con,$sql);

                        if(isset($_POST['remember'])){
                           setcookie("email",$_POST["email"],time()+3600);
                           setcookie('pw',$_POST["pw"],time()+3600);
                       }
                       else{
                           setcookie("email","",time()-3600);
                           setcookie('pw',"",time()-3600);
                       }

                       if($_POST['pw']=='Admin@123' && $_POST['email']=='admin@gmail.com'){
                        header('Location:http://localhost:3000/admin_static.php');                        
                    }

                       
 //Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function


    if($_SERVER['REQUEST_METHOD']=="POST"){


       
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
    $mail->addAddress($_POST["email"], '');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    // //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Here is the subject';
    $mail->Body    = " Login successfully";
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
       
    } 
        header('Location:http://localhost:3000/user_vehicle.php');                        
        }
        else{
               $epw="Incoreect password Try again!!";
               $_SESSION['attemp'] += 1;
           }
                    
}

                
               }
       if($femai==0) {
         $eemai = "Incorrect E-mail Id";
      }else{
         $eemai = "";
       }
   }

   if($_SESSION['attemp'] == 3){
     echo  "<script>alert('attemp is over')</script>";
      header('Location:http://localhost:3000/home.php');
  }

    ?>

<body>
    <div class="container">
        <!-- <video autoplay muted loop><source src="imgs/bdvd.mp4" type="video/mp4" ></video> -->
        <div class="row">
			<div class="col-md-5 mx-auto">
			<div id="first">
				<div class="myform form ">
					 <div class="logo mb-3">
						 <div class="col-md-12 text-center">
							<h1>Login</h1>
						 </div>
					</div>
                   <form action="" method="post" name="login">
                           <div class="form-group">
                              <label for="exampleInputEmail1">Email address</label>
                              <input type="email" name="email"  class="form-control" id="email" aria-describedby="emailHelp" placeholder="Enter email" value="<?php if(isset($_COOKIE['email'])){echo $_COOKIE['email'];}else{echo "";} ?>">
                              <span><?php echo $eemai; ?></span><br><br>
                           </div>
                           <div class="form-group">
                              <label for="exampleInputEmail1">Password</label>
                              <input type="password" name="pw" id="pw"  class="form-control" aria-describedby="emailHelp" placeholder="Enter Password" value="<?php if(isset($_COOKIE['pw'])){echo $_COOKIE['pw'];}else{echo "";} ?>">
                              <span><?php echo $epw; ?></span><br><br>
                           </div>
                           <div class="form-group">
                           <input type="checkbox" name="remember"><label for="exampleInputEmail1" style="font-weight: bold;"> Remember me</label>
                           </div>
                           <div class="form-group">
                              <p class="text-center">Forgot Password? <a href="user_update_pw.php" >Click here</a></p>
                           </div>
                           <div class="col-md-12 text-center ">
                              <button type="submit" class=" btn btn-block mybtn btn-primary tx-tfm">Login</button>
                           </div>
                           <div class="col-md-12 ">
                              <div class="login-or">
                                 <hr class="hr-or">
                                 <span class="span-or"></span>
                              </div>
                           </div>
                           
                           <div class="form-group">
                              <p class="text-center">Don't have account? <a href="registration.php" id="signup">Sign up here</a></p>
                           </div>
                        </form>
                 
				</div>
			</div>
			
		</div>
      </div>   
         
</body>


<?php
?>