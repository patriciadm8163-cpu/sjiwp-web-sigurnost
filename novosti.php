 <!--TSD-4RT | PDM | 13.10-->
<!DOCTYPE html>
<!-- TSD-4RT | PDM | 22.09.2026. -->
<html lang="hr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Novosti | CyberGuard</title><link rel="stylesheet" href="css/stil.css"></head>
<body>
<?php
    $trenutnaStranica = "novosti.php";
    include "header.php";
    ?>
<main>
<section class="page-head">
    <div class="container">
        <p class="eyebrow">NOVOSTI</p>
        <h1>Informacije iz svijeta kibernetičke sigurnosti.</h1>
        <p>Pratite savjete, trendove i najvažnije teme iz područja informacijske sigurnosti.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="category">
            <button class="selected">Sve</button>
            <button>Sigurnost</button>
            <button>Edukacija</button>
            <button>Tehnologija</button>
        </div>
        <div class="cards three news-grid">
<article class="news-card">
    <div class="news-img">CYBER</div>
    <div class="news-body">
        <span>Sigurnost • 12. 9. 2024.</span>
        <h3>Kako prepoznati phishing poruku?</h3>
        <p>Phishing je jedna od najčešćih metoda napada na korisnike. Saznajte kako prepoznati sumnjivu poruku.</p>
        <a class="text-link" href="clanak1.php">Pročitaj članak →</a>
    </div>
</article>
<article class="news-card">
    <div class="news-img second">DATA</div>
    <div class="news-body"><span>Tehnologija • 8. 9. 2024.</span>
    <h3>Zašto je sigurnosna kopija važna?</h3>
    <p>Redovite sigurnosne kopije mogu značajno smanjiti posljedice gubitka ili oštećenja podataka.</p>
    <a class="text-link" href="clanak2.php">Pročitaj članak →</a>
</div>
</article>
<article class="news-card">
    <div class="news-img third">TEAM</div>
    <div class="news-body"><span>Edukacija • 2. 9. 2024.</span>
    <h3>Zaposlenici kao prva linija obrane</h3>
    <p>Edukacija zaposlenika važan je dio svake moderne sigurnosne strategije.</p>
    <a class="text-link" href="clanak1.php">Pročitaj članak →</a></div></article>
</div>
</div>
</section>
</main>
<?php
    include "footer.php";
    ?>
</body>
</html>