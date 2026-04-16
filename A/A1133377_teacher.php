<?php

session_start();

if(isset($_SESSION['login'])){
    if($_SESSION['login'] == 'Teacher'){
        echo "<h1>Welcome! Teacher Pei!</h1></br>";
        echo "<a href = 'A1133377_logout.php'>Logout</a>";
    }else{
        echo "<h1>非法進入網頁，2秒後導向登陸頁面</h1>";
        header("Refresh:2; url=A1133377_login.php");
    }
}else{
    echo "<h1>非法進入網頁，2秒後導向登陸頁面</h1>";
    header("Refresh:2; url=A1133377_login.php");
    }


?>