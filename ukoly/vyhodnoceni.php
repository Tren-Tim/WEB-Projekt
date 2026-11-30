<?php
echo "<h1>Část 1</h1>";
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "Počet žáků: " . count($points);
echo "<br>";
echo "První známka: " . $points[0] . " bodů";
echo "<br>";
echo "Poslední známka: " . $points[8] . " bodů";
echo "<h1>Část 2</h1>";
echo "<ol>";
foreach ($points as $point) {
    echo "<li>Žák získal " . $point . " bodů<br></li>";
}
echo "</ol>";
echo "<h1>Část 3</h1>";
$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}  
$average = $sum / count($points);
echo "Součet bodů: " . $sum . "<br>";
echo "Průměrný počet bodů: " . round($average, 2);
echo "<h1>Část 4</h1>";
$passedCount = 0;
$failedCount = 0;
foreach ($points as $point) {
    if ($point > 15) {
        $passedCount++;
    } else {
        $failedCount++;
    }
}
echo "Počet žáků, kteří prošli: " . $passedCount . "<br>";
echo "Počet žáků, kteří neprošli: " . $failedCount . "<br>";
echo "<h1>Část 5</h1>";
$highestScore = max($points);
$perfectScorers = [];
foreach ($points as $index => $point) {
    if ($point == $highestScore) {
        $perfectScorers[] = $index + 1; 
    }
}
echo "Žáci s počtem bodů (> 25): " . implode(", ", $perfectScorers) . "<br>";
echo "Nejlepší výsledek: " . $highestScore . " bodů<br>";