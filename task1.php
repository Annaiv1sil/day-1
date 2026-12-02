<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Генератор таблицы умножения</title>
</head>
<body>
<form method="GET">
    <select name="n">
        <?php for ($k = 2; $k <= 9; $k++): ?>
            <option value="<?= $k ?>"><?= $k ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>
<?php
//проверка отправки формы,  получение числа и вывод заголовка
if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];
    echo "<h2>Таблица умножения на $n</h2>";
    echo "<table border='1'>";
    for ($i = 1; $i <= 10; $i++) {
        $res = $n * $i;
        if ($res % 2 == 0) {
            echo "<tr style='background:#98FB98'><td>$n × $i</td><td>$res</td></tr>";
        } else {
            echo "<tr><td>$n × $i</td><td>$res</td></tr>";
        }
    }
    echo "</table>";
} else {
    echo '<p>Выберите число и нажмите "Показать"</p>';
}
?>
</body>
</html>
