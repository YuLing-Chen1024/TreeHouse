<?php

if (isset($_POST['action']) && $_POST['action'] == 'signup') {
    include("th_conn.php");
    $username = $_POST['account'] ?? '';
    $password = $_POST['password'] ?? '';

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $check_sql = "SELECT id FROM users WHERE name = ?";
    $stmt = $db_link->prepare($check_sql);
    $stmt->bind_param("s", $username,);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
         echo "<script> 
            alert('此帳號已被註冊!');</script>";
    } else {
        // 新增使用者
        $insert_sql = "INSERT INTO users (name, password) VALUES (?, ?)";
        $stmt = $db_link->prepare($insert_sql);
        $stmt->bind_param("ss", $username,$hashed_password);
        if ($stmt->execute()) {
            echo "<script> 
            alert('註冊成功!');location.href='Login.php';</script>";
        } else {
            echo "註冊失敗：" . $stmt->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treehouse</title>
    <meta name="description" content="小標">
    <link rel="stylesheet" href="./css/main.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>

<body>
    <div class="page" id="LoginPage">
        <div id="wrapper">
            <!-- <div class="loading">
            <div class="container">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div> -->
            <!-- <header></header> -->
            <div id="main">
                <div class="container">
                    <div class="left">
                        <div class="logo_H">
                            <img src="./img/logo.png" alt="">
                        </div>
                    </div>

                    <div class="right">
                        <form action="" method="post">
                            <div class="right_title">註冊</div>
                            <div class="account">
                                <label for="account">帳號：</label>
                                <input type="text" name="account">
                            </div>
                            <div class="password">
                                <label for="password">密碼：</label>
                                <input type="password" name="password">
                            </div>
                            <input type="hidden" name="action" value="signup">
                            <input class="loignbtn" type="submit" name="btnSMT" value="註冊">
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>

</html>