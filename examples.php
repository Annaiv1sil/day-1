<?php
#Пример 1
$name = "  аННа ИваНоВа  ";
$name = trim($name);                       
$name = mb_strtolower($name);        
$name = mb_convert_case($name, MB_CASE_TITLE); 
echo "Имя: $name";
echo "Длина имени: " . mb_strlen($name) . " символов";
echo "Инициалы: " . mb_substr($name, 0, 1) . ".";
#Пример 2
$review = "Товар ужасный, доставка ужасная!";
$clean = str_replace("ужасн", "отличн", $review);
echo $clean . "";   // "Товар отличный, доставка отличная!"
$card = "4276123456789012";
$masked = str_repeat("*", 12) . mb_substr($card, -4);
echo $masked . "<br>";   // ************9012
#Пример 3
$marks = [5, 4, 3, 5, 2, 4, 5, 3, 4];
$count = count($marks);
$avg   = array_sum($marks) / $count;
echo "Оценок: $count";
echo "Средний балл: " . round($avg, 2) . "";
echo "Лучшая: " . max($marks) . ", худшая: " . min($marks) . "";
if (in_array(2, $marks)) {
    echo "В классе есть двойки!";
}
rsort($marks);
echo "По убыванию: " . implode(", ", $marks) . "<br>";
#Пример 4
$input = "яблоко,груша,банан,апельсин";
$fruits = explode(",", $input);   // разрезали строку в массив
echo "Фруктов: " . count($fruits) . "";
$fruits[] = "киви";              // добавили элемент
sort($fruits);                    // отсортировали по алфавиту
$list = implode(" | ", $fruits);
echo $list . "<br>";   // апельсин | банан | груша | киви |
#Пример 5
$dice = rand(1, 6);                    // случайное число от 1 до 6
echo "На кубике выпало: $dice";
$price = 199.99;
echo "Округление: " . round($price) . "";      // 200
echo "Вверх: " . ceil($price) . ", вниз: " . floor($price) . "";
echo "Сегодня: " . date("d.m.Y") . "";
echo "Время: " . date("H:i") . "";
// Собственная функция: объявляем один раз — вызываем много раз
function square($x) {
    return $x * $x;
}
echo "Квадрат 9: " . square(9);
?>
