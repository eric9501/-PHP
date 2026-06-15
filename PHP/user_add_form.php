<?php

// 如果沒有登入，跳回登入畫面
session_start();
if (!$_SESSION["id"]){
    echo "請先登入";
    echo "<meta http-equiv=REFRESH content='3,login.html'>";
}
// 如果已經登入，就顯示資料
else{
    echo "
    <form method=post action=user_add.php>
        帳號 : <input type=text name=id><br>
        密碼 : <input type=password name=pwd><br>
        <input type=submit value='新增'>
        <input type=reset value='清除'>
    </form>
    ";
}
?>