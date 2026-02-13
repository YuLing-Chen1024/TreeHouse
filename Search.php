<?php
session_start();
$username = $_SESSION['user'];
$isLogin = "";
if (!isset($_SESSION['user'])) {
    $isLogin = "登入";
} else {
    $isLogin = htmlspecialchars($_SESSION['user']);
}
$location = $_GET['location'];
$people = $_GET['people'];
$checkin = $_GET['checkin'] ?? '';
$checkin_date = '';
$checkout_date = '';
if (strpos($checkin, ' to ') !== false) {
    list($checkin_date, $checkout_date) = explode(' to ', $checkin);
}

include("th_conn.php");
if (!empty($location)) {
    $stmt = $db_link->prepare("
        SELECT h.hotel_name, r.room_name,r.room_price_id, r.price,r.hotel_id
        FROM hotel_basic_info h
        JOIN room_price r ON h.hotel_id = r.hotel_id
        WHERE h.hotel_city = ?
    ");
    $stmt->bind_param("s", $location);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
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
    <div class="page" id="SearchPage">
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
                    <form action="Search.php" method="get" id="searchForm">
                        <div class="SearchBox">
                            <div class="SearchBox_Index" id="SearchBox_Index_Place">
                                <label for="location">地點</label>
                                <select id="location" name="location" required>
                                    <option value="">請選擇地點</option>
                                    <option value="台北" <?php if ($location == '台北') echo 'selected'; ?>>台北</option>
                                    <option value="新北" <?php if ($location == '新北') echo 'selected'; ?>>新北</option>
                                    <option value="桃園" <?php if ($location == '桃園') echo 'selected'; ?>>桃園</option>
                                    <option value="台中" <?php if ($location == '台中') echo 'selected'; ?>>台中</option>
                                    <option value="台南" <?php if ($location == '台南') echo 'selected'; ?>>台南</option>
                                    <option value="高雄" <?php if ($location == '高雄') echo 'selected'; ?>>高雄</option>
                                    <option value="台東" <?php if ($location == '台東') echo 'selected'; ?>>台東</option>
                                </select>
                            </div>
                            <div class="SearchBox_Index" id="SearchBox_Index_InD" style="width: 31.625vw;">
                                <label for="checkin">入住/退房</label>
                                <input type="text" id="checkindate" name="checkin" placeholder="請選擇日期" value="<?php echo $checkin_date." to ".$checkout_date; ?>">
                            </div>
                            <!-- <div class="SearchBox_Index" id="SearchBox_Index_OutD">
                                <label for="checkout">退房</label>
                                <input type="date" id="checkout" name="checkout" value="<?php echo $checkout; ?>">
                            </div> -->
                            <div class="SearchBox_Index" id="SearchBox_Index_People">
                                <label for="people">人數</label>
                                <input type="number" id="people" name="people" value="<?php echo $people; ?>">
                            </div>

                            <div class="SearchBox_Index" id="SearchBox_Index_Start">
                                <div class="SearchIcon" style="cursor: pointer;">
                                    <img src="./img/searchicon.png" alt="搜尋">
                                </div>
                                <input type="hidden" name="action" value="SearchStart">
                            </div>
                        </div>
                    </form>
                    <div class="SearchResult">
                        <?php
                        while ($row = $result->fetch_assoc()) {
                            $price=$row['price'];
                            $format_price= number_format($price);
                            $img_src = "";
                            $img_base_path = "./img/{$location}/{$row['hotel_name']}/{$row['room_name']}/01";

                            foreach (['.png', '.jpg'] as $ext) {
                                $full_path = $img_base_path . $ext;
                                
                                if (file_exists($full_path)) {
                                    $img_src = $full_path;
                                    break;
                                }
                            }

                            echo "<div class='SearchResult_Item'>
                            <div class='SearchResult_Item_Img' style='height: 17.187vw;overflow: hidden; border-radius: 10%;'><img src='$img_src' alt='' style='width: 100%;height: 100%;object-fit: cover;'/></div>
                            <div class='SearchResult_Item_Text'><div class='SearchResult_Item_Text_HM'>" . $row['hotel_name'] . "</div><div class='SearchResult_Item_Text_HR'>" . $row['room_name'] . "</div>
                            </div>
                            <div class='SearchResult_Item_Cost'><span>TWD</span>" . $format_price . "</div>
                            <div class='SearchResult_Item_Bookbtn'>
                                <button><a href='HotelDetal.php?hotel_id=".$row['hotel_id']."&checkin=".$checkin."&people=".$people."&room=". $row['room_price_id']."'>預訂</a></button>
                            </div>
                        </div>";
                        }
                        ?>
                    </div>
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