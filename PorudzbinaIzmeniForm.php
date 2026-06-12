<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$stariBrojPorudzbine = '';
if (isset($_POST['BrojPorudzbine'])) {
    $stariBrojPorudzbine = ocistiTekst($_POST['BrojPorudzbine']);
} elseif (isset($_GET['broj'])) {
    $stariBrojPorudzbine = ocistiTekst($_GET['broj']);
}

if ($stariBrojPorudzbine === '') {
    postaviFlashPoruku('greska', 'Nije prosleđen broj porudžbine za izmenu.');
    preusmeri('PorudzbineLista.php');
}

$konekcija = otvoriKonekciju();
if (empty($konekcija->konekcijaDB)) {
    postaviFlashPoruku('greska', 'Konekcija sa bazom nije uspostavljena.');
    preusmeri('PorudzbineLista.php');
}

$repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
$repoPorudzbina = new DBPorudzbina($konekcija, 'PORUDZBINA');
$artikli = $repoArtikala->DajSveArtikle();
$zaglavljePorudzbine = $repoPorudzbina->DajPorudzbinuPoBroju($stariBrojPorudzbine);
$stavkeIzBaze = $repoPorudzbina->DajStavkePorudzbine($stariBrojPorudzbine);
zatvoriKonekciju($konekcija);

if (!$zaglavljePorudzbine) {
    postaviFlashPoruku('greska', 'Porudžbina nije pronađena.');
    preusmeri('PorudzbineLista.php');
}

$stavkeForme = array();
foreach ($stavkeIzBaze as $stavka) {
    $stavkeForme[] = array(
        'sifraArtikla' => $stavka['SifraArtikla'],
        'kolicina' => $stavka['Kolicina'],
        'jedinicnaCena' => $stavka['JedinicnaCena'],
        'popustProcenat' => $stavka['PopustProcenat'],
    );
}

$stariUnos = preuzmiStariUnosPorudzbine();
if ($stariUnos && isset($stariUnos['dodatniPodaci']['stariBrojPorudzbine']) && $stariUnos['dodatniPodaci']['stariBrojPorudzbine'] === $stariBrojPorudzbine) {
    $podaciForme = $stariUnos['podaciForme'];
    $stavkeForme = $stariUnos['stavkeForme'];
} else {
    $podaciForme = podaciFormeIzPregledaPorudzbine($zaglavljePorudzbine);
}

$naslovStranice = 'Izmena porudžbine';
$opisStranice = 'Ažuriranje zaglavlja i stavki postojeće porudžbine uz ponovno usklađivanje lagera.';
$prikaziMeni = true;
$naslovForme = 'Izmena porudžbine';
$akcijaForme = 'PorudzbinaIzmeni.php';
$natpisDugmeta = 'Sačuvaj izmene';
$skrivenaPolja = array(
    'StariBrojPorudzbine' => $stariBrojPorudzbine,
);
$napomenaForme = 'Pri čuvanju izmene aplikacija vraća prethodne količine na lager, a zatim upisuje novo stanje.';

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaForma.php';
include __DIR__ . '/delovi/layoutKraj.php';
