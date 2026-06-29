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
        if($_SERVER['REQUEST_METHOD']=="POST"){
            if($_POST['complaint']!=""){
                $sql = "insert into complaint(uid,cmessage,solution,status) values('4','$_POST[complaint]','NULL','pending')";
                $res = mysqli_query($con,$sql);
               echo "<script>alert('Your message sent to Admin');</script>";
            }
        }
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
            <li> <a href="user_notification.php" target="show">notification</a> </li>
            <li> <a href="user_complaint.php" class="active" target="show">complaint</a></li>
            <li> <a href="user_transaction.php" target="show">Transcation</a></li>
            <li> <a href="user_history.php" target="show">history</a></li>
            <li class="img"> <img id="imgs" src="/imgs/<?php if(empty($_SESSION['img'])){echo 'default.PNG';}else{ echo $_SESSION['img'];} ?>" alt="img"></li>

        </ul>
        <div class="dropdown" id="btns">
           <a href="login.php" class="icon"><i class="fas fa-sign-out-alt"></i> Log out</a>
           <a href="aupdate.php" class="icon"><i class="fa-edit"></i> Update</a>
         </div>
</div>


    <form action="" method="post">
        <h1>Complaint</h1>
        <span>Write complaint here:- </span><br> <input type="text" name="complaint" id=""> <br> <span name="cerr"></span><br> 
        <input type="submit" value="Submit Complaint" class="btn" style="width: 90%;border-radius:8px;">
    </form>
</body>
</html>

<style>
    body{
        /* align-items: center;
        justify-content: center;
        height: 100vh;
        display: flex; */
        display: flex;
        flex-direction: column;
        background-size: cover;
        background-image: url(imgs/complaint.png);
    }

    form{
        padding: 10px;
        background-color:rgba(0, 0, 0, 0.8) ;
        box-shadow:15px 15px 15px black ;
        color: white;
        width: 20%;
        margin-left: 40%;
        margin-top: 10%;
        
    }
    span{
        margin: 3px;
    }

    .btn{
        width: 70%;      
        margin: 20px; 
    }

    .btn:hover{
        background-color: blue;
        color: white;
        font-weight: bold;
    }
    h1{
        color: white;
        border-bottom: 2px dashed white;
        text-align: center;
        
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