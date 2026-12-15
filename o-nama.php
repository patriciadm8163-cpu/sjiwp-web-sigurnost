 <!--TSD-4RT | PDM | 13.10-->
 <!DOCTYPE html>
<!-- TSD-4RT | PDM | 22.09.2026. -->
<?php
$trenutnaStranica = "o-nama.php";
$sat = (int) date("G");
if ($sat < 12) {
    $pozdrav = "Dobro jutro";
} elseif ($sat < 18) {
    $pozdrav = "Dobar dan";
} else {
    $pozdrav = "Dobra večer";
}
?>
<h1><?php echo"$pozdrav" ?>! Dobrodošli na našu stranicu.</h1>

<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O nama | CyberGuard</title>
    <link rel="stylesheet" href="css/stil.css"></head>
<body>
<?php
    include "header.php";
    ?>
<main>
<section class="page-head">
    <div class="container">
        <p class="eyebrow">O NAMA</p>
        <h1>Gradimo sigurniji digitalni svijet.</h1>
        <p>CyberGuard je tvrtka usmjerena na informacijsku sigurnost, zaštitu podataka i podizanje sigurnosne svijesti.</p>
    </div>
</section>
<section class="section">
    <div class="container split">
        <div>
            <p class="eyebrow">TKO SMO</p>
            <h2>Partner u digitalnoj sigurnosti</h2>
            <p>Naš stručni tim pomaže malim i velikim organizacijama razumjeti njihove sigurnosne rizike te pronaći praktična rješenja.</p><p>Vjerujemo da dobra sigurnost nije samo tehnologija. Ona uključuje ljude, procese, edukaciju i stalno poboljšavanje.</p></div><div class="info-box"><h3>Naša misija</h3><p>Omogućiti klijentima sigurno korištenje tehnologije kroz kvalitetna i razumljiva sigurnosna rješenja.</p><h3>Naša vizija</h3><p>Postati pouzdan partner organizacijama koje žele zaštititi svoje digitalno poslovanje.</p>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <div class="section-title">
            <p class="eyebrow">NAŠE VRIJEDNOSTI</p>
            <h2>Ono u što vjerujemo</h2>
        </div>
        <div class="cards three">
            <article class="card">
                <h3>Povjerenje</h3>
                <p>Otvorena komunikacija i odgovoran odnos prema podacima klijenata.</p></article><article class="card"><h3>Odgovornost</h3><p>Sigurnost shvaćamo ozbiljno i uvijek radimo prema dogovorenim pravilima.</p></article><article class="card"><h3>Učenje</h3><p>Kontinuirano pratimo nove prijetnje i razvijamo svoje znanje.</p>
            </article>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-title">
            <p class="eyebrow">NAŠ TIM</p>
            <h2>Stručnjaci koji stoje iza CyberGuarda</h2>
        </div>
        <div class="cards three">
            <article class="team">
                <div class="avatar">MK</div>
                <h3>Marko Kovač</h3>
                <p>Voditelj sigurnosti</p>
                <span>Specijalist za procjenu rizika i sigurnosne strategije.</span></article><article class="team"><div class="avatar">AN</div><h3>Ana Novak</h3><p>Sigurnosna analitičarka</p><span>Bavi se analizom prijetnji i zaštitom informacijskih sustava.</span></article><article class="team"><div class="avatar">IP</div><h3>Ivan Perić</h3><p>IT sigurnosni stručnjak</p><span>Usmjeren na testiranje sigurnosti i tehničku zaštitu sustava.</span>
            </article>
        </div>
    </div>
</section>
</main>
<?php
    include "footer.php";
    ?>
</body></html>