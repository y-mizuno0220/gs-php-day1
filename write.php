<?php

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

$name = $_POST['name'];
$birthPlace = $_POST['birthPlace'];
$email = $_POST['email'];
$ideal = $_POST['ideal'];
$holiday = $_POST['holiday'] ?? '未設定';
$date = date('Y年m月d日 H:i:s');
$str = $date . '/' . $name . '/' . $birthPlace . '/' . $email . '/' . $holiday . '/' . $ideal;


file_put_contents('data/data.txt', $str . PHP_EOL, FILE_APPEND);
?>
送信しました
<a href="read.php">一覧を見る</a> 