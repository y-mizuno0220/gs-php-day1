<html>

<head>
    <meta charset="utf-8">
    <title>課題テンプレート</title>
</head>

<body>
    <form action="write.php" method="post">
        お名前: <input type="text" name="name">
        <br>
        出身: <input type="text" name="birthPlace">
        <br>
        Email: <input type="email" name="email">
        <br>
        休日に一番多い過ごし方は？
        <br>
        <label><input type="radio" name="holiday" value="home">家でじっとしている</label>
        <br>
        <label><input type="radio" name="holiday" value="outside">外出</label>
        <br>
        <label><input type="radio" name="holiday" value="study">勉強</label>
        <br>
        <label><input type="radio" name="holiday" value="work">仕事</label>
        <br>
        <label><input type="radio" name="holiday" value="other">その他</label>
        <br>
        理想の休日をひとことで: <input type="text" name="ideal">
        <input type="submit" value="送信">
    </form>
</body>

</html>
