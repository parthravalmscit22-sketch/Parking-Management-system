<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    session_start();
    include("connection.php");

    $sql = "select TIME(entry_time) As login from entery where vid='$_SESSION[vid] order by vid desc limit 1'";
    $res = mysqli_query($con,$sql);
   
    while($data = mysqli_fetch_array($res)){
       $et = $data['login'];
    }
   
    $sql = "select TIME(exit_time) As login from entery where vid='$_SESSION[vid] order by vid desc limit 1'";
    $res = mysqli_query($con,$sql);
   
    while($data = mysqli_fetch_array($res)){
       $ext = $data['login'];
    }
   date_default_timezone_set('Asia/kolkata');
   $cd = date("y-m-d");
   
   ?>

</head>
<body>
    <div class="design">
        <div>
            <table style="border-spacing: 5px;border:none;" >
                 <h1> PARKING<br>PAYMENT</h1>
    
                <div>
                    <tr> 
                        <th>Date</th> 
                        <td><?php echo $cd; ?></td> 
                    </tr>
                 </div>
                                        
                    <div>
                        <tr>
                            <th>Location</th> 
                            <td>Opposit VR Mall</td>
                        </tr>
                    </div>
                    
                    <div>
                        <tr>
                            <th>VEHICLE</th> 
                            <td><?php echo $_SESSION['vnumber']; ?></td>
                        </tr>
                    </div>
                    

                    <div>
                    
                    <tr >
                            <th class='b'>SLOT NUMBER</th>  
                            <td class='b'><?php if(isset($_SESSION['reserve_block'])){ echo $_SESSION['reserve_block'].$_SESSION['reserve_slot']; } else{ echo $_SESSION['block'].$_SESSION['sn']; } ?></td> 
                         </tr>
                    </div>

                    <div>
                    <tr>
                            <th style='font-size: 18px;'>Entry time</th>
                            <td><?php echo $et; ?></td>
                        </tr>
                    </div>

                    <div>
                        <tr>
                            <th style='font-size: 18px;'>Exit time</th>
                            <td><?php echo $ext; ?></td>
                        </tr>
                    </div>

                    <div>
                        <tr>
                            <th style='font-size: 18px;' class='b'>Duration</th>
                            <td class='b'><?php echo $_SESSION['duration']."hour"; ?></td>
                        </tr>
                    </div>

                    <div>
                        <tr>
                            <th style='font-size: 18px;' class='b'>Discount</th>
                            <td class='b'><?php echo $_SESSION['discount']."%"; ?></td>
                        </tr>
                    </div>

                    <div>
                        <th style="font-size: 22px;">Total</th>
                        <td><?php echo $_SESSION['amount']; ?></td>
                    </div>

                    <div>
                        <tr>
                            <th>PAYMENT METHOD</th>
                            <td><?php echo $_SESSION['pm']; ?></td>
                        </tr>
                    </div>
                </div>            
            </table>
            <div style="text-align: center;">
                <h3>THANK YOU!</h3>
            </div>
        </div>
    </div>
</body>
</html>

<style>
    h1{
        border-bottom: 3px black solid;
        text-align: center;
        justify-content: center;
        align-items: center;
        display: flex;
    }

    body{
       background-color: #e0e0e0;
       display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: 'Courier New', Courier, monospace;

    }
    th{
        text-align: left;
    }

    td{
        text-align: right;
        font-weight: bold;
    }

    .b{
        border-bottom: 2px dashed black;
    }
    
    .design{
        background-color: aliceblue;
        box-shadow: 5px 5px 5px black;
        padding: 20px;
    }

</style>

