<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php     session_start(); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
      const profileIcon = document.getElementById('imgs');
      const profileMenu = document.getElementById('btns');

      profileIcon.addEventListener('click', function () {
        
        if (profileMenu.style.display === 'none' || profileMenu.style.display === '') {
          profileMenu.style.display = 'flex';
        } else {
          profileMenu.style.display = 'none';
        }
      });

      // Optional: Click outside to close menu
      document.addEventListener('click', function (event) {
        if (!profileIcon.contains(event.target) && !profileMenu.contains(event.target)) {
          profileMenu.style.display = 'none';
        }
      });
    });</script>
</head>
<body>
<div class="lk">
    <label >Parking System</label>
        <ul class="link">   
        <li><a href="user_vehicle.php" target="show">book</a></li>
            <li> <a href="user_notification.php" target="show">notification</a> </li>
            <li> <a href="user_complaint.php"  target="show">complaint</a></li>
            <li> <a href="user_transaction.php" class="active" target="show">Transcation</a></li>
            <li> <a href="user_history.php" target="show">history</a></li>
           <li class="img"><img id="imgs" src="/imgs/<?php if(empty($_SESSION['img'])){echo 'default.PNG';}else{ echo $_SESSION['img'];} ?>" alt="img"></li>

        </ul>
        <div class="dropdown" id="btns">
           <a href="login.php" class="icon"><i class="fas fa-sign-out-alt"></i> Log out</a>
           <a href="aupdate.php" class="icon"><i class="fa-edit"></i> Update</a>
         </div>
</div>


    <?php
    include('connection.php');

        $sql = "select *from transaction where uid='$_SESSION[uid]' order by tid desc";
        $res = mysqli_query($con,$sql);

        echo " <div><table border='2px' cellspaing='5px' cellpadding='5px' class='custom-table'>
        <tr>
           <th>Amount</th>
           <th>Payment type</th>
           <th>Date</th>
           <th>Status</th>
        </tr>";
        while($data=mysqli_fetch_array($res)){
            echo "<tr>
                    <td>$data[amount]</td>
                    <td>$data[ptype]</td>
                    <td>$data[pdate]</td>
                    <td>Success</td>
            </tr>";
        }
       echo " </table></div>";
    ?>
</body>
</html>

<style>
 div {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.custom-table {
  border-collapse: collapse;
  width: 80%;
  max-width: 800px;
  font-family: 'Segoe UI', sans-serif;
  font-size: 16px;
  text-align: left;
  background-color: #ffffff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.custom-table thead {
  background: linear-gradient(to right, #6a11cb, #2575fc);
  color: white;
}

.custom-table th,
.custom-table td {
  padding: 15px 20px;
  border-bottom: 1px solid #e0e0e0;
}

.custom-table tbody tr:hover {
  background-color: #f9f9f9;
  cursor: pointer;
}

.custom-table tbody tr:last-child td {
  border-bottom: none;
}


    img{
        height: 50px;
        width: 50px;
        border-radius: 50px;
        margin-top: 15px;
    }

    div {
  display: flex;
  justify-content: space-between; 
  align-items: center;
  padding: 10px 20px;
}


 
.link {
  list-style: none;
  display: flex;
  gap: 15px;
  margin: 0;
  padding: 0;
  align-items: center;
}



.link li.img img {
    width: 55px;
    height: 55px;
  border-radius: 50%;
  object-fit: cover;
  cursor: pointer;
}

.dropdown {
      position: absolute;
      top: 60px;
      right: 20px;
      background-color: #f9f9f9;
      border: 1px solid #ccc;
      display: none;
      flex-direction: column;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 10px;
      z-index: 100;
    }

    .dropdown a {
      background: none;
      border: none;
      padding: 8px;
      cursor: pointer;
      text-align: left;
      width: 100%;
    }

    .dropdown a:hover {
      background-color: #eee;
    }    

</style>