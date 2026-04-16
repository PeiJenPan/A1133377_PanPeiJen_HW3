<?php
session_start();

$sID="Mina";
$sPW="1133377";

$tID="Pei";
$tPW="12345";

$mID="Pan";
$mPW="0000";

$date=strtotime("+30 seconds", time());

$uID=$_POST["uID"];
$uPW=$_POST["uPW"];

if(isset($uID) && isset($uPW)){
    if($sID == $uID && $sPW == $uPW){
        $_SESSION['login']='Student';
        setcookie("uName", $uID, $date);
        header("Refresh:0; url=A1133377_success.php");
        
        exit;
    }elseif($tID == $uID && $tPW == $uPW){
        $_SESSION['login']="Teacher";
        setcookie("uName", $uID, $date);
        header("Refresh:0; url=A1133377_teacher.php");
    }elseif($mID == $uID && $mPW == $uPW){
        $_SESSION['login']='Manager';
        setcookie("uName", $uID, $date);
        header("Refresh:0; url=A1133377_pan.php");
        
    }else{
        header("Refresh:2; url=A1133377_login.php");
        echo "登入失敗，兩秒後將自動為您跳轉回登入頁...";
        exit;
    }

}




?>