<?php
// Вихідні два довільні цілочисельні масиви
$array1 = [4, 7, 2, 7, 9, 4, 1, 5];
$array2 = [5, 8, 2, 8, 3, 5, 10, 5];

//Прибираємо всі елементи що дублюються з кожного масиву
$unique1 = array_values(array_unique($array1));
$unique2 = array_values(array_unique($array2));

//Підрахунок кількості дублюючих елементів двох масивів
$duplicatesInFirst  = count($array1) - count($unique1);
$duplicatesInSecond = count($array2) - count($unique2);
$totalInternalDuplicates = $duplicatesInFirst + $duplicatesInSecond;

//спільні елементи що зустрічаються в обох масивах одночасно
$commonElements = array_values(array_intersect($unique1, $unique2));
$commonDuplicatesCount = count($commonElements);

//Зливаємо два масиви в один прибираючи всі значення що дублюються
$mergedUnique = array_values(array_unique(array_merge($array1, $array2)));

//Змінюємо місцями значення масиву через цикл foreach
$reversedArray = [];
foreach ($mergedUnique as $value) {
    array_unshift($reversedArray, $value);
}

function formatArray(array $arr): string
{
    return '[' . implode(', ', $arr) . ']';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №4 — Варіант 7</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #222;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        h1 { font-size: 22px; margin-bottom: 20px; }
        h2 { font-size: 16px; color: #1a56db; margin-top: 0; }
        code {
            background: #eef2f7;
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>Лабораторна робота №4. Основи мови PHP Варіант №7</h1>

    <div class="card">
        <h2>Вихідні цілочисельні масиви</h2>
        <p><strong>Масив 1:</strong> <code><?= formatArray($array1) ?></code></p>
        <p><strong>Масив 2:</strong> <code><?= formatArray($array2) ?></code></p>
    </div>

    <div class="card">
        <h2>1. Видалення дублікатів із кожного масиву</h2>
        <p><strong>Масив 1 без дублікатів:</strong> <code><?= formatArray($unique1) ?></code></p>
        <p><strong>Масив 2 без дублікатів:</strong> <code><?= formatArray($unique2) ?></code></p>
    </div>

    <div class="card">
        <h2>2. Кількість дублюючих елементів двох масивів</h2>
        <p>У Масиві 1: <strong><?= $duplicatesInFirst ?></strong> | У Масиві 2: <strong><?= $duplicatesInSecond ?></strong></p>
        <p>Загальна кількість внутрішніх дублікатів: <strong><?= $totalInternalDuplicates ?></strong></p>
        <p>Кількість спільних елементів між двома масивами (<code><?= formatArray($commonElements) ?></code>): <strong><?= $commonDuplicatesCount ?></strong></p>
    </div>

    <div class="card">
        <h2>3. Злиття двох масивів без дублікатів</h2>
        <p><strong>Об'єднаний унікальний масив:</strong> <code><?= formatArray($mergedUnique) ?></code></p>
    </div>

    <div class="card">
        <h2>4. Реверс масиву через цикл foreach</h2>
        <p><strong>Початковий об'єднаний масив:</strong> <code><?= formatArray($mergedUnique) ?></code></p>
        <p><strong>Інвертований масив:</strong> <code><?= formatArray($reversedArray) ?></code></p>
    </div>
</body>
</html>