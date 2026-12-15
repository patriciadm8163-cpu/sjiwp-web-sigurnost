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
echo b(b(3))
?>