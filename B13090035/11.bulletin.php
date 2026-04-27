<?php
    error_reporting(0); // 關閉所有錯誤訊息
    session_start(); // 啟動 session
    // 如果沒有登入（session 中沒有 id）
    if (!$_SESSION["id"]) {
        echo "請先登入";
        echo "<meta http-equiv=REFRESH content='3; url=2.login.html'>"; // 3 秒後跳轉回登入頁
    } else {
        // 連線資料庫（主機, 帳號, 密碼, 資料庫名稱）
        $conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        // 執行 SQL 查詢：取得所有公告資料
        $result = mysqli_query($conn, "select * from bulletin");
        // 顯示新增公告與登出連結
        echo "<a href=25.bulletin_form.php>新增公告</a><br>";
        echo "<a href=12.logout.php>登出</a><br><br>";
        // 逐筆讀取資料
        while ($row = mysqli_fetch_array($result)) {
            echo "標題：" . $row["title"] . "<br>"; // 顯示標題
            echo "內容：" . $row["content"] . "<br>"; // 顯示內容
            // 修改與刪除連結（帶入公告 ID）
            echo "<a href=26.bulletin_edit_form.php?bid=" . $row["bid"] . ">修改</a> ";
            echo "<a href=28.bulletin_delete.php?bid=" . $row["bid"] . ">刪除</a><br><br>";
        }
    }
?>