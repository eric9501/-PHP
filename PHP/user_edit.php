<?php
    error_reporting(0);
    session_start();
    // 檢查使用者有沒有登入
    if (!isset($_SESSION["id"])) {
        // 如果沒登入，提示並在 3 秒後跳轉到登入頁面
        echo "請登入帳號";
        echo "<meta http-equiv=REFRESH content='3, login.html'>";
    }else{// 如果有登入，執行修改資料的流程

        // 連線到資料庫
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        // 建立 SQL 指令：根據表單傳來的 id ($_POST['id'])，修改其密碼 ($_POST['pwd'])
        $sql="update user set pwd='{$_POST['pwd']}' where id='{$_POST['id']}'";
        // 執行更新指令並檢查是否成功
        if (!mysqli_query($conn,$sql)){
            // 修改失敗，提示並在 3 秒後回到使用者列表
            echo "修改錯誤";
            echo "<meta http-equiv=REFRESH content='3, user.php'>";
        }else{
            // 修改成功，提示並在 3 秒後回到使用者列表
            echo "修改使用者{$_POST['id']}成功";
            echo "<meta http-equiv=REFRESH content='3, user.php'>";
        }
    }
?>