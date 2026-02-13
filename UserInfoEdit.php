<?php
session_start();
$username = $_SESSION['user'];
$isLogin = "";
if (!isset($_SESSION['user'])) {
    $isLogin = "登入";
} else {
    $isLogin = htmlspecialchars($_SESSION['user']);
}
//修改資料

if (isset($_POST['action']) && ($_POST['action'] == 'Edit')) {
    include("th_conn.php");
    // 撰寫更新檔案處理程序
    $sql_query = "UPDATE  users SET  NameEn=?,Birthday=?,email=?,Phone=?,Addr=?,Payment=? WHERE name=?";
    $stmt = $db_link->prepare($sql_query);
    $stmt->bind_param("sssssss", $_POST['UserName'],$_POST['UserBD'], $_POST['UserEmail'], $_POST['UserPhone'], $_POST['UserPlace'],$_POST['PaymentInfo'],$username);
    $stmt->execute();
    $stmt->close();
    $db_link->close();
    header("location: UserInfoEdit.php");
}


//使用者資料
include("th_conn.php");
// 撰寫讀取資料庫檔案
$sql_select = "SELECT  NameEn,Birthday,email,Phone,Addr,Payment FROM users WHERE name=? ";
$stmt = $db_link->prepare($sql_select);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($NameEn, $Birthday, $email, $Phone, $Addr, $Payment);
$stmt->fetch();
//處理卡號隱藏部分
$PaymentMasked = '****-****-****-' . substr($Payment, -4);
$stmt->close();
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
    <div class="page" id="UserInfoEditPage">
        <div id="wrapper">
            <header>
                <div class="container">
                    <div class="logo_H" style="margin-right:35.625vw;">
                        <img src="./img/logo_noP.png" alt="">
                    </div>
                </div>
                <nav class="menu" style="margin-right:2.9vw;">
                    <ul>
                        <li ><a href="./index.php">首頁</a></li>
                        <li><a href="./ManageOrder.php">管理訂單</a></li>
                        <li class="focusmenu"><a href="./UserInfoEdit.php">帳戶資料</a></li>
                        <li><a href="./AboutUs.php">關於我們</a></li>
                    </ul>
                </nav>
                <?php if ($isLogin !== "登入") { ?>
                    <?php
                    echo "<form method='POST' action='Logout.php'><button type='sumbit' class='AccountName' style='margin-right:1.625vw;'>登出</button></form>";
                    echo "<button class='AccountName'>" . $isLogin . "</button>";
                    ?>
                <?php } else { ?>
                    <?php
                    echo "<button class='AccountName' style='margin-left: 6.625vw;'>" . $isLogin . "</button>";
                    ?>
                <?php }  ?> <!-- if<php 有資料 登入成功 顯示名字，否則顯示登入> -->
            </header>
            <div id="main">
                <div class="container">
                    <div class="Titleindex">
                        <div class="title">帳號資料修改</div>
                        <div class="SubTitle">您可在此修改您的帳戶資訊、付款帳號。</div>
                        <div class="InfoEdit">
                            <img src="./img/InfoEdit.png" alt="">
                        </div>
                    </div>
                    <form action="" class="UserInfo" method="post">
                        <hr>
                        <div class="UserInfoIndex">
                            <div class="UserInfoList">
                                <label for="UserName">英文姓名</label>
                                <input type="text" name="UserName" value="<?php echo $NameEn; ?>" readonly>
                            </div>
                            <div class="UserInfoList">
                                <label for="UserPhone">電話號碼</label>
                                <input type="tel" name="UserPhone" value="<?php echo '0' . $Phone; ?>" readonly>
                            </div>
                            <div class="UserInfoList">
                                <label for="PaymentInfo">付款資訊</label>
                                <input type="text" id="PaymentInfo" name="PaymentInfo" value="<?php echo $PaymentMasked; ?>" readonly>
                                <input type="hidden" name="OriginalPayment" id="OriginalPayment" value="<?php echo $Payment; ?>" readonly>
                            </div>
                            <div class="UserInfoList">
                                <label for="UserEmail">電子郵件</label>
                                <input type="email" name="UserEmail" value="<?php echo $email; ?>" readonly>
                            </div>
                            <div class="UserInfoList">
                                <label for="UserBD">生日</label>
                                <input type="date" name="UserBD" value="<?php echo $Birthday; ?>" readonly>
                            </div>
                            <div class="UserInfoList">
                                <label for="UserPlace">地址</label>
                                <input type="text" name="UserPlace" value="<?php echo $Addr; ?>" readonly>
                            </div>
                        </div>
                        <hr>
                        <div class="BottomIndex">
                            <div>
                                若您已確認修改完成，請點擊下方按鈕。
                            </div>
                            <input type="hidden" name="action" value="Edit">
                            <input class="Editbtn" type="submit" name="btnEdit" value="儲存並更新">
                        </div>
                    </form>
                </div>
            </div>
            <footer>
                <div class="container">
                    <div class="logo_F">
                        <img src="./img/logo.png" alt="">
                    </div>
                    <div>
                        若有問題欲諮詢，歡迎來信至：0909090909@gmail.com
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="./main.js"></script>
</body>

</html>