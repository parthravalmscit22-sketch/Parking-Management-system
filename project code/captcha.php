<?php

    session_start();

    $rand=md5(rand());
    $text=substr($rand,0,6);
    $_SESSION['captcha']=$text;
    $image=imagecreate(80,25);
    $black=imagecolorallocate($image,0,0,0);
    $white=imagecolorallocate($image,244,244,244);

    imagestring($image,15,5,5,$text,$white);
    imagejpeg($image);
     

?>