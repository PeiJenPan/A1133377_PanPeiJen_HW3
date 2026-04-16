<?php

if(isset($_COOKIE['uName'])){
    echo $_COOKIE['uName']."歡迎回來!";
    echo "<a href='A1133377_cookiedel.php'>刪除</a>";
}


?>

<form action="A1133377_check.php" method="POST">

ID:<input type="id" name="uID"><br/>
PassWord:<input type="password" name="uPW"><br/>
<input type="submit">

</form>