<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
        include('connection.php');
        session_start();
        $eemai=$epw="";
        if($_SERVER['REQUEST_METHOD'] == "POST"){

        $email = $_POST['email'];
        $pw    = $_POST['pw'];

        $_SESSION['email'] = $email;
        $_SESSION['pw']   = $pw;

        if(!( $email=="" && $pw=="")){
            $sql="select *from user";
            $res=mysqli_query($con,$sql);

            while($data=mysqli_fetch_array($res)){
                if($data['email'] != $_POST['email']){
                    $eemai="E-mail id is not exist";
                    
                }else{
                    header('Location:http://localhost:3000/otpsend.php');
                }
            }
            exit();
        }
    }
    ?>
</head>
<body>
<form action="" method="post">
        <h1>Update Password</h1>
      <label for="E-mail">    E-mail:   <br></label> <input type="text" name="email" id="email" placeholder="Enter e-mail id" autofocus><span><?php echo $eemai; ?></span><br><br>
      <label for="Password">  Password: <br></label> <input type="password" name="pw" id="email" placeholder="Enter new Password"><span><?php echo $epw; ?></span><br><br>
      <!-- <label for="Captcha">   Captcha:  <br></label> <img src="captcha.php" alt=""> </img><br> <input type="text" name="captcha" id="" class="captcha" placeholder="Enter Captcha ">  <span></span><br><br> -->
        <input type="submit" value="submit" class="btn">
       
    </form>

</body>
</html>

<style>
    h1{
        margin-left: 15px;
        border-bottom: 4px solid white;
        font-size: 45px;
    }
    a{
        text-decoration: none;
        color: blue;
    }
    a:hover{
        color: red;
    }
    form{
        background-color: rgba(2, 2, 2, 0.8);
        padding: 30px;
        border-radius: 2%;
        box-shadow: 20px 20px 20px black;
        border: 3px solid black;
        
    }

    .btn{
        
        background-color: lightblue;
        font-weight: bold;
    }

    .btn:hover{
        font-weight: bold;
        font-style: italic;
    }


    input{
        transition: 0.5s;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    input:hover{
        padding: 2px;
        
    }

    label{
        color: azure;
    }
   
   body{
        background-color: paleturquoise;
        background-size: cover;
        display: flex;
        margin-left: 150px;
        align-items: center;
        height: 100vh;
    }
</style>