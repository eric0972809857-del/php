<?php
   // mysqli_connect()：建立與 MySQL 資料庫的連線
   // 參數依序為：主機、帳號、密碼、資料庫名稱
   $conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
   // mysqli_query()：對資料庫執行 SQL 查詢
   // 這裡是查詢 user 資料表的所有資料
   $result = mysqli_query($conn, "select * from user");
   // 設定登入狀態初始為 FALSE（尚未登入成功）
   $login = FALSE;
   // mysqli_fetch_array()：逐筆取出查詢結果
   // 透過 while 迴圈一筆一筆比對帳號密碼
   while ($row = mysqli_fetch_array($result)) {
     // 檢查使用者輸入的帳號(id)與密碼(pwd)
     // 是否與資料庫中的資料相符
     if (($_POST["id"] == $row["id"]) && ($_POST["pwd"] == $row["pwd"])) {
       $login = TRUE; // 若符合，登入成功
     }
   } 
   // 如果登入成功
   if ($login == TRUE) {
    // 啟動 session（用來記錄登入狀態）
    session_start();
    // 將使用者 id 存入 session
    $_SESSION["id"] = $_POST["id"];
    // 顯示登入成功訊息
    echo "登入成功";
    // 3 秒後跳轉到 bulletin 頁面
    echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";
   }
   // 如果登入失敗
   else {
    // 顯示錯誤訊息
    echo "帳號/密碼 錯誤";
    // 3 秒後導回登入頁面
    echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";
   }
?>