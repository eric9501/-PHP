<?php
error_reporting(0);
session_start();
//檢查使用者有沒有登入
if (!isset($_SESSION['id'])){
    // 如果沒登入，提示並在 3 秒後跳轉到登入頁面
    echo "請重新登入";
    echo "<meta http-equiv=REFRESH content='3,login.html'>";
}else{// 如果有登入，執行刪除流程
    // 連線到資料庫
    $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
    // 建立 SQL 指令：刪除指定 id 的使用者資料
    $sql="delete from user where id='{$_GET['id']}'";

    // 執行刪除指令並檢查是否成功
    if (!mysqli_query($conn,$sql)){
        // 刪除失敗，提示並在 3 秒後回到使用者列表
        echo "資料刪除失敗";
        echo "<meta http-equiv=REFRESH content='3, user.php'>";
    }else{
        // 刪除成功，提示並在 3 秒後回到使用者列表
        echo "刪除使用者{$_GET['id']}成功";
        echo "<meta http-equiv=REFRESH content='3, user.php'>";
    }
}
?>