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
            <li> <a href="home.php" >HOME</a> </li>
            <li> <a href="feature.php">Features</a></li>
            <li> <a href="price.php" class="active">Pricing</a></li>
            <li> 
                <select name="" id="rl" class="opt" onchange="navigate()">
                <option value="">Drop</option>
                <option value="registration.php"> Registration </option>
                <option value="login.php"> Login  </option>
            </select></li>
        </ul>
    </div>

    <table border="2px" cellspaing="5px" cellpadding="5px">
        <tr>
            <th>Pricing Plan</th>
            <th>Hourly</th>
            <th>Daily Rate</th>
            <th>weekly</th>
            <th>Monthly</th>
            <th>Any discount</th>
        </tr>

        <tr>
            <td>Card</td>
            <td>$1.75</td>
            <td>$20.00</td>
            <td>$100.00</td>
            <td>$300.00</td>
            <td>N/A</td>
        </tr>

        <tr>
            <td>Online</td>
            <td>$1.50</td>
            <td>$15.00</td>
            <td>$50.00</td>
            <td>$250.0</td>
            <td>N/A</td>
        </tr>

        <tr>
            <td>Paas</td>
            <td>N/A</td>
            <td>N/A</td>
            <td>N/A</td>
            <td>$200</td>
            <td>6 Months $1000</td>
        </tr>

        <tr>
            <td>New User</td>
            <td>$01</td>
            <td>$10</td>
            <td>$30</td>
            <td>$150</td>
            <td>Allowed 1st Month</td>
        </tr>

        <tr>
            <td>Cash</td>
            <td>$02</td>
            <td>$25</td>
            <td>$170</td>
            <td>$600</td>
            <td>Pay 15days Park 30days</td>
        </tr>

        <tr>
            <td>Bouncher</td>
            <td>N/A</td>
            <td>2%-5% off</td>
            <td>5%-10% off</td>
            <td>20%-25% off</td>
            <td>offer as per bouncher</td>
        </tr>

    </table>

    <h1>Other offers</h1>
    <h2><span></span> Peak/off-peak Pricing</h2>
    <p>Implement variable pricing based on demand</p><br><br>

    <h2><span></span> Event-based Pricing</h2>
    <p>Adjust rates for special events or high-demands periods</p><br><br>

    <h2><span></span> Loyalty Programs</h2>
    <p>Offers reward or discount to frequent customer</p><br><br>


</body>
</html>

<!-- <style>
    body{
        background-color: lightblue;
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
    table{
        margin-top: 5%;
        margin-left: 7%;
    
    }

    td,th{
        padding: 7px;
    }
    th{
        background-color: wheat;
    }


    tr{
        text-align: center;
        background-color: beige;
    }

    tr:hover{
        box-shadow: 20px 20px 20px black;
       background-color: black;
       color: white;
    }

    h1{
        margin-top: 2%;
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
    background-color: #002e6e; 

}

span{
    width: 10px; 
    height: 10px; 
    background: rgb(20, 20, 20); 
    transform: rotate(45deg); 
    display: inline-block;
}
</style>

