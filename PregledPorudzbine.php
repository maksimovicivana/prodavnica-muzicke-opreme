<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$brojPorudzbine = '';
if (isset($_POST['BrojPorudzbine'])) {
    $brojPorudzbine = ocistiTekst($_POST['BrojPorudzbine']);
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

$naslovStranice = 'Detalj porudžbine';
$opisStranice = 'Pregled zaglavlja porudžbine i svih pripadajućih stavki u redovnom radu aplikacije.';
$prikaziMeni = true;

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbinaDetalj.php';
include __DIR__ . '/delovi/layoutKraj.php';
