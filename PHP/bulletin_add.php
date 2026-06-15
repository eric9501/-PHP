<?php
error_reporting(0);
session_start();
//檢查「有沒有登入的帳號紀錄
if (!isset($_SESSION['id'])){
    // 如果沒登入：提示訊息，並在 3 秒後自動跳轉回登入頁面
    echo "請先登入";
    echo "<meta http-equiv=REFRESH content='3, login.html'>";
}else{// 如果有登入：開始執行新增佈告的動作

    // 連線到資料庫
    $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
    // 寫好 SQL 指令：把表單傳過來的 標題、類型、內容、時間 塞進 bulletin 資料表
    $sql="insert into bulletin(title,type,content,time) values ('{$_POST['title']}',{$_POST['type']},'{$_POST['content']}','{$_POST['time']}')";
    if (!mysqli_query($conn,$sql)){
        // 執行 SQL 指令並檢查有沒有成功
        echo "SQL執行失敗";
        echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
    }else{
        // 如果成功：提示成功，3 秒後跳轉回佈告欄首頁
        echo "新增佈告成功";
        echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
    }
}
?>