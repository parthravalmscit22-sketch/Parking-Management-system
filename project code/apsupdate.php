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
        $sql = "Update ps set block='$_POST[block]',slot_number='$_POST[sn]',vnumber='$_POST[vnumber]',status='$_POST[status]',adate='$_POST[adate]' where psid='$_GET[psid]'";
        $res = mysqli_query($con,$sql);
        header('Location:http://localhost:3000/admin_static.php');

    }
    ?>
</head>
<body>

    <form action="" method="post">
        <h1>UPDATE</h1>
        <table style="border-spacing: 0px 17px;">
         <tr>   
        
           <th> <label for="block">Block</label></th>
           <td> <input type="text" name="block" id="block" value="<?php echo $_GET['block']; ?>"></td>
        
        </tr>
        <tr>
        
            <th><label for="slot number">Slot Number</label></th>
            <td><input type="text" name="sn" id="sn" value="<?php echo $_GET['sn']; ?>"><td>
        
        </tr>

        <tr>
        
            <th><label for="vehicle number">Vehicle Number</label></th>
            <td><input type="text" name="vnumber" id="vnumber" value="<?php echo $_GET['vnumber']; ?>"></td>
        
        </tr>
        <tr>
        
            <th><label for="status">Status</label></th>
            <td><input type="text" name="status" id="status" value="<?php echo $_GET['status']; ?>"></td>
        
        </tr>
        <tr>
        
        <th><label for="allocation date">Allocation Date</label></th>
            <td><input type="text" name="adate" id="adate" value="<?php echo $_GET['adate']; ?>"></td>
        
        </tr>
        
        </table>
        <input type="submit" value="Update">
    </form>
    
</body>
</html>

<style>
    body{
        background-image: url("imgs/update1.png");
        background-size: cover;
        display: flex;
        justify-content: center;
    }

    form{
        background-color: white;
        border: 2px solid black;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 10px 10px 10px black;
    }
    th,td{
        text-align: left;
    }

    input{
        border-radius: 9px;
    }

    input[type="submit"]{
        width: 100%;
        background-color: blue;
        color: white;
        font-weight: bold;
        border-radius: 5px;
    }
    
    h1{
        text-align: center;
        font-family: 'Courier New', Courier, monospace;
        font-weight: bold;
        border-bottom: 2px black dashed;
    }

   
</style>