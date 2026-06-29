<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <script>
         function navigate(){
        var page = document.getElementById("rl").value;
        window.location.href = page;
    }
    </script>
    <?php
        session_start();
        $_SESSION['attemp'] = -1;
    ?>
    

</head>
<body>
    

<div class="lk">
    <label >Parking System</label>
        <ul class="link">   
            <li> <a href="home.php">HOME</a> </li>
            <li> <a href="feature.php" class="active">Features</a></li>
            <li> <a href="price.php">Pricing</a></li>
            <li> 
                <select name="" id="rl" class="opt" onchange="navigate()">
                <option value="">Drop</option>
                <option value="registration.php"> Registration </option>
                <option value="login.php"> Login  </option>
            </select></li>
        </ul>
</div>
<ul class="feature">
    <h1><span></span> Real-Time parking Avalibility</h1>
    <p>  View available parking slots instantly with real-time update</p><br><br>
    
    <h1><span></span> Online booking and Reservation</h1> 
    <p> Reserve your parking space in advance for a hassle-free experience</p><br><br>

    <h1><span></span> Secure Payments</h1>
    <p>Multiple payment option , including cards, UPI and wallets, with instant confirmation</p> <br><br>

    <h1><span></span> Dynamic pricing</h1>
    <p>Flexible pricing based on duration, peak hours, and location</p> <br><br>

    <h1><span></span> User-Friendly</h1>
    <p>Manage bookings, payment history and vehicle details in one place</p> <br><br>

    <h1> <span></span>Vehicle Access cotrol</h1>
    <p>Use QR codes or licence plate recognition for seamless enty and exit</p> <br><br>

    <h1><span></span> Search and Filter options</h1>
    <p>Find parking by location, price, slot type or amenities like EV charging</p> <br><br>

    <h1><span></span> Reviews and Feedback</h1>
    <p>Share your experience and help improve services</p> <br><br>
</ul>


    
</body>
</html>

<!-- <style>
    body{
        background-color: cadetblue;
    }

    img{
   float: right;
   margin-top: 50px;
   margin-right: 30px;
   max-width: 1000px;
   height: auto;
   transition: 1s;
   border-radius: 10px;
   height: auto;
    width: 40%;

    }

    ul{
        list-style-type: circle;
    }

    p{
        font-size: 20px;
        transition: 0.5s;
        margin-left: 10px;
    }
    p:hover{
        font-size: 25px;
        font-style: italic;
        text-shadow: 10px 10px 10px black;
    }
</style> -->

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 30px;
        color: #333;
    }

    img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto 30px auto;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 40px;
        background-color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #004aad;
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    h1 {
        color: #004aad;
        margin-bottom: 20px;
    }

    h2 {
        color: #1a1a1a;
        font-size: 20px;
        margin-top: 20px;
    }

    p {
        font-size: 16px;
        margin-left: 20px;
        color: #555;
    }
    span{
        width: 18px; 
        height: 18px; 
        background-color: blue; 
        transform: rotate(45deg);
        display: inline-block;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        table, th, td {
            font-size: 14px;
        }

        h1 {
            font-size: 24px;
        }
    }

    .lk{
        background-color: #004aad;
    }

    .link li a:hover,
.link li a.active {
    background-color: #002e6e; /* Darker blue on hover/active */
}

.opt:hover {
    background-color: #e0e0e0;
}

.link li a {
    text-decoration: none;
    color: white;
    font-weight: 500;
    padding: 8px 12px;
    transition: background-color 0.3s ease;
    border-radius: 6px;
}

.link {
    list-style: none;
    display: flex;
    gap: 20px;
    align-items: center;
    margin: 0;
    padding: 0;
}

.link li a {
    text-decoration: none;
    color: white;
    font-weight: 500;
    padding: 8px 12px;
    transition: background-color 0.3s ease;
    border-radius: 6px;
}
</style>
