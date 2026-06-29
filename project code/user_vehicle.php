<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="linkstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php
    session_start();
    include("connection.php");
    $entry=$exit=$duration="";
    $hours=$dd1=$dd2=$discount=$dcoupon=$cond=0;
    $eexit=$day="";
        if($_SERVER['REQUEST_METHOD']=="POST"){

            $entry = str_replace('T',' ',$_POST['et']);
            $exit = str_replace('T',' ',$_POST['ex']);
            $vt = $_POST['vt'];

            $date1 = new DateTime($entry);
            $date2 = new DateTime($exit);

            $dd = $date1;
            $duration = $date1->diff($date2);
            $hours = ($duration->days*24)+$duration->h+($duration->i/60);

            if($date1 > $date2){
                $eexit ="Exit Time is Not Less than Exit Time";
            }else{
                $eexit ="";
            }
            $day = $date1->format("l");
            $dd1 = $date1->format("Y-m-d");

            if($day == "Sunday"){
                $discount +=5;
            }

            $sql = "select * from discount where dcode='$_POST[dcode]'";
            $res = mysqli_query($con,$sql);
    
           while($data = mysqli_fetch_array($res)){
                $discount += $data['dper'];
           }   
           
           $sql = "select * from discount";
           $res = mysqli_query($con,$sql);

           while($data=mysqli_fetch_array($res)){
            if($dd1 == $data['ddate']){
                $discount += $data['dper'];
                $cond =1;
            }
           }

           if(!(empty($_POST['dcode'])) && $cond==1){
                $sql = "delete from discount where dcode='$_POST[dcode]'";
                $res = mysqli_query($con,$sql);
            }
            
            if(preg_match('/^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/',$_POST['vn']) && $date1 < $date2 && $_POST['vt']!='' ) {
                $_SESSION['vnumber']  =$_POST['vn'];
                $_SESSION['vt']       = $_POST['vt'];
                $_SESSION['entry']    = $entry;
                $_SESSION['exit']     = $exit;
                $_SESSION['duration'] = $hours;
                $_SESSION['discount']=$discount;

                if(isset($_POST['reserv'])){
                    header('Location:http://localhost:3000/user_reservation.php');
                }else{
                   header('Location:http://localhost:3000/user_payment.php');
                }
            }
        }
    ?>

    <script>
        function vpn(){
            var pn = document.getElementById("vn").value;

            if(pn === ""){
                document.getElementById("epn").textContent ="Number Plate Required";
            }
            else if(!(/^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/.test(pn))){
                document.getElementById("epn").textContent ="incorrect Plate Number";
            }else{
                document.getElementById("epn").textContent ="";
            }
        }

        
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

<nav>           
<div class="lk">
    <label class="pk"> Parking System</label>
        <ul class="link">   
        <li><a href="user_vehicle.php" class="active" target="show">book</a></li>
            <li> <a href="user_notification.php" target="show">notification</a> </li>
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
<body>
    <form action="" method="post">
        <h1>Book Vehicle</h1>
        plate Number :-<br> <input type="text" name="vn" id="vn" placeholder="XX00YY0000" oninput="vpn()"><br><span id="epn" class="err"></span><br>
        <select name="vt" id="">
            <option value="">Select vehicle type</option>
            <option value="two-wheeler">Two-wheeler</option>
            <option value="three-wheeler">Three-wheeler</option>
            <option value="four-wheeler">Four-wheeler</option>
            <option value="other">other</option>
        </select><br><br>
        Entry Time :- <br><input type="datetime-local" name="et" id="et"><br><br>
        Exit Time :- <br><input type="datetime-local" name="ex" id="ex"><br><span id="eex" class="err"><?php echo $eexit; ?></span><br>
        <input type="checkbox" name="rm" id="">REMEMBER ME <br><br>
        coupon code : <input type="text" id="dcode" name="dcode" placeholder="Enter the coupon code"/>
        <input type="submit" value="book" class="btn" id="book" name="book">
        <input type="submit" value="reservation" class="btn" id="reserv" name="reserv">
    </form>
    </nav>
</body>
</html>

<style>

    div{
        align-self: flex-start;
    }
    body{
        /* justify-content: center;
        align-items: center;
        display: flex;
        height: 100vh; */
        background-size: cover;
        background-image: url(imgs/car.jpg);
         display: flex;
        flex-direction: column;
        
    }

    form{
        background-color: rgba(10, 10, 10, 0.8);
        color: white;
        font-weight: bold;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 10px 10px 10px black;
        align-self: center;
        width: 20%;
        margin-left: 40%;
        margin-top: 10%;
        
    }

    .btn{
        width: 45%;
        margin: .5%;
    }

    .btn:hover{
        background-color: lightgray;
        font-weight: bold;
        font-style: italic;
    }

    .err{
        color: red;
        font-size: 15px;
        transition: 1s;
    }
    .err:hover{
        font-size: 20px;
        font-style: italic;
        font-weight: bold;
        text-shadow: 10px 10px 10px red;
    }

    h1{
        text-align: center;
        border-bottom: 2px white dashed;
    }

    img{
        height: 60px;
        width: 60px;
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