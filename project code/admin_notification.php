<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
        include("connection.php");
        session_start();

        
        if(isset($_POST['send'])){
            $sql="insert into notification(uid,nmessage,ndate) values('$_POST[uid]','$_POST[msg]',current_date)";
            $res = mysqli_query($con,$sql);
            echo "<script>alert('Message has been sent');</script>";
        }
       
       
    ?>
    <div class="link">
        <a href="admin_solution.php" >Complaints</a>
        <a href="admin_static.php" >Table Data</a> 
        <a href="admin_notification.php" class="active">Notification</a>
        <a href="admin_transaction.php">Revenue</a>
    </div>
</head>
<body>
    <div class="containet">
    <h2>Search User by UID</h2>
        <form action="" method="post">
            <input type="text" name="uid" id="uid" placeholder="Enter User Id">
            <input type="submit" value="Search" id="search" name="search">
    </form>
    </div>
    <div>
        <form action="" method="post">
            <table border="2">
                <tr>
                    <th>User Id</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Message</th>
                    <th>Operation</th>
                 </tr>
                 
                    <?php
                        $sql = "select *from user";
                        if(isset($_POST['search'])){
                             $sql = "select *from user where uid='$_POST[uid]'";
                         }
                         $res = mysqli_query($con,$sql);
                        while($data=mysqli_fetch_array($res)){

                           echo "<tr>
                                <td>$data[uid]</td>
                                <td>$data[fn] $data[ln]</td>
                                <td>$data[contact]</td>
                                <td><input type='text' name='msg' id='msg'></td>
                                <td><input type='submit' value='Send' id='send' name='send'></td>
                                <input type='text' id='uid' name='uid' value='$data[uid]' style='display:none;'>
                            </tr>";
                        }
                    ?>
                 
            </table>
        </form>
    </div>
</body>
</html>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 40px;
    }

    .container {
        width: 90%;
        max-width: 800px;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin: auto;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }

    form {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    input[type="text"] {
        padding: 8px 12px;
        border-radius: 5px;
        border: 1px solid #ccc;
        width: 250px;
        margin-right: 10px;
    }

        input[type="submit"] {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

    th {
        background-color: #007bff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    a{
        text-decoration: none; 
        padding: 10px 20px; 
        background-color: #4CAF50; 
        color: white;
        border-radius: 8px; 
        font-family: Arial, sans-serif; 
        transition: background-color 0.3s;
    }

    a.active{
        background-color: #45A049;
    }

    div.link{
        background-color: grey;
        display: flex; 
        gap: 15px; 
        border-radius: 5px;
        justify-content: flex-end;
        padding: 10px;            
    }    

</style>
