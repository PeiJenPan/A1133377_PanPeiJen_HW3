<?php

$sName=$_POST["sName"]; //姓名
$sGen=$_POST["sGender"]; //性別
$sInterest = isset($_POST["sExp"]) ? $_POST["sExp"] : []; //感興趣的課程
$sSession=$_POST["sSession"]; //報名梯次
$sCity=$_POST["sCity"]; //居住城市
$sDate=$_POST["sDate"]; //出生年月日
$sID=$_POST["sId"]; //身分證字號
$mColor=$_POST["mcolor"]; //顏色
$sRange=$_POST["sRange"]; //熱愛程度
$sNumber=$_POST["sNumber"]; //家長人數
$eName=$_POST["eName"]; //緊急聯絡人姓名
$ePhone=$_POST["ePhone"]; //緊急連絡人電話
$sEmail=$_POST["sEmail"]; //家長電子郵件
$Comment=$_POST["comment"]; //備註

//列出姓名
echo "你的姓名是:".$sName."<br/>";

//列出性別
if($sGen=="male"){
    echo "你的性別是:男性<br/>";
}else{
    echo "你的性別是:女性<br/>";
}

//列出感興趣的課程
echo "感興趣的課程:";
for($i=0;$i<count($sInterest);$i++){
    echo $sInterest[$i];
    echo " ";
    }
    echo "<br/>";

//列出報名梯次
if($sSession==1){
    echo "報名第一梯次<br/>";
}else{
    echo "報名第二梯次<br/>";
}

switch($sCity){
    case "Taipei":
        echo "居住地在台北<br/>";
        break;
    case "NewTaipei":
        echo "居住地在新北<br/>";
        break;
    case "Keeiung":
        echo "居住地在基隆<br/>";
        break;
    case "Yilan":
        echo "居住地在宜蘭<br/>";
        break;
    case "Taoyuan":
        echo "居住地在桃園<br/>";
        break;
    case "Hsinchu":
        echo "居住地在新竹<br/>";
        break;
    case "Miaoli":
        echo "居住地在苗栗<br/>";
        break;
    case "Taichung":
        echo "居住地在台中<br/>";
        break;
    case "Changhua":
        echo "居住地在彰化<br/>";
        break;
    case "Yunlin":
        echo "居住地在雲林<br/>";
        break;
    case "Nantou":
        echo "居住地在南投<br/>";
        break;
    case "Chiayi":
        echo "居住地在嘉義<br/>";
        break;
    case "Tainan":
        echo "居住地在台南<br/>";
        break;
    case "Kaohsiung":
        echo "居住地在高雄<br/>";
        break;
    case "Pingtung":
        echo "居住地在屏東<br/>";
        break;
    case "Hualien":
        echo "居住地在花蓮<br/>";
        break;
    case "Taitung":
        echo "居住地在台東<br/>";
        break;
}

//列出出生年月日
echo "出生年月日:".$sDate."<br/>";

//列出身份證字號
echo "身分證字號:".$sID."<br/>";

//列出所選顏色
echo "喜愛的顏色是:<font color=".$mColor.">這個顏色</font>".$mColor."<br/>";

//列出對科學的熱愛程度
echo "熱愛程度是:".$sRange."<br/>";

//列出隨行家長人數
echo "隨行家長人數:".$sNumber."<br/>";

//列出緊急聯絡人姓名
echo "緊急聯絡人姓名:".$eName."<br/>";

//列出緊急連絡人電話
echo "緊急連絡人電話:".$ePhone."<br/>";

//列出家長電子郵件
echo "家長電子郵件:".$sEmail."<br/>";

echo "你的特殊健康狀況:<br/>";
echo stripslashes(nl2br(strip_tags($Comment))); //去斜線、換行、去連結

?>