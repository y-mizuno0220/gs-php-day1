<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>回答一覧｜休日の過ごし方アンケート</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container wide">
        <h1>みんなの回答</h1>
<?php
ini_set('display_errors', 1); 
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES);
}
$lines = file('data/data.txt', FILE_IGNORE_NEW_LINES);
$holidayNames = [
    'home'    => '家でじっとしている',
    'outside' => '外出',
    'study' => '勉強',
    'work' => '仕事',
    'other' => 'その他',
    '未設定' => '未設定',

];


echo '<table>';
echo '<tr><th>日時</th><th>名前</th><th>出身</th><th>メール</th><th>多い過ごし方</th><th>理想の休日ひとこと</th></tr>';
foreach ($lines as $line) {
    $data = explode('/', $line);
    echo '<tr>';
    echo '<td>' . h($data[0]) . '</td>';
    echo '<td>' . h($data[1]) . '</td>';
    echo '<td>' . h($data[2]) . '</td>';
    echo '<td>' . h($data[3]) . '</td>';
    echo '<td>' . h($holidayNames[$data[4]]?? '未設定') . '</td>';
    echo '<td>' . h($data[5]) . '</td>';
    echo '</tr>';
}
echo '</table>';
?>
<a href="input.php">アンケートに答える</a> 
    </div>
</body>

</html>