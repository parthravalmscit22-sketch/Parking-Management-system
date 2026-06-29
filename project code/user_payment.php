<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php
    session_start();

        include('connection.php');

        $pph=$amount=$total=0;

        $sql = "select pph from pricing where vtype='$_SESSION[vt]'";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
           
            $_SESSION['pph'] = $data['pph'];

        }

       

        $total = $_SESSION['pph']*$_SESSION['duration'];
        $amount = $total-($total*$_SESSION['discount'])/100;
        

        $_SESSION['amount'] = $amount;
            if($_SERVER['REQUEST_METHOD']=="POST"){
            if($_POST['pm']!=""){
                $_SESSION['pm'] = $_POST['pm'];
                header('Location:http://localhost:3000/user_vehicle_insert.php');
            }else{
                echo "<script>alert('select payment method first'):</script>";
            }
        }

    ?>

</head>
<body>
    <form action="" method="post">
        <h1>Payment</h1>
        Total amount : <span><?php echo $amount;  ?></span><br><br>
        Discount : <span><?php echo $_SESSION['discount'] ?></span> <br><br>
        <select name="pm" id="pm" onchange="ttype()">
            <option value="">select payment method</option>
            <option value="cash">Cash</option>
            <option value="card">Card</option>
            <option value="online">Online</option> 
        </select><br><br>
       <input type="submit" value="Payment">
    </form>
</body>
</html>

<style>
    body{
        align-items: center;
        justify-content: center;
        display: flex;
        height: 100vh;
        background-size: cover;
        background-image: url(imgs/payment.jpeg);
    }

    form{
        background-color: rgba(20, 20, 20, .8);
        padding: 20px;
        border-radius: 10px;
        border: 3px solid black;
        color: aliceblue;
    }

    h1{
        font-style: italic;
        border-bottom: 2px white dashed;
        align-items: center;
        justify-content: center;
        display: flex;
    }

    span{
        font-style: italic;
        font-weight: bold;
        font-size: 20px;
    }
</style>