<?php
    // 隱藏錯誤訊息，並啟用 Session 檢查登入狀態
    error_reporting(0);
    session_start();
    // 檢查有沒有登入，沒登入就提示並在 3 秒後跳轉回登入頁面
    if(!isset($_SESSION['id'])){
        echo "請先登入";
        echo "<meta http-equiv=REFRESH content='3, login.html'>";
    }else{
        // 有登入，開始連線資料庫
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        // 寫好 SQL 修改指令：根據表單傳來的 bid（佈告編號），更新對應的標題、內容、類型與時間
        $sql="update bulletin set title='{$_POST['title']}', content='{$_POST['content']}', type={$_POST['type']}, time='{$_POST['time']}' where bid={$_POST['bid']}";
        
        // 執行 SQL 指令並檢查有沒有成功
        if (!mysqli_query($conn,$sql)){
            echo "SQL命令執行失敗";
            echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
        // 如果修改成功：提示成功，3 秒後跳轉回佈告欄首頁
        }else{
            echo "修改成功";
            echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
        }
    }
?>