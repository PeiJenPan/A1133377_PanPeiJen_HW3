<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>我的購物車 - 韓國服飾</title>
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
            width: 600px;
        }
        h2 { text-align: center; color: #4a4a4a; letter-spacing: 2px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }
        th { background-color: #fafafa; color: #777; font-weight: normal; }
        tr:hover { background-color: #fcfcfc; }
        
        .total-row { font-size: 18px; color: #bfa59d; } /* 總金額顏色搭配按鈕 */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover { color: #555; text-decoration: underline; }
        
        /* 這裡加上了你指定的緋紅色 */
        .delete-btn {
            color: #DC143C; 
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 4px;
            transition: 0.2s;
        }
        .delete-btn:hover { background-color: #fff0f2; }
    </style>
</head>
<body>
    <div class="container">
        <h2>我的購物車</h2>

<?php
$has_item = false;
if (isset($_COOKIE)) {
    foreach($_COOKIE as $cookie_array){
        if(is_array($cookie_array) && isset($cookie_array['ID'])){
            $has_item = true;
            break; 
        }
    }
}

if (!$has_item) {
    echo "<div style='text-align: center; color: #aaa; margin: 40px 0;'>您的購物車目前沒有商品</div>";
} else {
?>
        <table>
            <tr>
                <th>操作</th>
                <th>商品編號</th>
                <th>商品名稱</th>
                <th>單價</th>
                <th>數量</th>
            </tr>
<?php
    $total = 0;
    foreach($_COOKIE as $arr => $cookie_array){
        if(is_array($cookie_array) && isset($cookie_array['ID'])){
            echo "<tr>";
            // 這裡套用了 delete-btn 的 class
            echo "<td><a href='delete.php?Id=".$arr."' class='delete-btn'>刪除</a></td>";
            
            $price = 0;
            $numbers = 0;
            
            foreach($cookie_array as $name => $value){
                echo "<td>".$value."</td>"; 
                if($name == "Price") $price = $value;
                if($name == "numbers") $numbers = $value;
            }
            $total += $price * $numbers;
            echo "</tr>";
        }
    }
?>
            <tr>
                <td colspan="5" align="right" class="total-row"><b>總金額：NT$ <?php echo number_format($total); ?></b></td>
            </tr>
        </table>
<?php } ?>
        <a href="catalog.php" class="back-link">➔ 返回繼續購物</a>
    </div>
</body>
</html>