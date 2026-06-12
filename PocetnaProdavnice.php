<?php
require_once __DIR__ . '/Aplikacija.php';

odjaviKorisnika();

$izdvojeniArtikli = array();
$konekcija = otvoriKonekciju();
if (!empty($konekcija->konekcijaDB)) {
    $repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
    $izdvojeniArtikli = array_slice($repoArtikala->DajSveArtikle(), 0, 4);
}
zatvoriKonekciju($konekcija);

$naslovStranice = 'Prodavnica muzičke opreme';
$opisStranice = 'Centralno mesto za vođenje porudžbina, kupaca i asortimana prodavnice muzičke opreme.';
$javniPrikaz = true;
$prikaziMeni = false;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/pocetnaProdavniceSadrzaj.php';
include __DIR__ . '/delovi/layoutKraj.php';
