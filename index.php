<?php
session_start();
$isLogin = "";
if (!isset($_SESSION['user'])) {
    $isLogin = "登入";
} else {
    $isLogin = htmlspecialchars($_SESSION['user']);
    $username = $_SESSION['user'];
}

include("th_conn.php");
//顯示4筆
$pageRow_records = 4;
$num_pages = 1;
if (isset($_GET['page'])) {
    $num_pages = $_GET['page'];
}
$startRow_records = ($num_pages - 1) * $pageRow_records;
$sql_query = "SELECT * FROM hotel_basic_info";
$sql_query_limit = $sql_query . " LIMIT {$startRow_records}, {$pageRow_records}";
$all_result = $db_link->query($sql_query);
$result = $db_link->query($sql_query_limit);
//擷取查詢結果比數(num_rows)
$total_records = $all_result->num_rows;
$total_pages = ceil($total_records / $pageRow_records);

$taipei_query = "SELECT * FROM hotel_basic_info WHERE hotel_city = '台北' LIMIT 4";
$taipei_result = $db_link->query($taipei_query);

$taoyuan_query = "SELECT * FROM hotel_basic_info WHERE hotel_city = '桃園' LIMIT 4";
$taoyuan_result = $db_link->query($taoyuan_query);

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
    <div class="page" id="HomePage">
        <div id="wrapper">
            <header>
                <div class="container">
                    <div class="logo_H" style="margin-right:35.625vw;">
                        <img src="./img/logo_noP.png" alt="">
                    </div>
                </div>
                <nav class="menu" style="margin-right:2.9vw;">
                    <ul>
                        <li class="focusmenu"><a href="#">首頁</a></li>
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
                <?php }  ?>
                <!-- if<php 有資料 登入成功 顯示名字，否則顯示登入> -->
            </header>
            <div id="main">
                <div class="container">
                    <form action="Search.php" method="get">
                        <div class="SearchBox">
                            <div class="SearchBox_Index" id="SearchBox_Index_Place">
                                <label for="location">地點</label>
                                <select id="location" name="location" required>
                                    <option value="">請選擇地點</option>
                                    <option value="台北">台北</option>
                                    <option value="新北">新北</option>
                                    <option value="桃園">桃園</option>
                                    <option value="台中">台中</option>
                                    <option value="台南">台南</option>
                                    <option value="高雄">高雄</option>
                                    <option value="台東">台東</option>
                                </select>
                            </div>
                            <div class="SearchBox_Index" id="SearchBox_Index_InD" style="width: 31.625vw;">
                                <label for="checkin">入住/退房</label>
                                <input type="date" id="checkindate" name="checkin" placeholder="請選擇日期">
                            </div>
                            <!-- <div class="SearchBox_Index" id="SearchBox_Index_OutD">
                                <label for="checkout">退房</label>
                                <input type="date" id="checkout" name="checkout">
                            </div> -->
                            <div class="SearchBox_Index" id="SearchBox_Index_People">
                                <label for="people">人數</label>
                                <input type="number" id="people" name="people">
                            </div>

                            <div class="SearchBox_Index" id="SearchBox_Index_Start">
                                <div class="SearchIcon" style="cursor: pointer;">
                                    <img src="./img/searchicon.png" alt="搜尋">
                                </div>
                                <input type="hidden" name="action" value="SearchStart">
                            </div>
                        </div>
                    </form>
                    <div class="ShowHotel">
                        <div class="ShowHotel_header">
                            <div class="ShowHotel_title">房屋推薦</div>
                            <div class="ShowHotel_nav">
                                <?php
                                // 保證頁碼不超出範圍
                                $prev_page = max(1, $num_pages - 1);
                                $next_page = min($total_pages, $num_pages + 1); // 假設 $total_pages 是總頁數
                                ?>
                                <button class="prev-btn">
                                    <a href="index.php?page=<?php echo $prev_page; ?>">
                                        <img src="./img/GoLeftIcon.png" alt="">
                                    </a>
                                </button>

                                <button class="next-btn">
                                    <a href="index.php?page=<?php echo $next_page; ?>">
                                        <img src="./img/GoRightIcon.png" alt="">
                                    </a>
                                </button>
                            </div>
                        </div>

                        <div class="ShowHotel_list">

                            <?php
                            while ($row_result = $result->fetch_assoc()) {
                                $city = $row_result['hotel_city'];
                                $name = $row_result['hotel_name'];
                                $base_path = "./img/$city/$name/recommend";

                                $img_src = ""; // 預設圖片路徑

                                foreach (['.jpg', '.png'] as $ext) {
                                    if (file_exists($base_path . $ext)) {
                                        $img_src = $base_path . $ext;
                                        break;
                                    }
                                }

                                echo "<div class='ShowHotel_item'>
                                            <a href='HotelDetal.php?hotel_id=" . $row_result['hotel_id'] . "'>
                                            <div class='ShowHotel_img' style='height: 17.187vw;overflow: hidden; border-radius: 10%;'><img src='$img_src' alt='' style='width: 100%;height: 100%;object-fit: cover;'/>
                                            </div></a>
                                            <div class='ShowHotel_name'>{$row_result['hotel_name']}</div>
                                    </div>";
                            }
                            ?>

                            <!-- <div class="ShowHotel_item">
                                <a href='HotelDetal.php?hotel=台糖台北會館'>
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room0_2.png" alt="" />
                                </div></a>
                                <div class="ShowHotel_name">台糖台北會館</div>
                            </div> -->
                            <!-- 
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room1_0.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">捷絲旅西門町店</div>
                            </div>
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room0_2.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">台糖台北會館</div>
                            </div>
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room1_0.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">捷絲旅西門町店</div>
                            </div>
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room1_0.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">捷絲旅西門町店</div>
                            </div>
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room0_2.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">台糖台北會館</div>
                            </div>
                            <div class="ShowHotel_item">
                                <div class="ShowHotel_img">
                                    <img src="./img/Hotel_Room1_0.png" alt="" />
                                </div>
                                <div class="ShowHotel_name">捷絲旅西門町店</div>
                            </div> -->
                        </div>
                    </div>
                    <!-- 台北 -->
                    <div class="ShowHotel">
                        <div class="ShowHotel_header">
                            <div class="ShowHotel_title">台北屋源</div>
                            <div class="ShowHotel_nav">
                                <button class="prev-btn"><img src="./img/GoLeftIcon.png" alt=""></button>
                                <button class="next-btn"><img src="./img/GoRightIcon.png" alt=""></button>
                            </div>
                        </div>

                        <div class="ShowHotel_list">
                            <?php
                            while ($row_result = $taipei_result->fetch_assoc()) {
                                $city = $row_result['hotel_city'];
                                $name = $row_result['hotel_name'];
                                $base_path = "./img/$city/$name/recommend";

                                $img_src = ""; // 預設圖片路徑

                                foreach (['.jpg', '.png'] as $ext) {
                                    if (file_exists($base_path . $ext)) {
                                        $img_src = $base_path . $ext;
                                        break;
                                    }
                                }

                                echo "<div class='ShowHotel_item'>
                                            <a href='HotelDetal.php?hotel_id=" . $row_result['hotel_id'] . "'>
                                            <div class='ShowHotel_img' style='height: 17.187vw;overflow: hidden; border-radius: 10%;'><img src='$img_src' alt='' style='width: 100%;height: 100%;object-fit: cover;'/>
                                            </div></a>
                                            <div class='ShowHotel_name'>{$row_result['hotel_name']}</div>
                                    </div>";
                            }
                            ?>
                        </div>
                    </div>
                    <!-- 桃園 -->
                    <div class="ShowHotel">
                        <div class="ShowHotel_header">
                            <div class="ShowHotel_title">桃園屋源</div>
                            <div class="ShowHotel_nav">
                                <button class="prev-btn"><img src="./img/GoLeftIcon.png" alt=""></button>
                                <button class="next-btn"><img src="./img/GoRightIcon.png" alt=""></button>
                            </div>
                        </div>

                        <div class="ShowHotel_list">
                            <?php
                            while ($row_result = $taoyuan_result->fetch_assoc()) {
                                $city = $row_result['hotel_city'];
                                $name = $row_result['hotel_name'];
                                $base_path = "./img/$city/$name/recommend";

                                $img_src = ""; // 預設圖片路徑

                                foreach (['.jpg', '.png'] as $ext) {
                                    if (file_exists($base_path . $ext)) {
                                        $img_src = $base_path . $ext;
                                        break;
                                    }
                                }

                                echo "<div class='ShowHotel_item'>
                                            <a href='HotelDetal.php?hotel_id=" . $row_result['hotel_id'] . "'>
                                            <div class='ShowHotel_img' style='height: 17.187vw;overflow: hidden; border-radius: 10%;'><img src='$img_src' alt='' style='width: 100%;height: 100%;object-fit: cover;'/>
                                            </div></a>
                                            <div class='ShowHotel_name'>{$row_result['hotel_name']}</div>
                                    </div>";
                            }
                            ?>
                        </div>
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