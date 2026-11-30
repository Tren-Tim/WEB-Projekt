<?php
echo "<h1>Úkol 1</h1>";
$movies = [
    "Inception",
    "The Matrix",
    "Interstellar",
    "The Dark Knight"
];
echo $movies[0]; 
echo "<br>"; 
echo $movies[3]; 
$movies[4] = "The Lord of the Rings";
echo "<br>";
echo count($movies);
?>


<?php
echo "<h1>Úkol 2</h1>";
$movies = [
    "Pelíšky",
    "Matrix",
    "Pán prstenů: Společenstvo Prstenu",
    "Počátek",
    "Vykoupení z věznice Shawshank"
];

echo "<h2>Seznam filmů</h2>\n";
echo "<ol>\n";

foreach ($movies as $movie) {
   
    echo "    <li>" . htmlspecialchars($movie) . "</li>\n";
}

echo "</ol>\n";

?>


<?php
echo "<h1>Úkol 3</h1>";
$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;


foreach ($grades as $grade) {
    $sum += $grade; 
}


$average = $sum / count($grades);

echo "<h2>Průměr známek</h2>\n";
echo "<p>Průměr známek je: " . round($average, 2) . "</p>\n";

echo"<h1>Úkol 4</h1>";
$temperatures = [18, 22, 25, 19, 27, 24, 16];
$warmdays = 0;
foreach ($temperatures as $temperature) {
    if ($temperature > 23) {
        $warmdays++;
    }
}
echo "<p>Počet horkých dní: " . $warmdays . "</p>\n";
