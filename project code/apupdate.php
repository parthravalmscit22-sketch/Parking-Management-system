<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    include("connection.php");
    session_start();

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $sql = "update pricing set vtype='$_POST[vt]',pph=$_POST[pph] where pid=$_GET[pr]";
        $res = mysqli_query($con,$sql);

        header('Location:http://localhost:3000/admin_static.php');
    }

    ?>
</head>
<body>

    <div class=".form">
        <form action="" method="post">
            <h1 style="text-align: center;">Update</h1>
            <div>Vehicle Type <br> <input type="text" name="vt" id="vt" value="<?php echo $_GET['vtype']; ?>"><br></div><br>
            <div>Price/Hour <br> <input type="text" name="pph" id="pph" value="<?php echo $_GET['pph']; ?>"><br></div><br>
            <div><input type="submit" value="Update"></div><br>
        </form>
    </div>
    
</body>
</html>

<style>
    body{
        justify-content: center;
        display: flex;
        height: 100vh;
        background-image: url("imgs/update.png");
        background-size: cover;
   }

   form{
    background-color: azure;
    border: 2px solid black;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 10px 10px 10px black;
   }

   input[type="submit"]{
    width:  100%;
    background-color: green;
    box-shadow: 3px 3px 3px black;
   }

   input{
    border-radius: 10px;
   }

   h1{
    text-align: center;
    border-bottom: 2px black dashed;
   }
</style>