<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$brojArtikala = 0;
$brojPorudzbina = 0;
$istaknutiStatus = 'Nema podataka';

$konekcija = otvoriKonekciju();
if (!empty($konekcija->konekcijaDB)) {
    $repoArtikala = new DBArtikal($konekcija, 'ARTIKAL');
    $repoPregledaPorudzbina = new DBPorudzbinaV($konekcija, 'PORUDZBINA');

    $brojArtikala = $repoArtikala->DajBrojArtikala();
    $brojPorudzbina = $repoPregledaPorudzbina->DajBrojPorudzbina();

    $poslednjePorudzbine = $repoPregledaPorudzbina->DajSvePorudzbine('', '');
    if (count($poslednjePorudzbine) > 0) {
        $istaknutiStatus = $poslednjePorudzbine[0]['StatusPorudzbine'];
    }
}
zatvoriKonekciju($konekcija);

$naslovStranice = 'Radni panel prodavnice';
$opisStranice = 'Pregled rada sa porudžbinama, artiklima i najvažnijim svakodnevnim akcijama.';
$prikaziMeni = true;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/kontrolnaTablaSadrzaj.php';
include __DIR__ . '/delovi/layoutKraj.php';
