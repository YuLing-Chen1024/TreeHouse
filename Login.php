<?php
include("th_conn.php");
session_start();

$loginError = $_SESSION['loginError'] ?? '';
unset($_SESSION['loginError']);

if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // 取得表單資料
    $username = $_POST['account'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql_select = "SELECT * FROM users WHERE name = ?";
    $stmt = $db_link->prepare($sql_select);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['name'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['loginError'] = "密碼錯誤";
            header("Location: Login.php");
            exit();
        }
    } else {
        $_SESSION['loginError'] = "使用者不存在";
        header("Location: Login.php");
        exit();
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
                            <div class="right_title">登入</div>
                            <div class="account">
                                <label for="account">帳號：</label>
                                <input type="text" name="account">
                                <?php if ($loginError === "使用者不存在"): ?>
                                    <p class="error" style="color: red;font-size: small;margin: 0.9vh 2vw 0.5vh 0;"><?php echo htmlspecialchars($loginError); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="password">
                                <label for="password">密碼：</label>
                                <input type="password" name="password">
                                <?php if ($loginError === "密碼錯誤"): ?>
                                    <p class="error" style="color: red;font-size: small;margin: -4.8vh 2vw -4.5vh 0;"><?php echo htmlspecialchars($loginError); ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="SignUp.php" style="margin:0.125vw 0 1.937vw 0; opacity: 0.5;">註冊</a>
                            <input type="hidden" name="action" value="login">
                            <input class="loignbtn" type="submit" name="btnSMT" value="登入">
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>

</html>