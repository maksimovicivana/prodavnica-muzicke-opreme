<?php
require_once __DIR__ . '/../Aplikacija.php';
pokreniSesiju();

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

$naslovStranice = isset($naslovStranice) ? $naslovStranice : 'Prodavnica muzičke opreme';
$opisStranice = isset($opisStranice) ? $opisStranice : 'Pregled i obrada porudžbina, artikala i izveštaja.';
$prikaziMeni = !empty($prikaziMeni);
$rezimStampanja = !empty($rezimStampanja);
$javniPrikaz = !empty($javniPrikaz);
$prijavljeniKorisnik = isset($_SESSION['korisnik']) ? $_SESSION['korisnik'] : '';
$obavestenje = preuzmiFlashPoruku();
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo bezbedanTekst($naslovStranice); ?></title>
<?php include __DIR__ . '/../css/stil.php'; ?>
</head>
<body class="<?php echo $rezimStampanja ? 'telo-stampe' : 'telo-aplikacije'; ?>">
<div class="okvir-aplikacije<?php echo $rezimStampanja ? ' okvir-aplikacije-za-stampu' : ''; ?>">
    <header class="zaglavlje-aplikacije">
        <div class="blok-naslova">
            <div class="natpis-iznad-naslova">Radni panel prodavnice</div>
            <a class="glavni-naslov" href="<?php echo $prijavljeniKorisnik !== '' ? 'KontrolnaTabla.php' : 'PocetnaProdavnice.php'; ?>">Prodavnica muzičke opreme</a>
            <div class="podnaslov-naslova">Gitare, klavijature, studijska oprema i porudžbine na jednom mestu.</div>
        </div>
        <nav class="gornja-navigacija">
            <?php if ($rezimStampanja) { ?>
                <a href="javascript:window.print()">Štampaj</a>
                <a href="PorudzbineLista.php">Nazad u listu</a>
            <?php } elseif ($prijavljeniKorisnik !== '') { ?>
                <span class="korisnik-gornje-navigacije"><?php echo bezbedanTekst($prijavljeniKorisnik); ?></span>
                <a href="KontrolnaTabla.php">Radni panel</a>
                <a href="PorudzbinaUnos.php">Nova porudžbina</a>
                <a href="PorudzbineLista.php">Arhiva</a>
                <a href="PocetnaProdavnice.php">Odjava</a>
            <?php } else { ?>
                <a href="PocetnaProdavnice.php">Početna</a>
                <a href="OperaterPrijava.php">Prijava</a>
            <?php } ?>
        </nav>
    </header>

    <?php if (!$rezimStampanja) { ?>
        <section class="uvodni-blok<?php echo $javniPrikaz ? ' javni-uvodni-blok' : ''; ?>">
            <div>
                <p class="uvodni-natpis"><?php echo $javniPrikaz ? 'Dobro došli' : 'Panel zaposlenog'; ?></p>
                <h1><?php echo bezbedanTekst($naslovStranice); ?></h1>
                <p><?php echo bezbedanTekst($opisStranice); ?></p>
            </div>
            <div class="naglasak-uvoda">
                <div class="linija-naglaska"></div>
                <div class="tekst-naglaska">Pregledajte porudžbine, pratite artikle i organizujte svakodnevni rad prodavnice na jednom mestu.</div>
            </div>
        </section>
    <?php } ?>

    <?php if ($obavestenje) { ?>
        <div class="poruka-sistema poruka-<?php echo bezbedanTekst($obavestenje['vrsta']); ?>">
            <?php echo bezbedanTekst($obavestenje['poruka']); ?>
        </div>
    <?php } ?>

    <div class="raspored-stranice<?php echo $prikaziMeni ? ' raspored-stranice-sa-menijem' : ''; ?>">
        <?php if ($prikaziMeni) { ?>
            <?php include __DIR__ . '/adminMeni.php'; ?>
        <?php } ?>
        <main class="povrsina-sadrzaja<?php echo $rezimStampanja ? ' povrsina-sadrzaja-za-stampu' : ''; ?>">