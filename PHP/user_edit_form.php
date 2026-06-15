<?php
error_reporting(0);
session_start();

// 檢查使用者有沒有登入
if (!isset($_SESSION['id'])){
    // 如果沒登入，提示並在 3 秒後跳轉到登入頁面
    echo "請登入帳號";
    echo "<meta http-equiv=REFRESH content='3, login.html'>";
}else{// 如果有登入，執行抓取資料的流程

    // 連線到資料庫
    $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
    // 建立 SQL 指令：查詢指定 id 的使用者詳細資料
    $sql="select * from user where id='{$_GET['id']}'";
    // 執行查詢並將結果存入 $result
    $result=mysqli_query($conn, $sql);
    // 解析查詢結果，將資料轉換成陣列存入 $row
    $row=mysqli_fetch_array($result);

    // 顯示修改表單，並將原本的帳號、密碼自動填入輸入框中
    echo "
        <form method=post action=user_edit.php>
        帳號：<input type=text name=id value={$row['id']}><br>
        密碼：<input type=text name=pwd value={$row['pwd']}><br>
        <input type=submit value=修改>
        </form>
    ";
}
?>