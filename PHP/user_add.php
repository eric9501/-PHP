<?php
session_start();
if (!$_SESSION["id"]){
    echo "請先登入";
    echo "<meta http-equiv=REFRESH content='3,login.html'>";
}
else{
    #SQL新增資料命令:insert into user(id,pwd) values('%_POST['id']','$_POST['pwd']')
    $sql="insert into user(id,pwd) values('{$_POST['id']}','{$_POST['pwd']}')";
    #echo $sql;
    // 連線到資料庫
    $conn=mysqli_connect("120.105.96.90","immust","immustimmust","immust");
    // 執行 SQL 指令，如果失敗的話
    if (!mysqli_query($conn, $sql)){
        echo "SQL命令錯誤，新增使用者失敗";
        echo "<meta http-equiv=REFRESH content='3,login.html'>";// 3秒後跳轉回登入頁
    }else{
        echo "新增使用者{$_POST['id']}成功!!";
        echo "<meta http-equiv=REFRESH content='3,login.html'>";
    }
}
?>