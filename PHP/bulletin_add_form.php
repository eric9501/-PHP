<form action=bulletin_add.php method=post>
    布告標題 : <input type=text size=50 name=title><br>
    布告類型 : <input type=radio name=type value=1>系上公告
            <input type=radio name=type value=2>獲獎資訊
            <input type=radio name=type value=3>徵才資訊<br>
    布告內容 : <br><textarea rows=20 cols=100 name=content></textarea>
    發布時間 : <input type=date name=time><p></p>
    <input type=submit value=新增佈告><input type=reset>
</form>