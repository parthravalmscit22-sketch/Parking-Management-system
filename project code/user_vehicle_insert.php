<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
        include('connection.php');
        session_start();

        if(isset($_SESSION['vt'])){
            
            
            $sql = "Insert into vehicle(uid,vnumber,type,created_at) values('$_SESSION[uid]','$_SESSION[vnumber]','$_SESSION[vt]',NOW())";
            $res = mysqli_query($con,$sql);

            header('Location:http://localhost:3000/user_entry_exit_slot_insert.php');
            
        }
    ?>
</head>
<body>
    
</body>
</html>