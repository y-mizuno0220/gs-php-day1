<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>休日の過ごし方アンケート</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>休日の過ごし方アンケート</h1>

        <form action="write.php" method="post">

            <div class="field">
                <label class="field-title" for="name">お名前</label>
                <input type="text" name="name" id="name">
            </div>

            <div class="field">
                <label class="field-title" for="birthPlace">出身</label>
                <input type="text" name="birthPlace" id="birthPlace">
            </div>

            <div class="field">
                <label class="field-title" for="email">Email</label>
                <input type="email" name="email" id="email">
            </div>

            <div class="field">
                <p class="field-title">休日に一番多い過ごし方は？</p>
                <div class="choices">
                    <label><input type="radio" name="holiday" value="home">家でじっとしている</label>
                    <label><input type="radio" name="holiday" value="outside">外出</label>
                    <label><input type="radio" name="holiday" value="study">勉強</label>
                    <label><input type="radio" name="holiday" value="work">仕事</label>
                    <label><input type="radio" name="holiday" value="other">その他</label>
                </div>
            </div>

            <div class="field">
                <label class="field-title" for="ideal">理想の休日をひとことで</label>
                <input type="text" name="ideal" id="ideal">
            </div>

            <input type="submit" value="送信">

        </form>
    </div>
</body>

</html>