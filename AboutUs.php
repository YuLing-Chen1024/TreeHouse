<?php 
session_start();
$username = $_SESSION['user'];
$isLogin = "";
if (!isset($_SESSION['user'])) {
    $isLogin = "登入";
} else {
    $isLogin = htmlspecialchars($_SESSION['user']);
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
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous">
    </script>
    <style>
        .about-page {
            font-family: '微軟正黑體', sans-serif;
            color: #333;
            padding-bottom: 60px;
            line-height: 1.8;
        }

        .hero-banner {
            position: relative;
            width: 100%;
            height: 700px;
            overflow: hidden;
        }

        .hero-blur-layer {
            background-image: url('./img/banner.png');
            background-size: cover;
            background-position: center;
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 1;
            transition: filter 0.5s ease;
            filter: blur(0px);
        }

        .hero-banner.scrolled .hero-blur-layer {
            filter: blur(6px);
        }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #111;
            z-index: 2;
        }

        .hero-text h1 {
            font-size: 28px;
            margin: 0;
            color: white;
            font-weight: bold;
        }

        .hero-text p {
            font-size: 14px;
            color: white;
            margin-top: 8px;
        }



        .about-section {
            padding: 40px 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .about-section h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .green-bar {
            display: inline-block;
            width: 6px;
            height: 24px;
            background-color: #4CAF50;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="page" id="AboutUsPage">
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
                        <li class="focusmenu"><a href="./AboutUs.php">關於我們</a></li>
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

            <main class="about-page container">

                <!-- Hero Image 區塊 -->
                <section class="hero-banner">
                    <div class="hero-blur-layer"></div> <!-- ✅ 僅靠 background-image -->
                    <div class="hero-text">
                        <h1>關於我們</h1>
                        <p>ABOUT US</p>
                    </div>
                </section>



                <!-- 團隊理念區塊 -->
                <section class="about-section">
                    <h2><span class="green-bar"></span>團隊創建理念</h2>
                    <p>
                        在台灣，每年有數千萬份一次性備品（如牙刷、牙膏、梳子等）被旅宿業者採購與丟棄，這些看似「理所當然」的服務，其實對環境造成了長遠而隱性的負擔。除此之外，頻繁更換的床單毛巾、大量使用的洗劑與用水，也進一步加劇水資源與能源的浪費。<br><br>

                       <strong>我們相信，旅行不該只是消費與享受，也可以是一種對環境友善的選擇。</strong><br><br>

                        因此，我們創立了「Treehouse」，一個以推廣綠色旅宿為目標的平台。這裡不只是訂房網站，而是一個幫助使用者了解 <strong>什麼是環保旅館、這些旅館如何實踐永續原則</strong>，並且讓你可以快速找到這些旅宿、安心預訂、實際行動支持環保。<br><br>

                        我們期許每一次的選擇，都能為地球減少一分負擔，讓更多人把「綠色住宿」當作旅行的第一選項。
                    </p>
                </section>

                <!-- 差異區塊 -->
                <section class="about-section">
                    <h2><span class="green-bar"></span>一般旅館與環保旅館的差異</h2>
                    <p>
                        多數人對旅館的印象，往往是備品齊全、每天更換毛巾與床單的貼心服務，卻少有人注意到，這些「理所當然」的安排，其實也是資源浪費與環境負擔的來源。<br><br>

                        一般旅館為了追求便利與標準化，習慣主動提供一次性盥洗用品，例如牙刷、刮鬍刀、浴帽等；每位旅客退房後，床單與毛巾無論是否使用過，通常也會被全部更換與清洗。這些日積月累的消耗，造成大量的水電浪費與廢棄物產生。<br><br>

                        相比之下，<strong>環保旅館更重視永續與責任</strong>。它們鼓勵旅客自備個人用品，減少一次性資源的使用；床單與毛巾則採取「按需更換」，以減少不必要的清洗與排放。在硬體設計上，環保旅館也往往選用節能燈具、節水設備，並致力於垃圾減量與分類。同時，部分旅館甚至透過建材選擇、採光設計、綠化空間等方式，從根本實踐綠色理念。<br><br>

                        環保旅館的核心不僅在於「少浪費」，更希望讓每一次的住宿行為，都成為對環境友善的一小步。對旅客來說，選擇這樣的旅宿，不只是負責任的消費，更是一份對未來的支持與承諾。
                    </p>
                </section>
            </main>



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
    <script>
    $(window).on("scroll", function () {
        if ($(window).scrollTop() > 10) {
            $(".hero-banner").addClass("scrolled");
        } else {
            $(".hero-banner").removeClass("scrolled");
        }
    });
</script>

</body>

</html>