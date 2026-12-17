<!-- <pre> -->
<?php
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES);
}
$lines = file('data/data.txt', FILE_IGNORE_NEW_LINES);
//var_dump($lines);
echo '<table>';
echo '<tr><th>日時</th><th>名前</th><th>出身</th><th>メール</th><th>多い過ごし方</th><th>理想の休日ひとこと</th></tr>';
foreach ($lines as $line) {
    $data = explode('/', $line);
    echo '<tr>';
    echo '<td>' . h($data[0]) . '</td>';
    echo '<td>' . h($data[1]) . '</td>';
    echo '<td>' . h($data[2]) . '</td>';
    echo '<td>' . h($data[3]) . '</td>';
    echo '<td>' . h($data[4]) . '</td>';
    echo '<td>' . h($data[5]) . '</td>';
    echo '</tr>';
}
echo '</table>';
?>
<a href="input.php">アンケートに答える</a> 
<!-- </pre> -->