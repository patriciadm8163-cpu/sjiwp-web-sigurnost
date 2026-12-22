<?php
// TSD-4RT | PSM | 15.12.2026.
$dani=["ponedeljak","utorak","srijeda","četvrtak","petak","subota","nedelja"];

echo $dani[0];
echo "<br>";
echo $dani[count($dani) - 1];
echo "<br>";
echo count($dani)-1;
echo "<br>";

for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . "<br>";
}
echo "<ol>\n";
foreach ($dani as $dan) {
    echo "<li> $dan </li>\n";
}
echo "</ol>\n";
$brojevi=[4,8,15,16,23];
$brojevi[]=42;
$brojevi[1]=9;
echo $brojevi[0];
echo "<br>";
echo $brojevi[1];
echo "<br>";
echo count($brojevi);
echo "<br>";
echo $brojevi[count($brojevi) - 1];
echo "<br>";
echo $brojevi[2] + $brojevi[3];
echo "<br>";
//echo $brojevi[6];


$tvrtka=[
    "naziv"=>"CyberGuard",
    "grad"=>"Zagreb",
    "godinaOsnutka"=>2019,
];

$tvrtka["email"]="info@cyberguard.hr";
echo "{$tvrtka['email']}";

echo "<br>";
echo "{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']} godine";

echo "<br>";
$usluge=[
    ["naziv"=> "Procjena rizika", "cijena"=>450],
    ["naziv"=> "Sigurnosna analiza", "cijena"=>1280],
    ["naziv"=> "Edukacija zaposlenika", "cijena"=>300],
];
$zbrojCijena = 0;
$najskuplja = $usluge[0]; 
$manjeOd500 = 0;

foreach ($usluge as $usluga) {
    echo $usluga["naziv"] . " - " . $usluga["cijena"] . " €<br>";

    $zbrojCijena += $usluga["cijena"];

    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }

    if ($usluga["cijena"] < 500) {
        $manjeOd500++;
    }
}

echo "<br>";
echo "Ukupan zbroj cijena:  $zbrojCijena €<br>";
echo "Najskuplja usluga: " . $najskuplja["naziv"] . " (" . $najskuplja["cijena"] . " €)<br>";
echo "Broj usluga manjih od 500 €: " . $manjeOd500;


echo "<br>";
$ocijene=[4,5,3,5,2];
$prosjek=array_sum($ocijene)/count($ocijene);
echo number_format($prosjek,2,",",".");
echo "<br>";
rsort($ocijene);
echo implode(", ", $ocijene);
$tekst = "HTML,CSS,PHP,SQL";
$rastavljeno = explode(",", $tekst);

echo "<ul>";
foreach ($rastavljeno as $jezik) {
    echo "<li>" . $jezik . "</li>";
}
echo "</ul>";

?>