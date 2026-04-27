<html>
    <head><title>使用者管理</title></head>
    <body>
    <?php
        session_start(); // 啟動 session

        // 檢查是否登入
        if (!$_SESSION["id"]) {
            echo "請先登入";
            echo "<meta http-equiv=REFRESH content='3; url=2.login.html'>";
        } else {
            // 連線資料庫
            $conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");

            // 查詢 user 資料表
            $result = mysqli_query($conn, "select * from user");

            // 顯示登出連結
            echo "<a href=12.logout.php>登出</a><br><br>";

            // 顯示所有使用者資料
            while ($row = mysqli_fetch_array($result)) {
                echo "帳號：" . $row["id"] . "<br>"; // 使用者帳號
                echo "密碼：" . $row["pwd"] . "<br><br>"; // 使用者密碼
            }
        }
    ?>
    </body>
</html>