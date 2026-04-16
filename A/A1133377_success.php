<?php

session_start();

if(isset($_SESSION['login'])){
    if($_SESSION['login'] == 'Student'){
        echo "登入成功，兩秒後將自動為您跳轉至報名表...";
        echo "<a href='A1133377_logout.php'>Logout</a>";
        header("Refresh:2; url=A1133377_form.php");
    }else{
        echo "<h1>非法進入網頁，2秒後導向登陸頁面</h1>";
        header("Refresh:2; url=A1133377_login.php");
    }
}else{
    echo "<h1>非法進入網頁，2秒後導向登陸頁面</h1>";
    header("Refresh:2; url=A1133377_login.php");
}



?>