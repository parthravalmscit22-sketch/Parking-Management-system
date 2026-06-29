
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Block to Slot</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <?php
    session_start();
    include("connection.php");

    
    $res=true;
    
        if($_SERVER['REQUEST_METHOD']== "GET" && isset($_GET['block'])){
            $flag=1;

            $sql = "SELECT * FROM ps WHERE block='$_GET[block]' and slot_number='$_GET[slot]' and status='available'";
            $res = mysqli_query($con,$sql);
            while($data=mysqli_fetch_array($res)){
                $flag=0;
            }
            echo $flag;
            if($flag == 0){
                $_SESSION['reserve_block'] =$_GET['block'];
                $_SESSION['reserve_slot'] = $_GET['slot'];
                echo "<script>confirm('You selected Block: $_GET[block] and Slot: $_GET[slot]. Already Occupied');</script>"; 
                header('Location:http://localhost:3000/user_payment.php');
            }else{
               echo "<script>confirm('You selected Block: $_GET[block] and Slot: $_GET[slot]. Already Occupied');</script>"; 
            }
            
        }
    ?>
</head>
<body>

<h2>Select Block and Slot</h2>
<div class="container bg-white shadow p-4 rounded">
<form method="get">
    <label for="block">Block:</label>
    <select name="block" id="block" class="form-select" class="d-grid mt-3">
        <option value="">Select Block</option>
        <?php
        $sql = "SELECT DISTINCT block FROM ps";
        $res = mysqli_query($con,$sql);
        while ($data=mysqli_fetch_array($res)) {
            echo "<option value='$data[block]'>$data[block]</option>";
        }
        ?>
    </select>


    <label for="slot" class="form-label">Slot:</label>
    <select name="slot" id="slot" class="form-select" class="d-grid mt-3">
             <option value="">Select Slot</option>
    </select><?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['block'])) {
    $block = $_POST['block'];
    $sql = "select * from ps where block='$block'";
    $res = mysqli_query($con,$sql);
    
    echo "<option value=''>Select Slot</option>";
    while($data=mysqli_fetch_array($res)){
        echo "<option value='$data[slot_number]'>$data[slot_number]</option>";
    }
    echo "</select>";

    exit;
}
?>
        <div class="d-grid mt-3">
            <input type="submit" value="Submit" class="btn btn-primary">
        </div>
    </form>
</div>

<script>
    $('#block').on('change', function () {
        let blockVal = $(this).val();
        if (blockVal) {
            $.ajax({
                type: 'POST',
                url: '', 
                data: { block: blockVal },
                success: function (response) {
                    $('#slot').html(response);
                }
            });
        } else {
            $('#slot').html('<option value="">Select Slot</option>');
        }
    });
</script>

</body>
</html>

<style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 80px;
            max-width: 500px;
        }
        .form-select {
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 30px;
            text-align: center;
            color: #0d6efd;
        }
    </style>
