<?php
require_once __DIR__ . '/Aplikacija.php';

zahtevajPrijavu();

$aktivnaPretraga = isset($_GET['pretraga']) ? ocistiTekst($_GET['pretraga']) : '';
$aktivniStatus = isset($_GET['status']) ? ocistiTekst($_GET['status']) : '';
$porudzbine = array();

$konekcija = otvoriKonekciju();
if (!empty($konekcija->konekcijaDB)) {
    $repoPregledaPorudzbina = new DBPorudzbinaV($konekcija, 'PORUDZBINA');
    $porudzbine = $repoPregledaPorudzbina->DajSvePorudzbine($aktivnaPretraga, $aktivniStatus);
}
zatvoriKonekciju($konekcija);

$naslovStranice = 'Štampa arhive porudžbina';
$opisStranice = 'Pregled dokumentacije u formatu pogodnom za kontrolu i štampu.';
$prikaziMeni = true;
$dozvoliAkcije = false;
$naslovListe = 'Štampa arhive porudžbina';
$opisListe = 'Pregled porudžbina namenjen štampi i arhiviranju poslovne dokumentacije.';

include __DIR__ . '/delovi/layoutPocetak.php';
include __DIR__ . '/delovi/porudzbineTabela.php';
include __DIR__ . '/delovi/layoutKraj.php';
