<?php
const PDV=0.25;
function cijenaSPdv($cijena){
    return $cijena*(1+PDV);
}
function formatirajCijenu($iznos){
    return number_format($iznos,2,",",".") . ' €';
}
function zvjezdice(int $ocjena, int $najvise = 5): string
{
    $ocjena = max(0, min($ocjena, $najvise));
    $tekst = '';

    for ($i = 1; $i <= $najvise; $i++) {
        $tekst .= $i <= $ocjena ? '★' : '☆';
    }

    return $tekst;
}
function jeOtvoreno(int $dan, int $sat): bool
{
    if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
        return true;
    }

    if ($dan === 6 && $sat >= 9 && $sat < 13) {
        return true;
    }

    return false;
}
function pozdravPremaSatu(int $sat): string{
    if ($sat < 12) {
     return "Dobro jutro";
    } elseif ($sat < 18) {
     return "Dobar dan";
    } else {
     return "Dobra večer";
    }
}

?>