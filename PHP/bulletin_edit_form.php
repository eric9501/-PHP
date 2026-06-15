<?php
    error_reporting(0);
    session_start();

    //檢查有沒有登入，沒登入就趕走並跳轉到登入頁面
    if (!$_SESSION["id"]) {
        echo "請先登入";
        echo "<meta http-equiv=REFRESH content='3, login.html'>";
    }else{
        //有登入，開始連線資料庫
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        //根據網址傳來的 bid（佈告編號），去資料庫搜尋這篇佈告的詳細資料
        $sql="select * from bulletin where bid={$_GET["bid"]}";
        $result=mysqli_query($conn, $sql);
        $row=mysqli_fetch_array($result);
        //先把三個單選鈕的選取狀態設為空字串
        $checked1="";
        $checked2="";
        $checked3="";
        //根據資料庫撈出來的佈告類型，決定哪一個單選鈕要自動勾選
        if ($row['type']==1) $checked1="checked";
        if ($row['type']==2) $checked2="checked";
        if ($row['type']==3) $checked3="checked";
        // 印出前端表單，並把資料庫撈出來的舊資料自動填入
        echo "
            <form action=bulletin_edit.php method=post>
                佈告編號：{$row['bid']}<br><input type=hidden name=bid value={$row['bid']}>
                佈告標題：<input type=text name=title value={$row['title']}><br>
                佈告內容：<br><textarea name=content rows=20 cols=40>{$row['content']}</textarea><br>
                佈告類型：
                <input type=radio name=type value=1 {$checked1}>系上公告 
                <input type=radio name=type value=2 {$checked2}>獲獎資訊
                <input type=radio name=type value=3 {$checked3}>徵才資訊<br>
                發布時間：<input type=date name=time value={$row['time']}><br>
                <input type=submit value=修改> <input type=reset>
            </form>
        ";
    }
?>