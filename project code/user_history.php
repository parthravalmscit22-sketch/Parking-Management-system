<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php session_start();?>
 <script>
    document.addEventListener('DOMContentLoaded', function () {
      const profileIcon = document.getElementById('imgs');
      const profileMenu = document.getElementById('btns');

      profileIcon.addEventListener('click', function () {
        // Toggle visibility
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
    });
 </script>
</head>
<body>
<div class="lk">
    <label >Parking System</label>
        <ul class="link">   
        <li><a href="user_vehicle.php" target="show">book</a></li>
            <li> <a href="user_notification.php" target="show">notification</a> </li>
            <li> <a href="user_complaint.php" target="show">complaint</a></li>
            <li> <a href="user_transaction.php" target="show">Transcation</a></li>
            <li> <a href="user_history.php" class="active" target="show">history</a></li>
            <li id="img" class="img"><img id="imgs" src="/imgs/<?php if(empty($_SESSION['img'])){echo 'default.PNG';}else{ echo $_SESSION['img'];} ?>" alt="img"></li>

        </ul>
        <div class="dropdown" id="btns">
           <a href="login.php" class="icon"><i class="fas fa-sign-out-alt"></i> Log out</a>
           <a href="aupdate.php" class="icon"><i class="fa-edit"></i> Update</a>
         </div>
</div>


    <?php
    include('connection.php');

    $sql = "select * from notification where uid='$_SESSION[uid]' and nmessage='login' order by nid desc";
     $res = mysqli_query($con,$sql);

     while($data=mysqli_fetch_array($res)){
        echo "<h2>Your account logged in at $data[ndate]</h2>";
     }

    $vnumber = [];
    $i=$j=0;
     $sql = "select distinct vnumber from vehicle where uid='$_SESSION[uid]'";
     $res = mysqli_query($con,$sql);
    
     while($data=mysqli_fetch_array($res)){
        $vnumber[$i]=$data['vnumber'];
        $i++;
     }
     
     while($i > $j){
        echo "<table style='color: black;'><tr><th>$vnumber[$j]</th></tr></table>";

        $sql = "select *from ps where vnumber='$vnumber[$j]'";
        $res = mysqli_query($con,$sql);
        
        echo "<table border='2px' cellspaing='5px' cellpadding='5px'>
        <tr>
            <th>Block</th>
            <th>Slot Number</th>
            <th>adate</th>
        </tr>";

        while($data=mysqli_fetch_array($res)){
            echo "<tr>
                <td>$data[block]</td>
                <td>$data[slot_number]</td>
                <td>$data[adate]</td>
            </tr>";
        }
        $j++;
     }

     echo "</table>";
    ?>
</body>
</html>

<style>
    
    body{
        background-image: url("imgs/history.png");
        background-size: cover;
        height: 100vh;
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