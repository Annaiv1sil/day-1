<?php
function formatPrice($p) {
    return $p . " руб.";
}
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";
$names = [];
$prices = [];
//разделение строки на массивы, убираем пробелы trim 
$items = explode(",", $data);
foreach ($items as $item) {
    $parts = explode(":", trim($item)); //массив 2 эл
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}
$total = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($total / count($prices));
echo "Общая сумма: " . formatPrice($total) . "\n";
echo "Самый дорогой товар: " . formatPrice($maxPrice) . "\n";
echo "Самый дешёвый товар: " . formatPrice($minPrice) . "\n";
echo "Средняя цена: " . formatPrice($avgPrice) . "\n";
sort($names);
echo "Список товаров: " . implode(", ", $names); //обратное explode
?>
