<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$brojPorudzbine = '';
if (isset($_POST['BrojPorudzbineFilter'])) {
    $brojPorudzbine = ocistiTekst($_POST['BrojPorudzbineFilter']);
} elseif (isset($_GET['broj'])) {
    $brojPorudzbine = ocistiTekst($_GET['broj']);
}

$zaglavljePorudzbine = array();
$stavkePorudzbine = array();
$ukupanIznos = 0;

if ($brojPorudzbine !== '') {
    $konekcija = otvoriKonekciju();
    if (!empty($konekcija->konekcijaDB)) {
        $repoPorudzbina = new DBPorudzbina($konekcija, 'PORUDZBINA');
        $zaglavljePorudzbine = $repoPorudzbina->DajPorudzbinuPoBroju($brojPorudzbine);
        $stavkePorudzbine = $repoPorudzbina->DajStavkePorudzbine($brojPorudzbine);
        foreach ($stavkePorudzbine as $stavka) {
            $ukupanIznos += (float) $stavka['IznosStavke'];
        }
    }
    zatvoriKonekciju($konekcija);
}

$naslovStranice = 'Štampa porudžbine';
$opisStranice = 'Dokument spreman za štampu sa svim stavkama i ukupnim iznosom.';
$prikaziMeni = false;
$rezimStampanja = true;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaDetalj.php';
include __DIR__ . '/delovi/layoutKraj.php';
