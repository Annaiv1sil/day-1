<?php
$login = "ivanova";
$symbols = ["!", "#", "$", "%"];
//сборка пароля
$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$part2 = rand(100, 999);
$part3 = $symbols[rand(0, count($symbols) - 1)];
$pass = $part1 . $part2 . $part3;
$length = mb_strlen($pass);
echo "Пароль: $pass\n";
echo "Длина пароля: $length\n";
if ($length < 8) {
    $pass = $pass . str_repeat("!", 8 - $length);
}
//маскировка с учетом "!"
$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);
echo "Замаскированный пароль: $masked";
?>
