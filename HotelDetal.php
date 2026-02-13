<?php
session_start();
$username = $_SESSION['user']?? null;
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
// $checkout = $_GET['checkout']||"";
$people =  isset($_GET['people'])?$_GET['people']:'';
$room_id = isset($_GET['room'])?$_GET['room']:'';
include("th_conn.php");
$sql_select = "SELECT hotel_name,hotel_city,hotel_addr,hotel_phone,hotel_introduction,hotel_rules FROM hotel_basic_info WHERE hotel_id=?";
$stmt = $db_link->prepare($sql_select);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$stmt->bind_result($hotel_name, $hotel_city, $hotel_addr, $hotel_phone, $hotel_introduction, $hotel_rules);
$stmt->fetch();
$stmt->close();
//處理飯店規範
$rawRule = $hotel_rules;
$pattern = '/(入住和退房|入住方式|餐飲|停車場|寵物|年齡限制)：([\s\S]*?)(?=(?:\r?\n)?(入住和退房|入住方式|餐飲|停車場|寵物|年齡限制)：|$)/u';
preg_match_all($pattern, $rawRule, $matches, PREG_SET_ORDER);

$ruleSections = [];
foreach ($matches as $match) {
    $title = trim($match[1]);
    $content = trim($match[2]);
    $ruleSections[] = [
        'title' => $title,
        'content' => $content
    ];
}
$base_path = "./img/{$hotel_city}/{$hotel_name}/封面圖";
$cover_img = "";
foreach (['.jpg', '.png', '.jpeg', '.webp'] as $ext) {
    if (file_exists("{$base_path}{$ext}")) {
        $cover_img = "{$base_path}{$ext}";
        break;
    }
}
//房型
$sql_select2 = "SELECT room_name,room_price_id FROM room_price WHERE hotel_id=?";
$stmt2 = $db_link->prepare($sql_select2);
$stmt2->bind_param("i", $hotel_id);
$stmt2->execute();
$room_result = $stmt2->get_result();
$stmt2->close();

while ($row = $room_result->fetch_assoc()) {
    $room_types[] = $row;
}



//設施
$sql_select3 = "SELECT f.facility_id, f.facility_name, f.parent_id
FROM hotel_facilities hf
JOIN facilities f ON hf.facility_id = f.facility_id
WHERE hf.hotel_id = ?
ORDER BY f.parent_id, f.facility_id";

$stmt3 = $db_link->prepare($sql_select3);
$stmt3->bind_param("i", $hotel_id);
$stmt3->execute();
$result = $stmt3->get_result();

$facilities = [];
while ($row = $result->fetch_assoc()) {
    $facilities[] = $row;
}

$parent_ids = [];
foreach ($facilities as $f) {
    if (!empty($f['parent_id']) && $f['parent_id'] != '0') {
        $parent_ids[$f['parent_id']] = true;
    }
}

$parent_ids_quoted = array_map(function ($id) {
    return "'" . $id . "'";
}, array_keys($parent_ids));

$parent_ids_list = implode(',', $parent_ids_quoted);

