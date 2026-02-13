<?php
session_start();
session_unset(); // 清空所有 session 變數
session_destroy(); // 銷毀 session

// 導回登入頁面或首頁
header("Location: index.php");
exit;
?>