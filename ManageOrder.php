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
//取消訂單

if (isset($_POST['action']) && ($_POST['action'] == 'Cancel')) {
    include("th_conn.php");
    $sql_query2 = "DELETE FROM hotel_order WHERE  hotel_order_id=?";
    $stmt2 = $db_link->prepare($sql_query2);
    $stmt2->bind_param("i", $_POST['hotel_order_id']);
    $stmt2->execute();
    $stmt2->close();
    $db_link->close();
    header("location:ManageOrder.php");
}

//取得資料
include("th_conn.php");
$sql_query = "SELECT
    ho.hotel_order_id,
    hbi.hotel_name,
    hbi.hotel_city,
    hbi.hotel_addr,
    ho.checkin,
    ho.checkout,
    ho.people,
    DATEDIFF(ho.checkout, ho.checkin) AS nights,
    rp.price,
    rp.room_name
FROM hotel_order ho
JOIN hotel_basic_info hbi ON ho.hotel_id = hbi.hotel_id
JOIN room_price rp ON ho.hotel_id = rp.hotel_id AND ho.room_price_id = rp.room_price_id
WHERE ho.users_id = ?
ORDER BY ho.checkin DESC;";
$stmt3 = $db_link->prepare($sql_query);
$stmt3->bind_param("i", $user_id);
$stmt3->execute();
$result = $stmt3->get_result();

$total_records = $result->num_rows;
$today = new DateTime();
$group_data = [
    'future' => [],
    'past' => []
];

