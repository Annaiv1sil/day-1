<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>

<form method="POST">
    <div><label>ФИО: <input type="text" name="fio"></label></div>
    <div> <label>Возраст: <input type="number" name="age"></label></div>
    <div>
        <label>Любимый язык программирования:
            <select name="lang">
                <option value="PHP">PHP</option>
                <option value="Python">Python</option>
                <option value="JavaScript">JavaScript</option>
                <option value="C++">C++</option>
            </select>
        </label>
    </div>
    <div><label><input type="checkbox" name="agree"> Согласен на обработку данных</label></div>
    <button type="submit">Отправить</button>
</form>

<?php
//сбор и отправка данных
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = trim($_POST['fio'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);
//пошаговая проверка ошибок
    if ($fio === '' || $lang === '') {
        echo '<p style="color:red">Заполните все поля анкеты.</p>';
    } elseif ($age < 14) {
        echo '<p style="color:red">Возраст не указан или меньше 14 лет.</p>';
    } elseif (!$agree) {
        echo '<p style="color:red">Без согласия анкета не принимается</p>';
    } else { //вывод при успешной проверке
        $safeFio = htmlspecialchars($fio); //приводят текст в порядок
        $safeLang = htmlspecialchars($lang);
        echo "<div style='border: 1px solid #000; padding: 10px; margin-top: 15px;'>";
        echo "<h3>Анкета принята!</h3>";
        echo "<p>Имя: $safeFio</p>";
        echo "<p>Возраст: $age</p>";
        echo "<p>Любимый язык: $safeLang</p>";
        if ($lang === 'PHP') {
            echo "<p>Отличный выбор!</p>";
        }
        echo "</div>";
    }
}
?>
</body>
</html>
