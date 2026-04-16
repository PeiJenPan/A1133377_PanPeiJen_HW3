<?php
session_start();

if(isset($_POST['items'])){
    $_SESSION['numbers'] = $_POST['numbers'];
    $id = $_POST['items'];
    $_SESSION['ID'] = $id;

    if($id == 'N01'){
        $_SESSION['Name'] = "平口上衣";
        $_SESSION['Price'] = "1200";
    }
    else if($id == 'N02'){
        $_SESSION['Name'] = "喇叭褲";
        $_SESSION['Price'] = "1680";
    }    
    else if($id == 'N03'){
        $_SESSION['Name'] = "皮帶";
        $_SESSION['Price'] = "680";
    }
    else if($id == 'N04'){
        $_SESSION['Name'] = "疊戴項鍊";
        $_SESSION['Price'] = "500";
    }
    // 這裡是你完美新增的商品
    else if($id == 'N05'){
        $_SESSION['Name'] = "繞脖背心";
        $_SESSION['Price'] = "1290";
    }
    else if($id == 'N06'){
        $_SESSION['Name'] = "托特包";
        $_SESSION['Price'] = "1780";
    }
    
    header("Refresh:0;url=savecart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>韓國服飾連線網站</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, '微軟正黑體', sans-serif;
            background-color: #fcf9f9; 
            color: #333;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            width: 400px;
            text-align: center;
        }
        h2 { margin-bottom: 5px; color: #4a4a4a; letter-spacing: 2px; }
        .subtitle { font-size: 14px; color: #999; margin-bottom: 30px; }
        
        select, input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
        }
        select:focus, input[type="number"]:focus {
            border-color: #bfa59d; 
        }
        input[type="submit"] {
            background-color: #bfa59d; 
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            width: 95%;
            letter-spacing: 1px;
        }
        input[type="submit"]:hover {
            background-color: #a88d85; 
        }
        .link {
            display: inline-block;
            margin-top: 20px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }
        .link:hover { color: #555; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>SEOUL STUDIO</h2>
        <div class="subtitle">韓國服飾連線網站</div>
        
        <form action="catalog.php" method="POST">
            <div style="text-align: left; margin-left: 5%; color: #666;"><b>選擇商品</b></div>
            <select name="items">
                <option value="N01">平口上衣 - $1200</option>
                <option value="N02">喇叭褲 - $1680</option>
                <option value="N03">皮帶 - $680</option>
                <option value="N04">疊戴項鍊 - $500</option>
                <option value="N05">繞脖背心 - $1290</option>
                <option value="N06">托特包 - $1780</option>
            </select>
            
            <div style="text-align: left; margin-left: 5%; color: #666;"><b>購買數量</b></div>
            <input type="number" name="numbers" value="1" min="1">
            
            <input type="submit" value="加入購物車">
        </form>
        
        <a href="shoppingcart.php" class="link">查看我的購物車 ➔</a>
    </div>
</body>
</html>