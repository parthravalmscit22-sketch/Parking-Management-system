<?php
        if(isset($_POST['send'])){
            $sql="insert into notification(uid,nmessage,ndate) values('$_POST[uid]','$_POST[msg]',current_date)";
            $res = mysqli_query($con,$sql);

            echo "<script>alert('Notification send Successfully');</script>";
            header('Location:http://localhost:3000/admin_notification.php');

            
        }
?>