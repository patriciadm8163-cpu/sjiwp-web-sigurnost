  <!--TSD-4RT | PDM | 13.10-->
  <style>
    .nav1{
      background-color: white;
    
    }
    .izbornik {
    display: flex;
    gap: 16px;
    padding: 0;
}

.izbornik a {
    text-decoration: none;
    padding: 6px 10px;
}

.izbornik a.aktivna {
    font-weight: bold;
    border-bottom: 2px solid currentColor;
}
  </style>
<div class="container nav">
        <a class="logo" href="index.php"><span>CG</span> CyberGuard</a>
<?php
      $izbornik=[
        "index.php"=>"Početna",
        "o-nama.php"=>"O nama",
        "usluge.php"=>"Usluge",
        "novosti.php"=>"Novosti",
        "kontakt.php"=>"Kontakt",
        ];  
        $trenutnaStranica = $trenutnaStranica ?? basename($_SERVER['PHP_SELF']);
      
?>
<header>
    <nav class="nav1">
        <ul class="izbornik">
            <?php foreach ($izbornik as $datoteka => $naziv): ?>
                <?php $klasa = ($datoteka === $trenutnaStranica) ? ' class="aktivna"' : ''; ?>
                <li>
                    <a href="<?= ($datoteka) ?>"<?= $klasa ?>>
                        <?= ($naziv) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
      <!-- <nav>
            <a href="index.php" class="active">Početna</a>
            <a href="o-nama.php">O nama</a>
            <a href="usluge.php">Usluge</a>
            <a href="novosti.php">Novosti</a>
            <a href="kontakt.php">Kontakt</a>
        </nav>-->



    </div>