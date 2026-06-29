<?php
        session_start();
        $_SESSION['attemp'] = -1;
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <link rel="stylesheet" href="rl.css">
    
    <script>
         function navigate(){
        var page = document.getElementById("rl").value;
        window.location.href = page;
    }
    </script>
    
</head>
<body>
    <div class="lk">
    <label >Parking System</label>
        <ul class="link">   
            <li> <a href="home.php" class="active">HOME</a> </li>
            <li> <a href="feature.php" >Features</a></li>
            <li> <a href="price.php" >Pricing</a></li>
            <li> 
                <select name="" id="rl" class="opt" onchange="navigate()">
                <option value="">Drop</option>
                <option value="registration.php"> Registration </option>
                <option value="login.php"> Login  </option>
            </select></li>
        </ul>
    </div>
    <!-- <img src="imgs\1.jpeg"  > </img> -->
 
    <section class="hero">
    <h2>Efficient Parking Management</h2>
    <p>Monitor, manage, and optimize your parking spaces in real-time with ParkSmart.</p>
    <a href="registration.php">Get Started</a>
  </section>

  
  <section class="features" id="features">
    <h3>Features</h3>
    <div class="feature-grid">
      <div class="feature">
        <img src="https://img.icons8.com/ios-filled/50/monitor.png" alt="Monitoring Icon" />
        <h4>Real-Time Monitoring</h4>
        <p>Track parking occupancy instantly.</p>
      </div>
      <div class="feature">
        <img src="https://img.icons8.com/ios-filled/50/document.png" alt="Management Icon" />
        <h4>Automated Management</h4>
        <p>Simplify operations with automation.</p>
      </div>
      <div class="feature">
        <img src="https://img.icons8.com/ios-filled/50/combo-chart.png" alt="Analytics Icon" />
        <h4>Detailed Analytics</h4>
        <p>Gain insights with comprehensive reports.</p>
      </div>
    </div>
  </section>
             
</body>
</html>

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
</style>
