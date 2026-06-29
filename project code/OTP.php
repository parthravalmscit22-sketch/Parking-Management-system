<?php
    include "connection.php";
    session_start();
    

    if(isset($_POST['confirm'])){
        if($_POST['otp'] == $_SESSION['otps']){
            $sql="update user set password='$_SESSION[pw]' where email='$_SESSION[email]'";
             $res=mysqli_query($con,$sql);
             header('Location:http://localhost:3000/login.php');
     
        }
    }

    if(isset($_POST['resend'])){
        header('Location:http://localhost:3000/otpsend.php');

    }
        ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <form action="" method="post">
        <h1>OTP</h1>
        Enter OTP <input type="text" name="otp" id="otp"> <br><br><br>
        <input type="submit" value="Confirm" name="confirm"> <input type="submit" value="Resend" name="resend">
    </form>
    </div>
</body>
</html>
<style>
    body{
        background-color: darkgray;
        justify-content: center;
        height: 100vh;
        display: flex;
    }

    form{
        border: 1px solid black;
        padding: 10px;
    }

    input[type="submit"]{
        width: 35%;
        margin: 12px;
    }

    h1{
       border-bottom: 2px dashed black;
       text-align: center;
       line-height: o.1em;
       margin: 20px 0;
    }

   
</style>