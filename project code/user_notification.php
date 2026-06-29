<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php
    include('connection.php');
    session_start();
    ?>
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
            <li> <a href="user_notification.php" class="active" target="show">notification</a> </li>
            <li> <a href="user_complaint.php"  target="show">complaint</a></li>
            <li> <a href="user_transaction.php" target="show">Transcation</a></li>
            <li> <a href="user_history.php" target="show">history</a></li>
            <li class="img"><img id="imgs" src="/imgs/<?php if(empty($_SESSION['img'])){echo 'default.PNG';}else{ echo $_SESSION['img'];} ?>" alt="img"></li>
            
        </ul>
        <div class="dropdown" id="btns">
           <a href="login.php" class="icon"><i class="fas fa-sign-out-alt"></i> Log out</a>
           <a href="aupdate.php" class="icon"><i class="fa-edit"></i> Update</a>
         </div>
</div>


<h1>Recent payment</h1>
    <?php
        $sql = "select *from transaction  where uid ='$_SESSION[uid]' order by tid desc limit 1 ";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
            echo "<h4>Your payment $data[amount] at $data[pdate] received successfully</h4>";
        }
    ?>

    <br><br>

    <?php
    $vid = [];
    $i=$j=0;
        $sql = "select distinct vid from vehicle where uid='$_SESSION[uid]'";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
           $vid[$i] = $data['vid'];
           $i++;
       }

       if($i>$j){
            $sql = "select distinct vid from entery where exit_time=NOW() and $vid[$j]";
            $res = mysqli_query($con,$sql);

            while($data=mysqli_fetch_array($res)){
                $sql = "insert into notification(uid,nmessage,status,ndate) values('$_SESSION[uid]','parking','plimit','$data[exit_time]')";
                $res = mysqli_query($con,$sql);
            }
            $j++;

         }

        $sql = "select *from notification where uid='$_SESSION[uid]' and nmessage='parking'";
        $res = mysqli_query($con,$sql);

        while($data=mysqli_fetch_array($res)){
           echo "<h4>Time has been across $data[ndate] Avoid panalties</h4>";
        }

    ?>

    <br><br>

    <h1>solution</h1>
    <table border="2px" cellspaing="5px" cellpadding="5px">
        <tr>
            <th>Complaints</th>
            <th>solution</th>
        </tr>
       
    <?php  
            $sql = "select *from complaint  where uid='$_SESSION[uid]' order by cid desc";
            $res = mysqli_query($con,$sql);

            while($data=mysqli_fetch_array($res)){
                echo " <tr>
                            <td>$data[cmessage]</td>
                            <td>$data[solution]</td>
                         </tr>";
            }

    ?>
    </table>
    
</body>
</html>

<style>
    h1{
        color: black;
        font-style: italic;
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