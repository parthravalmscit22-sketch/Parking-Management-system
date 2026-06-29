<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    session_start();
    include('connection.php');

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $show = $_POST['show'];
        
        if($show!="no"){
            $sql = "select * from $show";
        $res = mysqli_query($con,$sql);
        }else{
            echo "<script>alert('Plzzz select table first');</script>";
        }
        

    }

    

    ?>
    <div class="link">
        <a href="admin_solution.php">Complaints</a>
        <a href="admin_static.php" class="active">Table Data</a> 
        <a href="admin_notification.php">Notification</a>
        <a href="admin_transaction.php">Revenue</a>
    </div>
</head>

<body>
    <div>
        <form action="" method="post">
            <h1><label for="show">Choose which table data do you show?</label></h1>
            <div class="ctr">
            <select name="show" id="show">
                <option value="no">select data</option>
                <option value="user">User</option>
                <option value="pricing">Vehicle price</option>
                <option value="ps">Parking slot</option>
            </select>
            </div> 
            <div class="lft">
            <input type="submit" value="Show data"></div>
        </form>
    </div>
    
</body>
</html>

<style>
    tr:hover{
        background-color: black;
        color: white;
        font-weight: bold;
        box-shadow: 5px 5px 5px black;
    }
   .lft{
    justify-content: flex-end;
    display: flex;
   }

   input[type='submit']{
    background-color: green;
    padding: 5px;
    font-weight: bold;
    border-radius: 10px;
   }

   input[type='submit']:hover{
    box-shadow: 3px 3px 3px black;
   }
    .delete{
        background-color: red;
        color: black;
        font-weight: bold;
        text-decoration: none;
        padding: 3px;
        border-radius: 5px;
    }

    .delete:hover,.update:hover{
        box-shadow: 3px 3px 3px black;
            }
    td.link:hover{
        background-color: white;
    }

    .update{
        background-color: blue;
        color: black;
        font-weight: bold;
        text-decoration: none;
        padding: 3px;
        border-radius: 5px;
    }
   
   td,th{
    padding: 10px;
   }
   table{
    width: 100%;
   }
   h1,select{
    text-align: center;
    font-weight: bold;
    font-family: 'Courier New', Courier, monospace;
   }
   select{
    height: 30px;
    width: 30%;
    font-size: 20px;
   }

   .ctr{
    justify-content: center;
    display: flex;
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

<?php
$data;
 if($_SERVER['REQUEST_METHOD']=="POST"){
    echo "<table border='2'>";
    if($show == "user"){
       
           echo" <tr>
                <th>first name</th>
                <th>Last name</th>
                <th>Contact number</th>
                <th>E-mail</th>
                <th>Created At</th>
                <th>Delete data</th>
            </tr>";
            while ($data=mysqli_fetch_array($res)) {
                echo "<tr>
                    <td>$data[fn]</td>
                    <td>$data[ln]</td>
                    <td>$data[contact]</td>
                    <td>$data[email]</td>
                    <td>$data[created_at]</td>
                    <td  class='link'style='text-align: center;'><a href='audelete.php?uid=$data[uid]' class='delete'>Delete</a></td>
                </tr>";
            } 
       
    }elseif ($show=="pricing") {
       echo "<tr>
            <th>Vehicle type</th>
            <th>Price per hour</th>
            <th>Delete</th>
            <th>Update</th>
        </tr>";

        while ($data=mysqli_fetch_array($res)) {
           echo "<tr>
                <td>$data[vtype]</td>
                <td>$data[pph]</td>
                <td class='link'style='text-align: center;'><a href='audelete.php?pid=$data[pid]' class='delete'>Delete</a></td>
                <td class='link'style='text-align: center;'><a href='apupdate.php?pr=$data[pid]&vtype=$data[vtype]&pph=$data[pph]' class='update'>Update</a></td>
            </tr>";
        }
    }elseif($show=="ps"){
        echo "<tr>
            <th>Block</th>
            <th>slot Number</th>
            <th>Vehicle Number</th>
            <th>Status</th>
            <th>Allocation Date</th>
            <th>Delete</th>
            <th>Update</th>
        </tr>";

        while($data=mysqli_fetch_array($res)){
            echo "<tr>
                <td>$data[block]</td>
                <td>$data[slot_number]</td>
                <td>$data[vnumber]</td>
                <td>$data[status]</td>
                <td>$data[adate]</td>
                <td class='link'style='text-align: center;'><a href='audelete.php?psid=$data[psid]' class='delete'>Delete</a></td>
                <td class='link'style='text-align: center;'><a href='apsupdate.php?psid=$data[psid]&block=$data[block]&sn=$data[slot_number]&vnumber=$data[vnumber]&status=$data[status]&adate=$data[adate]' class='update'>Update</a></td>
            </tr>";
        }
    }
    echo "</table>";
    }

?>