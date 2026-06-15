<?php
// 隱藏錯誤訊息，並啟用 Session 檢查登入狀態
error_reporting(0);
session_start();

// 檢查有沒有登入，沒登入就提示並在 3 秒後跳轉回首頁
if (!isset($_SESSION['id'])){
    echo "請先登入";
    echo "<meta http-equiv=REFRESH content='3, index.html'>";
}else{
    // 有登入，開始連線資料庫
    $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
    // 寫好 SQL 刪除指令：根據網址傳來的 bid（佈告編號），刪除該筆佈告資料
    $sql="delete from bulletin where bid={$_GET['bid']}";
    // 執行 SQL 指令並檢查有沒有成功
    if (!mysqli_query($conn,$sql)){
        echo "刪除佈告錯誤";
        // 如果刪除失敗：提示錯誤，3 秒後跳轉回佈告欄首頁
        echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
    }else{
        // 如果刪除成功：提示成功，3 秒後跳轉回佈告欄首頁
        echo "刪除佈告成功";
        echo "<meta http-equiv=REFRESH content='3, bulletin.php'>";
    }
}

?>