<?php
session_start();
$username = $_SESSION['user']?? null;
$user_id = $_SESSION['user_id'] ?? null;
$isLogin = "";
if (!isset($_SESSION['user'])) {
    $isLogin = "登入";
} else {
    $isLogin = htmlspecialchars($_SESSION['user']);
}

$hotel_id =  $_GET['hotel_id'];
$checkin = $_GET['checkin'] ?? '';
$checkin_date = '';
$checkout_date = '';
if (strpos($checkin, ' to ') !== false) {
    list($checkin_date, $checkout_date) = explode(' to ', $checkin);
}


$people =  isset($_GET['people'])?$_GET['people']:'';
$room_id = isset($_GET['location'])?$_GET['location']:'';

if (isset($_POST['action']) && ($_POST['action'] == 'Pay')) {
    include("th_conn.php");
    $sql_query = "INSERT INTO  hotel_order (hotel_id,room_price_id,users_id,checkin,checkout,people) VALUES(?,?,?,?,?,?)";
    $stmt4=$db_link->prepare($sql_query);
    $stmt4->bind_param("isissi",$hotel_id,$room_id,$user_id,$checkin_date,$checkout_date,$people);
    if($stmt4->execute()){
        // 新增成功後
        $stmt4->close();
        $db_link->close();
        echo "<script> 
        alert('預定成功!');location.href='ManageOrder.php';</script>";
    }
    else {
        die("新增失敗");
        // 新增失敗
    }
    
} 
include("th_conn.php");
$sql_select = "SELECT hotel_name,hotel_city,hotel_addr,hotel_phone,hotel_introduction,hotel_rules FROM hotel_basic_info WHERE hotel_id=?";
$stmt = $db_link->prepare($sql_select);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$stmt->bind_result($hotel_name, $hotel_city, $hotel_addr, $hotel_phone, $hotel_introduction, $hotel_rules);
$stmt->fetch();
$stmt->close();

$sql_select2="SELECT price,room_name FROM room_price WHERE room_price_id=? ";
$stmt2 = $db_link->prepare($sql_select2);
$stmt2->bind_param("i", $room_id);
$stmt2->execute();
$stmt2->bind_result($price,$room_name);
$stmt2->fetch();
$stmt2->close();

$sql_select3 = "SELECT  NameEn,Birthday,email,Phone,Addr,Payment FROM users WHERE name=? ";
$stmt = $db_link->prepare($sql_select3);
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
    <div class="page" id="CheckoutPage">
        <div id="wrapper">
            <header>
                <div class="container">
                    <div class="logo_H" style="margin-right:35.625vw;">
                        <img src="./img/logo_noP.png" alt="">
                    </div>
                </div>
                <nav class="menu" style="margin-right:2.9vw;">
                    <ul>
                        <li><a href="./index.php">首頁</a></li>
                        <li><a href="./ManageOrder.php">管理訂單</a></li>
                        <li><a href="./UserInfoEdit.php">帳戶資料</a></li>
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
                        <div class="title">開始結帳！</div>
                        <div class="SubTitle">請您再次確認您預訂的環保旅館資訊，以及入住日期、人數、總金額等。</div>
                    </div>
                    <form action="" class="Checkout_detail" method="post">
                        <hr>
                        <div class="Checkout_Hotel_Name"><?php echo $hotel_name;?></div>
                        <div class="Checkout_Hotel_Item">
                            <div class="Checkout_Hotel_Item_Title">旅館地址</div>
                            <div class="Checkout_Hotel_Item_Info"><?php echo $hotel_addr;?></div>
                        </div>
                        <div class="Checkout_Hotel_Item">
                            <div class="Checkout_Hotel_Item_Title">預訂房型</div>
                            <div class="Checkout_Hotel_Item_Info"><?php echo $room_name;?></div>
                        </div>
                        <div class="Checkout_Hotel_Item">
                            <div class="Checkout_Hotel_Item_Title">預訂日期</div>
                            <div class="Checkout_Hotel_Item_Info"><?php echo $checkin_date . "~" . $checkout_date; ?></div>
                        </div>
                        <div class="Checkout_Hotel_Item">
                            <div class="Checkout_Hotel_Item_Title">預訂入住人數</div>
                            <div class="Checkout_Hotel_Item_Info"><?php echo $people;?></div>
                        </div>
                        <div class="Checkout_Hotel_Item">
                            <div class="Checkout_Hotel_Item_Title">付款資訊</div>
                            <div class="Checkout_Hotel_Item_Info"><?php echo $PaymentMasked?></div>
                        </div>
                        <hr>
                        <div class="Checkout_Total">
                            <div class="Checkout_Total_Title">總金額</div>
                            <div class="Checkout_Total_Cost">$<?php echo $price; ?></div>
                        </div>
                        <div class="BottomIndex">
                            <div>若您已確認資訊無誤，請點擊下方按鈕。</div>
                                <input type="hidden" name="hotel_id" value="<?php echo $hotel_id; ?>">
                            <input type="hidden" name="action" value="Pay">
                            <input class="Paybtn" type="submit" name="btnPay" value="確認付款">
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