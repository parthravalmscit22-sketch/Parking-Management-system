<?php
include('connection.php');
    if(isset($_GET['uid'])){
        

        $sql = "delete from user where uid='$_GET[uid]'";
        mysqli_query($con,$sql);

        echo "<script>alert('data was deleted');</script>";

        

    }elseif(isset($_GET['pid'])){
        $sql = "delete from pricing where pid='$_GET[pid]'";
        mysqli_query($con,$sql);

        echo "<script>alert('data was deleted');</script>";
    }elseif(isset($_GET['psid'])){
        $sql = "delete from ps where pid='$_GET[psid]'";
        mysqli_query($con,$sql);

        echo "<script>alert('data was deleted');</script>";
    }
    echo"<a href='admin_static.php'>go</a>";
?>