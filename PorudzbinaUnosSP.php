<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$konekcija = otvoriKonekciju();
$artikli = array();
$napomenaForme = 'Ovaj ekran koristi stored proceduru za snimanje zaglavlja porudžbine.';
if (!empty($konekcija->konekcijaDB)) {
    $repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
    $artikli = $repoArtikala->DajSveArtikle();
}
zatvoriKonekciju($konekcija);

$stariUnos = preuzmiStariUnosPorudzbine();
$podaciForme = $stariUnos ? $stariUnos['podaciForme'] : podrazumevaniPodaciPorudzbine();
$stavkeForme = $stariUnos ? $stariUnos['stavkeForme'] : array();

$naslovStranice = 'Dodatni unos porudžbine';
$opisStranice = 'Rezervni ekran za unos istih podataka uz snimanje zaglavlja preko stored procedure.';
$prikaziMeni = true;
$naslovForme = 'Dodatni unos porudžbine';
$akcijaForme = 'PorudzbinaSnimiSP.php';
$natpisDugmeta = 'Sačuvaj porudžbinu';
$skrivenaPolja = array();

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaForma.php';
include __DIR__ . '/delovi/layoutKraj.php';
