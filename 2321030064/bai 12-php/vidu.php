<?php 
    // 1.session
    session_start();// bắt đầu session
    $_SESSION['NAME'] = "Thai Duong";
    echo "Session Name: " . $_SESSION['NAME'];
    // 2.cookie
    $cookie_Name = "user";
    $cookie_Value = "Thai Duong";

    setcookie($cookie_Name,$cookie_Value, time() + 86400,"/");
    if(isset($_COOKIE[$cookie_Name])){
        echo "cookie đã tồn tại";
    } else {
        echo "cookie chưa được thiết lập";
    }
?>