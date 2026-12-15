<?php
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
    return intdiv($minute, 60) . 'h' . $minute%60 . 'min';
}
echo trajanje(135);
echo "<br>";
echo trajanje(45);
?>