while ($row = $result->fetch_assoc()) {
    $checkin_date = new DateTime($row['checkin']);
    $month = $checkin_date->format('Y年m月');
    $city = $row['hotel_city'];

    if ($checkin_date >= $today) {
        $group_data['future'][$month][$city][] = $row;
    } else {
        $group_data['past'][$month][$city][] = $row;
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
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
    <div class="page" id="ManageOrderPage">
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
                        <li class="focusmenu"><a href="./ManageOrder.php">管理訂單</a></li>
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
                    <div class="Title_index">
                        <div class="title">管理訂單</div>
                        <div class="SubTitle">TreeHouse已從您的帳號中，找到了<?php echo $total_records; ?>筆訂單紀錄。</div>
                        <hr>
                    </div>

                    <form id="cancelOrderForm" method="post" action="">
                        <input type="hidden" name="hotel_order_id" id="hotel_order_id" value="">
                        <input type="hidden" name="action" value="Cancel">
                    </form>

                    <form action="" class="orderform" id="future_order" method="">
                        <div class="orderform_title">未來式</div>
                        <?php
                        foreach ($group_data['future'] as $months => $cities): ?>
                            <div class="order_Month_Box">
                                <div class="order_Month">
                                    <div class="order_Month_mark"></div>
                                    <div><?php echo $months ?></div>
                                </div>

                                <?php foreach ($cities as $city => $orders): ?>

                                    <div class="order_Place_Box">
                                        <div class="order_Place"><?php echo $city ?></div>
                                        <?php foreach ($orders as $row): ?>
                                            <?php
                                            $checkin_date = new DateTime($row['checkin']);
                                            $checkout_date = new DateTime($row['checkout']);
                                            $checkinformat = $checkin_date->format('Y年m月d日');
                                            $checkoutformat = $checkout_date->format('Y年m月d日');
                                            $price = $row['price'];
                                            $format_price = number_format($price);
                                            ?>
                                            <div class="order_Item">
                                                <div class="order_Item_Summary">
                                                    <div class="order_Item_L"  style="height: 15.37vw;overflow: hidden; border-radius: 10%;">
                                                        <?php
                                                        $room = $row['room_name'];
                                                        $img_src = "";
                                                        $img_base_path = "./img/{$city}/{$row['hotel_name']}/{$room}/01";

                                                        foreach (['.png', '.jpg'] as $ext) {
                                                            $full_path = $img_base_path . $ext;

                                                            if (file_exists($full_path)) {
                                                                $img_src = $full_path;
                                                                break;
                                                            }
                                                        }

                                                        ?>
                                                        <img src="<?php echo $img_src; ?>" alt="" style="width: 100%;height: 100%;object-fit: cover;">
                                                    </div>
                                                    <div class="order_Item_M">
                                                        <div class="order_Item_HotelName"><?= $row['hotel_name'] ?></div>
                                                        <div class="order_Item_Hotel_OrderID">訂單編號：<?= $row['hotel_order_id'] ?></div>
                                                        <div class="order_Item_Hotel_OtherInfo">
                                                            <div class="order_Item_LiveDate"><?= $checkinformat ?>至<?= $checkoutformat ?></div>
                                                            <div class="order_Item_LivePeople"><?= $row['people'] ?>人</div>
                                                            <div class="order_Item_LiveDay"><?= $row['nights'] ?>晚</div>
                                                        </div>
                                                    </div>

                                                    <div class='order_Item_R'>
                                                        <div class=" order_Item_seeDetailbtn">管理或取消訂單</div>
                                                    </div>
                                                </div>


                                                <div class="order_Item_Detail">
                                                    <div class="order_Detail_Index">
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">訂單編號</div>
                                                            <div class="order_Detail_Item_info"><?= $row['hotel_order_id'] ?></div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">旅館地址</div>
                                                            <div class="order_Detail_Item_info"><?= htmlspecialchars($row['hotel_addr']) ?></div>
                                                        </div>
                                                        <div class="Date2Date">
                                                            <div class="order_Detail_Item">
                                                                <div class="order_Detail_Item_Title">入住日期</div>
                                                                <div class="order_Detail_Item_info"><?= $row['checkin'] ?></div>
                                                            </div>
                                                            <div class="Date2DateIcon">
                                                                <img src="./img/Date2DateIcon.png" alt="">
                                                            </div>
                                                            <div class="order_Detail_Item">
                                                                <div class="order_Detail_Item_Title">退房日期</div>
                                                                <div class="order_Detail_Item_info"><?= $row['checkout'] ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">入住人數</div>
                                                            <div class="order_Detail_Item_info"><?= $row['people'] ?>人</div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">入住幾晚</div>
                                                            <div class="order_Detail_Item_info"><?= $row['nights'] ?>晚</div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">總金額</div>
                                                            <div class="order_Detail_Item_info">$<?= $format_price ?></div>
                                                        </div>
                                                        <div class='BottomIndex'>
                                                            <button type="button" class="Cancelbtn" data-id="<?= $row['hotel_order_id'] ?>">取消這筆訂單</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        <?php endforeach;
                                        ?>
                                    </div>
                                <?php endforeach;
                                ?>
                            </div>
                        <?php endforeach;
                        ?>
                    </form>
                    <!-- <form action="" class="orderform" id="past_order">
                    <div class="orderform_title">過去式</div>
                    <div class="order_Month_Box">
                        <div class="order_Month">2025年2月</div>
                        <div class="order_Place_Box">
                            <div class="order_Place">台南市</div>
                            <div class="order_Item">
                                <div class="order_Item_Summary">
                                    <div class="order_Item_L">
                                        <div class="order_Item_HotelName">煙波大飯店台南館</div>
                                        <div class="order_Item_LiveDate">2025年2月1日至2025年2月4日</div>
                                        <div class="order_Item_LivePaDay">2人，3晚</div>
                                    </div>
                                    <div class="order_Item_M">訂單編號</div>
                                    <div class="order_Item_R">00000002</div>
                                    <div class="order_Item_seeDetailbtn">
                                        <div class="seeDetailbtn_Icon"><img src="./img/SeeDetailIcon.png" alt=""></div>
                                        <div>詳細訂單</div>
                                    </div>
                                </div>

                                <div class="order_Item_Detail">
                                    <hr>
                                    <div class="order_Detail_Index">
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">旅館地址</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>臺南市中西區永福路1段269號1-12樓及地下一層至三層</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">訂單編號</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>00000004</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月10日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">退房日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月12日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住人數</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>4人</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住幾晚</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2晚</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">總金額</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>$11,000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="order_Item">
                                <div class="order_Item_Summary">
                                    <div class="order_Item_L">
                                        <div class="order_Item_HotelName">煙波大飯店台南館</div>
                                        <div class="order_Item_LiveDate">2025年9月10日至2025年9月12日</div>
                                        <div class="order_Item_LivePaDay">4人，2晚</div>
                                    </div>
                                    <div class="order_Item_M">訂單編號</div>
                                    <div class="order_Item_R">00000005</div>
                                    <div class="order_Item_seeDetailbtn">
                                        <div class="seeDetailbtn_Icon"><img src="./img/SeeDetailIcon.png" alt=""></div>
                                        <div>詳細訂單</div>
                                    </div>
                                </div>

                                <div class="order_Item_Detail">
                                    <hr>
                                    <div class="order_Detail_Index">
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">旅館地址</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>臺南市中西區永福路1段269號1-12樓及地下一層至三層</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">訂單編號</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>00000004</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月10日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">退房日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月12日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住人數</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>4人</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住幾晚</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2晚</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">總金額</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>$11,000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="order_Place_Box">
                            <div class="order_Place">台北市</div>
                            <div class="order_Item">
                                <div class="order_Item_Summary">
                                    <div class="order_Item_L">
                                        <div class="order_Item_HotelName">台糖台北會館</div>
                                        <div class="order_Item_LiveDate">2025年9月20日至2025年9月22日</div>
                                        <div class="order_Item_LivePaDay">4人，2晚</div>
                                    </div>
                                    <div class="order_Item_M">訂單編號</div>
                                    <div class="order_Item_R">00000004</div>
                                    <div class="order_Item_seeDetailbtn">
                                        <div class="seeDetailbtn_Icon"><img src="./img/SeeDetailIcon.png" alt=""></div>
                                        <div>詳細訂單</div>
                                    </div>
                                </div>

                                <div class="order_Item_Detail">
                                    <hr>
                                    <div class="order_Detail_Index">
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">旅館地址</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>台北市中正區中華路一段39號3至5樓</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">訂單編號</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>00000004</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月20日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">退房日期</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2025年9月22日</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住人數</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>4人</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">入住幾晚</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>2晚</div>
                                            </div>
                                        </div>
                                        <div class="order_Detail_Item">
                                            <div class="order_Detail_Item_Title">總金額</div>
                                            <div class="order_Detail_Item_info">
                                                <div class="Detail_Item_info_mark"></div>
                                                <div>$11,000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form> -->
                    <form action="" class="orderform" id="past_order" method="">
                        <div class="orderform_title">過去式</div>
                        <?php
                        foreach ($group_data['past'] as $months => $cities): ?>
                            <div class="order_Month_Box">
                                <div class="order_Month">
                                    <div class="order_Month_mark"></div>
                                    <div><?php echo $months ?></div>
                                </div>

                                <?php foreach ($cities as $city => $orders): ?>
                                    <div class="order_Place_Box">
                                        <div class="order_Place"><?php echo $city ?></div>
                                        <?php foreach ($orders as $row): ?>
                                            <?php
                                            $checkin_date = new DateTime($row['checkin']);
                                            $checkout_date = new DateTime($row['checkout']);
                                            $checkinformat = $checkin_date->format('Y年m月d日');
                                            $checkoutformat = $checkout_date->format('Y年m月d日');
                                            $price = $row['price'];
                                            $format_price = number_format($price);
                                            ?>
                                            <div class="order_Item">
                                                <div class="order_Item_Summary">
                                                    <div class="order_Item_L"  style="height: 15.37vw;overflow: hidden; border-radius: 10%;">
                                                        <?php
                                                        $room = $row['room_name'];
                                                        $img_src = "";
                                                        $img_base_path = "./img/{$city}/{$row['hotel_name']}/{$room}/01";

                                                        foreach (['.png', '.jpg'] as $ext) {
                                                            $full_path = $img_base_path . $ext;

                                                            if (file_exists($full_path)) {
                                                                $img_src = $full_path;
                                                                break;
                                                            }
                                                        }

                                                        ?>
                                                        <img src="<?php echo $img_src; ?>" alt="" style="width: 100%;height: 100%;object-fit: cover;">
                                                        </div>
                                                    <div class="order_Item_M">
                                                        <div class="order_Item_HotelName"><?= $row['hotel_name'] ?></div>
                                                        <div class="order_Item_Hotel_OrderID">訂單編號：<?= $row['hotel_order_id'] ?></div>
                                                        <div class="order_Item_Hotel_OtherInfo">
                                                            <div class="order_Item_LiveDate"><?= $checkinformat ?>至<?= $checkoutformat ?></div>
                                                            <div class="order_Item_LivePeople"><?= $row['people'] ?>人</div>
                                                            <div class="order_Item_LiveDay"><?= $row['nights'] ?>晚</div>
                                                        </div>
                                                    </div>

                                                    <div class='order_Item_R'>
                                                        <div class=" order_Item_seeDetailbtn">管理或取消訂單</div>
                                                    </div>
                                                </div>


                                                <div class="order_Item_Detail">
                                                    <div class="order_Detail_Index">
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">訂單編號</div>
                                                            <div class="order_Detail_Item_info"><?= $row['hotel_order_id'] ?></div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">旅館地址</div>
                                                            <div class="order_Detail_Item_info"><?= htmlspecialchars($row['hotel_addr']) ?></div>
                                                        </div>
                                                        <div class="Date2Date">
                                                            <div class="order_Detail_Item">
                                                                <div class="order_Detail_Item_Title">入住日期</div>
                                                                <div class="order_Detail_Item_info"><?= $row['checkin'] ?></div>
                                                            </div>
                                                            <div class="Date2DateIcon">
                                                                <img src="./img/Date2DateIcon.png" alt="">
                                                            </div>
                                                            <div class="order_Detail_Item">
                                                                <div class="order_Detail_Item_Title">退房日期</div>
                                                                <div class="order_Detail_Item_info"><?= $row['checkout'] ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">入住人數</div>
                                                            <div class="order_Detail_Item_info"><?= $row['people'] ?>人</div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">入住幾晚</div>
                                                            <div class="order_Detail_Item_info"><?= $row['nights'] ?>晚</div>
                                                        </div>
                                                        <div class="order_Detail_Item">
                                                            <div class="order_Detail_Item_Title">總金額</div>
                                                            <div class="order_Detail_Item_info">$<?= $format_price ?></div>
                                                        </div>
                                                        <div class='BottomIndex'>
                                                            <button type="button" class="Cancelbtn" data-id="<?= $row['hotel_order_id'] ?>">取消這筆訂單</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        <?php endforeach;
                                        ?>
                                    </div>
                                <?php endforeach;
                                ?>
                            </div>
                        <?php endforeach;
                        ?>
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