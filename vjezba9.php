// TSD-4RT | PDM | 20.12
<?php

require_once "dijelovi/funkcije.php";
    function kvadrat($broj){
        return $broj*$broj;
    }
echo kvadrat(7);
echo "<br>";
echo kvadrat(kvadrat(2));
echo "<br>";
function formatirajCijenu($iznos){
    return number_format($iznos,2,",",".") . '€';
}
echo formatirajCijenu(1234.5);
echo "<br>";
function a($x){
    echo $x*2;
}
function b($x){
    return $x*2;
}
echo b(5)+1;
echo "<br>";
echo a(5);
echo "<br>";
echo $r=a(5);
var_dump($r);
echo "<br>";
echo b(b(3));
echo "<br>";

function ukupnoSPdv($cijena, $stopa=0.25){
    return $cijena+($cijena*$stopa);
}
echo ukupnoSPdv(100);
echo "<br>";
echo ukupnoSPdv(100, 0.13);
echo "<br>";

function trajanje($minute){
    $sati=intdiv($minute, 60);
    $preostaleMin= $minute%60;
    if($sati==0){
        return $preostaleMin . ' min';
    }
    return $sati . ' h ' . $preostaleMin .' min';
}
echo trajanje(135);
echo "<br>";
echo trajanje(45);

$brojac=5;
function povecaj($brojac){
    $brojac++;
    return $brojac;
}
echo "<br>";
echo povecaj($brojac);
echo "<br>";
echo $brojac;
echo "<br>";


echo formatirajCijenu(1600);
echo "<br>";
echo formatirajCijenu(cijenaSPdv(450));
echo "<br>";
echo zvjezdice(3);
echo "<br>";
var_dump(jeOtvoreno(6, 13));
echo "<br>";
var_dump(jeOtvoreno(5, 15));
?>