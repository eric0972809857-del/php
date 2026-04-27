<?php
    session_start(); // 啟動 session
    // 移除登入者的使用者 id
    unset($_SESSION["id"]);
    // 顯示登出成功訊息
    echo "登出成功";
    // 3 秒後跳轉回初始的頁面
    echo "<meta http-equiv=REFRESH content='3; url=2.login.html'>";
?>