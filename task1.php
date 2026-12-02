<?php
#переменные и вывод данных
echo "Задание 1. переменные и вывод данных" . "<br>";
$name = "Aннa";
$age = 19;
$avg = 4.1;
$college = "ЧРТ";
$isStudent = true;
echo "Меня зовут" . $name . "<br>";
echo "Я учусь в " . $college . "<br>";
echo "Мне $age лет" . "<br>";
echo 'Средний балл: ' . $avg . "<br>";
#арифметические операторы
echo "Задание 2. арифметические операторы" . "<br>";
$price = 100;
$count = 5;
$total = $price * $count;
$discount = $total * 0.10;
$toPay = $total - $discount;
echo "Сумма: $total руб." . "<br>";
echo "Скидка: $discount руб." . "<br>";
echo "К оплате: $toPay" . "<br>";
echo "Остаток от деления 7 на 3:" . (7 % 3) . "<br>";
#условные операторы
echo "Задание 3. условные операторы" . "<br>";
$points = 50;
if ($points >= 90){
    $grade = "5 (отлично)";
} elseif ($points >= 75){
    $grade = "4 (хорошо)";
} elseif ($points >= 50){
    $grade = "3 (удовлетварительно)";
} else{
    $grade = "2 (неудовлетварительно)";
}
echo "Баллы: $points. Оценка: $grade" . "<br>";
# циклы for и while
echo "Задание 4. циклы for и while" . "<br>";
$n = 7;
for($i = 1; $i<=10; $i++){
    $res = $n * $i;
    echo "$n * $i = $res" . "<br>";
}
# сумма чисел через while
echo "Задание 5. сумма чисел через while" . "<br>";
$sum = 0;
$i = 1;
while ($i <=100){
    $sum +=$i;
    $i++;
}
echo "Сумма чисел от 1 до 100: $sum". "<br>";
# Самостоятельное задание 1 - конвеер валют
echo "Самостоятельное задание 1 - конвеер валют" . "<br>";
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$usd = ($rub / $usdRate) * 0.98;
$eur = ($rub / $eurRate) * 0.98;
if ($rub < 100){
    echo "Сумма слишком мала (выберете число больше 100)";
} else{
    echo "$rub руб. = $usd долларов, с учетом коммисии" . "<br>";
    echo "$rub руб. = $eur евро, с учетом коммисии" . "<br>";
}
# Самостоятельное задание 2 - четные - нечетные
echo "Самостоятельное задание 1 - четные - нечетные" . "<br>";
$fizzCount = 0; // Счётчик для слов Fizz
for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        $text = "FizzBuzz";
    } elseif ($i % 3 == 0) {
        $text = "Fizz";
        $fizzCount++; 
    } elseif ($i % 5 == 0) {
        $text = "Buzz";
    } else {
        $text = $i;
    }
    if ($i % 2 == 0) {
        $parity = "чётное";
    } else {
        $parity = "нечётное";
    }
    echo "$text ($parity)\n";
}
echo "\nКоличество Fizz: $fizzCount";

?>
