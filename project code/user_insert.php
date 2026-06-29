<?php
    session_start();
    include('connection.php');

    if(isset($_SESSION['last_name']) && isset($_SESSION['first_name']) ){

        $ln = $_SESSION['last_name'];
        $fn = $_SESSION['first_name'];
        $contact = $_SESSION['contact'];
        $email = $_SESSION['email'];
        $pw = $_SESSION['password'];
        
        $sql = "select email from user";
        $res = mysqli_query($con,$sql);
        while($data = mysqli_fetch_array($res)){
            if($email != $data['email']){
                $sql="insert into user(imgs,fn,ln,contact,email,password,created_at,update_at) values('$_SESSION[img]','$fn','$ln','$contact','$email','$pw',NOW(),NOW())";
                $res = mysqli_query($con,$sql);
                header('Location:http://localhost:3000/login.php');

                exit();
                
            }else{
               echo "<h1>Already register with $email id</h1>";
            }
        }
       
    }else{
        echo "not";
    }
?>  