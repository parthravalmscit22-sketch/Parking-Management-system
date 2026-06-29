<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php
    session_start(); 
    include("connection.php");

    if(isset($_SESSION['img'])){
        $sql = "update user set fn='$_SESSION[first_name]',ln='$_SESSION[last_name]',email='$_SESSION[email]',contact='$_SESSION[contact]',imgs='$_SESSION[img]' where uid='$_SESSION[uid]'";
        $res = mysqli_query($con,$sql);
        header('Location:http://localhost:3000/user_vehicle.php');
    }
else{
    echo "not";
}
?>