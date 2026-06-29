<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include("connection.php"); 


        if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['msg'])) {
            
            $sql = "update complaint set solution='$_POST[solution]' where uid='$_POST[uid]' and cmessage='$_POST[msg]' ";
            mysqli_query($con,$sql);
            
        }
    ?>
    <div class="link">
        <a href="admin_solution.php" class="active">Complaints</a>
        <a href="admin_static.php" >Table Data</a> 
        <a href="admin_notification.php">Notification</a>
        <a href="admin_transaction.php">Revenue</a>
    </div>
</head>
<body>
    <div class="container table-container">
    
        <h2 class="text-center mb-4">Complaint Management</h2>
            <table border="2" class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Complaint Message</th>
                        <th>Solution</th>
                        <th>Submit</th>
                    </tr>
                </thead>
                
                    <?php
                        $sql = "select * from user,complaint where user.uid=complaint.uid order by cid desc";
                        $res = mysqli_query($con,$sql);

                        while($data=mysqli_fetch_array($res)){
                            echo "<form action='' method='post'><tr>
                            <td>$data[fn] $data[ln]</td>
                                <td>$data[cmessage]</td>
                                <td><input type='text' name='solution' class='form-control' id='solution' value='$data[solution]'></td>
                                <input type='text' id='uid' name='uid' value='$data[uid]' class='hidden'>
                                <input type='text' id='msg' name='msg' value='$data[cmessage]' class='hidden'>
                                <td><input type='submit' class='btn btn-primary' value='Solution'></td>
                                </tr>
                                </form>";
                        }
                    ?>
                
            </table>
        
    </div>
</body>
</html>

<style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .table-container {
            margin: auto;
            max-width: 90%;
        }
        .form-control {
            width: 100%;
        }
        .hidden{
            display: none;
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