$parent_names = [];
if ($parent_ids_list) {
    $sql2 = "SELECT facility_id, facility_name FROM facilities WHERE facility_id IN ($parent_ids_list)";
    $result2 = $db_link->query($sql2);
    if ($result2) {
        while ($row2 = $result2->fetch_assoc()) {
            $parent_names[$row2['facility_id']] = $row2['facility_name'];
        }
        $result2->free();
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
    <div class="page" id="HotelDetalPage">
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
                    <div class="Hotel_TitleImg">
                        <img src="<?php echo $cover_img; ?>" alt="" style="height: 35vh;">
                    </div>
                    <nav class="HotelDetal_Menu">
                        <ul>
                            <li><a href="#HotelDetal">總覽</a></li>
                            <li><a href="#Hotel_Introduce">資訊&房價</a></li>
                            <li><a href="#Hotel_Facility">設施</a></li>
                            <li><a href="#Hotel_Rule">住宿規定</a></li>
                            <li><a href="">注意事項</a></li>
                            <li><a href="#Hotel_Comment">評價</a></li>
                        </ul>
                        <hr>
                    </nav>
                    <div id="HotelDetal">
                        <div class="Hotel_Name"><?php echo $hotel_name; ?></div>
                        <div class="Hotel_Address">
                            <div class="PlaceMark"><img src="./img/PlaceMark.png" alt=""></div>
                            <div><?php echo $hotel_addr; ?></div>
                        </div>
                        <div class="Hotel_Room" style="flex-wrap: wrap;">
                            <?php foreach ($room_types as $index => $room): ?>
                                <?php
                                $img_src = "";
                                $img_base_path = "./img/{$hotel_city}/{$hotel_name}/{$room['room_name']}/01";

                                foreach (['.png', '.jpg'] as $ext) {
                                    $full_path = $img_base_path . $ext;

                                    if (file_exists($full_path)) {
                                        $img_src = $full_path;
                                        break;
                                    }
                                }

                                ?>
                                <div class="Hotel_Room_Index" id="Hotel_Room<?= $index ?>">
                                    <div class="Hotel_Room_Img" style="height: 17.187vw;overflow: hidden; border-radius: 10%;">
                                        <img src="<?php echo $img_src; ?>" alt="" style="width: 100%;height: 100%;object-fit: cover;">
                                    </div>
                                    <div><?php echo $room['room_name']; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="Hotel_Introduce">
                            <div class="HotelDetal_Title">旅館簡介</div>
                            <div class="Hotel_Introduce_Index">
                                <br>
                                <?php echo $hotel_introduction; ?>
                            </div>
                        </div>
                        <div id="Hotel_Facility">
                            <div class="HotelDetal_Title">設施服務</div>
                            <?php
                            $grouped = [];
                            foreach ($facilities as $facility) {
                                $parent_id = $facility['parent_id'] ?: '0';
                                $grouped[$parent_id][] = $facility;
                            }
                            foreach ($grouped as $parent_id => $child_facilities) {

                                $parent_title = ($parent_id == '0') ? '其他設施' : ($parent_names[$parent_id] ?? '未分類');

                                echo '<div class="Hotel_Facility_Item">';
                                echo '<div class="Hotel_Facility_Item_Title">' . htmlspecialchars($parent_title) . " | </div>";
                                echo '<ul>';
                                foreach ($child_facilities as $facility) {
                                    echo '<li>';
                                    echo '<span class="FacilityIcon"><img src="./img/FacilityIcon.png" alt=""></span>';
                                    echo '<span class="label">' . htmlspecialchars($facility['facility_name']) . '</span>';
                                    echo '</li>';
                                }
                                echo '</ul>';
                                echo '</div>';
                            }
                            ?>
                        </div>
                        <div id="Hotel_Rule">
                            <div class="HotelDetal_Title">住宿規定</div>
                            <div class="Hotel_Rule_Index">
                                <?php foreach ($ruleSections as $section): ?>
                                    <div class="Hotel_Rule_Item">
                                        <div class="Hotel_Rule_Item_Title"><?= htmlspecialchars($section['title']) ?></div>
                                        <div>
                                            <?php
                                            if ($section['title'] === '入住方式' && preg_match_all('/\d+\.(.+?)。/u', $section['content'], $items)) {
                                                echo '<ul>';
                                                foreach ($items[1] as $item) {
                                                    echo '<li>' . htmlspecialchars(trim($item)) . '</li>';
                                                }
                                                echo '</ul>';
                                            } else {
                                                echo nl2br(htmlspecialchars($section['content']));
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div id="Hotel_Comment">
                            <div class="TotalComment">
                                <div class="TotalComment_Left">
                                    <div>
                                        <?php echo $hotel_name; ?> 真實旅客評鑑
                                    </div>
                                    <div class="Total_Rating">
                                        <div class="RatingScore">
                                            <div class="StarImg">
                                                <img src="./img/Star.png" alt="">
                                            </div>
                                            <span class="score">4.1/5分</span>
                                        </div>
                                        <div class="recommend">
                                            <span class="percent">94%</span> 的人推薦
                                        </div>
                                    </div>
                                </div>
                                <div class="TotalComment_Right">
                                    <div class="CategoryScoreBox">
                                        <div class="Category_Score">4.6</div>
                                        <div class="Category_Item">地點</div>
                                    </div>
                                    <div class="CategoryScoreBox">
                                        <div class="Category_Score">4</div>
                                        <div class="Category_Item">整潔</div>
                                    </div>
                                    <div class="CategoryScoreBox">
                                        <div class="Category_Score">4.1</div>
                                        <div class="Category_Item">服務</div>
                                    </div>
                                    <div class="CategoryScoreBox">
                                        <div class="Category_Score">3.7</div>
                                        <div class="Category_Item">設施</div>
                                    </div>
                                </div>
                            </div>
                            <div class="PersonalComment">
                                <div class="PersonalComment_L">
                                    <div class="Live_P">黃先生</div>
                                    <div class="D">2025年05月入住</div>
                                </div>
                                <div class="PersonalComment_M">
                                    <div class="Peraonal_Score"><span class="Peraonal_Score_Num">5.0</span>超讚</div>
                                    <div>地點位置絕佳！房間舒適度極高！超大空間！早餐十分美味！值得再訪留宿的飯店！</div>
                                </div>
                                <div class="PersonalComment_R">
                                    評鑑於：2025年05月21日
                                </div>

                            </div>
                            <div class="PersonalComment">
                                <div class="PersonalComment_L">
                                    <div class="Live_P">陳小姐</div>
                                    <div class="D">2025年02月入住</div>
                                </div>
                                <div class="PersonalComment_M">
                                    <div class="Peraonal_Score"><span class="Peraonal_Score_Num">5.0</span>超讚</div>
                                    <div>值得再訪留宿的飯店！</div>
                                </div>
                                <div class="PersonalComment_R">
                                    評鑑於：2025年03月01日
                                </div>

                            </div>

                        </div>
                    </div>
                    <form action="Checkout.php" method="get" id="">
                        <div class="SearchRoom">
                            <div class="SearchRoom_header">搜尋</div>
                            <div class="SearchRoom_Index">
                                <div class="SearchRoom_Index_Inpu1">
                                    <div class="SearchRoom_Index_InputBox" id="SearchRoom_Index_InputBox_L" style="border-radius:5.125vw ;width: 25.9vw;">
                                        <label for="checkin">入住</label>
                                        <input type="text" name="checkin" id="checkindate" value="<?php echo $checkin_date . " to " . $checkout_date; ?>" required>
                                    </div>
                                    <!-- <div class="SearchRoom_Index_InputBox" id="SearchRoom_Index_InputBox_R">
                                        <label for="">退房</label>
                                        <input type="date" name="checkout" id="checkout" value="<?php echo $checkout; ?>" required>
                                    </div> -->
                                </div>
                                <div class="SearchRoom_Index_Inpu2">
                                    <div class="SearchRoom_Index_InputBox">
                                        <label for="">房型 </label>
                                        <select id="location" name="location" required>
                                            <option value="">請選擇房型</option>
                                         
                                            <?php foreach ($room_types as $room): ?>
                                                <option value="<?php echo $room['room_price_id']; ?>"
                                                    <?php  
                                                    if ((string)$room['room_price_id'] === (string)$room_id) echo 'selected'; ?>>
                                                    <?php echo $room['room_name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="SearchRoom_Index_Inpu3">
                                    <div class="SearchRoom_Index_InputBox">
                                        <label for="people">人數</label>
                                        <input type="number" name="people" value="<?php echo $people; ?>">
                                    </div>
                                </div>

                                <input type="hidden" name="hotel_id" value="<?php echo $_GET['hotel_id']; ?>"> 
                                <input type="hidden" name="action" value="booking">
                                <input class="bookingbtn" type="submit" name="btnSMT" value="預定">
                            </div>
                        </div>
                    </form>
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