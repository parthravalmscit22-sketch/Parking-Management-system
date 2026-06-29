<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("connection.php"); 

    $month=$daily=0.00;
    $valid=0;
    $svalid="";
    if(isset($_POST['revenue']) && $_POST['sdate'] >= $_POST['edate']){
        $valid=1;
        $svalid="Start date is must less than equal to End Date";
    }else{
        $svalid="";
    }
    if(isset($_POST['revenue']) && $valid==0){

        $sql = "select *from user,transaction where user.uid=transaction.uid and pdate>='$_POST[sdate]' and pdate<='$_POST[edate]'";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
            $month = $month+$data['amount'];
        }

    }
    if(isset($_POST['drevenue'])){
        $sql = "select *from user,transaction where user.uid=transaction.uid and pdate='$_POST[odate]'";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
            $daily = $daily+$data['amount'];
        }
    }
    ?>
    <div class="link">
        <a href="admin_solution.php" >Complaints</a>
        <a href="admin_static.php" >Table Data</a> 
        <a href="admin_notification.php">Notification</a>
        <a href="admin_transaction.php" class="active">Revenue</a>
    </div>
</head>
<body>
    <h2>Parking System - Revenue Report</h2>
    <div>
        <form action="" method="post" class="form-section">
        <label>Start Date:</label>
            <input type="date" name="sdate" id="sdate" required>

            <label>End Date:</label>
            <input type="date" name="edate" id="edate" required><span class="err"><?php echo $svalid; ?></span>

            <input type="submit" value="Calculate Monthly Revenue" id="revenue" name="revenue">
        </form>
    </div>
    <div class="form-section">
        <form method="post">
            <label>Select One Day:</label>
            <input type="date" name="odate" required>

            <input type="submit" name="drevenue" value="Calculate Daily Income">
        </form>
    </div>
    <div class="form-section">
        
        <form action="" method="post">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Discount</th>
                    <th>Amount</th>
                    <th>Payment type</th>
                    <th>Payment Date</th>
                </tr>
                <?php
                    
                    $sql = "select *from user,transaction where user.uid=transaction.uid";
                    if(isset($_POST['revenue']) && $valid==0){
                        echo "<div class='total'><strong>Total Revenue between $_POST[sdate] and $_POST[edate]:</strong> ₹".$month."</div>";
                        $sql = "select *from user,transaction where user.uid=transaction.uid and pdate>='$_POST[sdate]' and pdate<='$_POST[edate]'";
                    }
                    if(isset($_POST['drevenue'])){
                        echo "<div class='total'><strong>Total Daily Revenue:</strong> ₹".$daily."</div>";
                        $sql = "select *from user,transaction where user.uid=transaction.uid and pdate='$_POST[odate]'";
                    }

                    $res = mysqli_query($con,$sql);
                    while($data=mysqli_fetch_array($res)){
                       echo "<tr>
                            <td>$data[fn] $data[ln]</td>
                            <td>$data[discount]</td>
                            <td>$data[amount]</td>
                            <td>$data[ptype]</td>
                            <td>$data[pdate]</td>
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
            background-color: #f2f4f7;
            padding: 30px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-section {
            background: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input[type="date"], input[type="submit"] {
            padding: 10px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .total {
            text-align: center;
            font-size: 18px;
            color: #007bff;
            margin-top: 10px;
        }

        .err{
            color: red;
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
